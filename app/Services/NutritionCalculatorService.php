<?php

namespace App\Services;

use App\Models\Food;
use App\Models\MealPlan;
use App\Models\User;
use Illuminate\Support\Collection;

class NutritionCalculatorService
{
    /**
     * Calculate BMR, TDEE, daily calorie & macro targets, BMI, and water target.
     *
     * @return array<string, int|float|string>
     */
    public function calculateTargets(
        string $gender,
        int $age,
        float $heightCm,
        float $weightKg,
        string $activityLevel,
        string $goal
    ): array {
        // Mifflin-St Jeor Equation
        $bmr = (10 * $weightKg) + (6.25 * $heightCm) - (5 * $age);
        $bmr += $gender === 'female' ? -161 : 5;
        $bmr = max(1000, round($bmr));

        $multiplier = match ($activityLevel) {
            'sedentary' => 1.2,
            'light' => 1.375,
            'moderate' => 1.55,
            'active' => 1.725,
            'very_active' => 1.9,
            default => 1.55,
        };

        $tdee = (int) round($bmr * $multiplier);

        $calories = match ($goal) {
            'cutting' => max(1250, $tdee - 450),
            'bulking' => $tdee + 350,
            default => $tdee,
        };

        // Protein target based on body weight & goal
        $proteinPerKg = match ($goal) {
            'cutting' => 2.0,
            'bulking' => 1.8,
            default => 1.6,
        };
        $protein = (int) round(min($calories * 0.40 / 4, max(60, $weightKg * $proteinPerKg)));

        // Fat target (25%–27% of calories)
        $fatRatio = $goal === 'maintenance' ? 0.27 : 0.25;
        $fat = (int) round(($calories * $fatRatio) / 9);

        // Remaining calories allocated to carbs
        $remainingCalories = max(200, $calories - ($protein * 4) - ($fat * 9));
        $carbs = (int) round($remainingCalories / 4);

        // Water target (~35ml per kg)
        $water = (int) (round(min(4000, max(2000, $weightKg * 35)) / 100) * 100);

        $heightM = $heightCm / 100;
        $bmi = $heightM > 0 ? round($weightKg / ($heightM * $heightM), 1) : 0.0;

        $bmiCategory = match (true) {
            $bmi < 18.5 => 'Berat Badan Kurang',
            $bmi < 25.0 => 'Berat Badan Ideal',
            $bmi < 30.0 => 'Berat Badan Berlebih',
            default => 'Obesitas',
        };

        return [
            'bmr' => (int) $bmr,
            'tdee' => $tdee,
            'daily_calorie_target' => (int) $calories,
            'daily_protein_target' => $protein,
            'daily_carbs_target' => $carbs,
            'daily_fat_target' => $fat,
            'daily_water_target_ml' => $water,
            'bmi' => $bmi,
            'bmi_category' => $bmiCategory,
        ];
    }

    /**
     * Recommend foods tailored to remaining daily calories/macros, user goal, and diet filter.
     *
     * @param  array{calories: float, protein: float, carbs: float, fat: float}  $todayTotals
     * @return Collection<int, array{food: Food, score: float, reason: string}>
     */
    public function recommendFoods(
        User $user,
        array $todayTotals,
        ?string $dietFilter = null,
        ?string $category = null,
        int $limit = 9
    ): Collection {
        $remainingCalories = max(0, $user->daily_calorie_target - $todayTotals['calories']);
        $remainingProtein = max(0, $user->daily_protein_target - $todayTotals['protein']);
        $remainingCarbs = max(0, $user->daily_carbs_target - $todayTotals['carbs']);

        $query = Food::query()->accessibleBy($user);

        if ($category) {
            $query->where('category', $category);
        }

        $foods = $query->get();

        $activeDiet = $dietFilter ?: ($user->dietary_preference !== 'normal' ? $user->dietary_preference : null);

        $scored = $foods->map(function (Food $food) use ($user, $remainingCalories, $remainingProtein, $remainingCarbs, $activeDiet, $dietFilter) {
            $goalTags = $food->goal_tags ?? [];
            $dietTags = $food->diet_tags ?? [];

            if ($dietFilter && ! in_array($dietFilter, $dietTags, true)) {
                return null;
            }

            $score = 10.0;
            $reasons = [];

            // Match user goal (cutting / maintenance / bulking)
            if (in_array($user->goal, $goalTags, true)) {
                $score += 25;
                $reasons[] = 'Cocok untuk '.$user->goalLabel();
            }

            // Match dietary preference
            if ($activeDiet && in_array($activeDiet, $dietTags, true)) {
                $score += 18;
            }

            // Fit remaining calories
            if ($remainingCalories > 0 && $food->calories <= $remainingCalories + 80) {
                $score += 22;
                if ($remainingCalories <= 500 && $food->calories <= $remainingCalories) {
                    $reasons[] = 'Pas di sisa kalori ('.round($remainingCalories).' kcal)';
                }
            } elseif ($remainingCalories === 0 && $food->calories <= 160) {
                $score += 12;
                $reasons[] = 'Rendah kalori';
            }

            // Fill protein gap
            if ($remainingProtein >= 20 && $food->protein >= 15) {
                $score += min(25, $food->protein * 0.8);
                $reasons[] = 'Tinggi protein ('.round($food->protein, 1).'g)';
            }

            // Fill carb gap for bulking/maintenance
            if ($user->goal === 'bulking' && $remainingCarbs >= 35 && $food->carbs >= 25) {
                $score += 15;
                $reasons[] = 'Bantu penuhi energi & karbohidrat';
            }

            // Budget friendliness bonus
            if ($food->estimated_price && $food->estimated_price <= 12000) {
                $score += 5;
                if (count($reasons) < 2) {
                    $reasons[] = 'Ramah kantong (±Rp'.number_format($food->estimated_price, 0, ',', '.').')';
                }
            }

            return [
                'food' => $food,
                'score' => round($score, 1),
                'reason' => implode(' • ', array_slice(array_unique($reasons), 0, 2)) ?: 'Pilihan gizi seimbang',
            ];
        })
            ->filter()
            ->sortByDesc('score')
            ->take($limit)
            ->values();

        return $scored;
    }

    /**
     * Auto-generate a balanced 1-day meal plan tailored to the user's goal & calorie target.
     *
     * @return Collection<int, MealPlan>
     */
    public function generateDailyMealPlan(User $user, string $planDate): Collection
    {
        // Clear existing uncompleted plans for that date so re-generating stays clean
        MealPlan::where('user_id', $user->id)
            ->whereDate('plan_date', $planDate)
            ->delete();

        $foods = Food::query()->accessibleBy($user)->get();

        $pickBest = function (array $categories, string $goal, array $excludeIds = []) use ($foods, $user): ?Food {
            $candidates = $foods->filter(function (Food $food) use ($categories, $excludeIds) {
                return in_array($food->category, $categories, true)
                    && ! in_array($food->id, $excludeIds, true);
            });

            if ($user->dietary_preference === 'vegetarian') {
                $veg = $candidates->filter(fn (Food $f) => in_array('vegetarian', $f->diet_tags ?? [], true));
                if ($veg->isNotEmpty()) {
                    $candidates = $veg;
                }
            }

            $goalMatched = $candidates->filter(fn (Food $f) => in_array($goal, $f->goal_tags ?? [], true));
            $pool = $goalMatched->isNotEmpty() ? $goalMatched : $candidates;

            return $pool->isNotEmpty() ? $pool->random() : null;
        };

        $usedIds = [];
        $targetCalories = $user->daily_calorie_target;
        $created = collect();

        $slots = [
            ['meal_type' => 'breakfast', 'categories' => ['karbohidrat', 'menu_lengkap'], 'budget_ratio' => 0.20],
            ['meal_type' => 'breakfast', 'categories' => ['protein'], 'budget_ratio' => 0.10],
            ['meal_type' => 'lunch', 'categories' => ['menu_lengkap', 'protein'], 'budget_ratio' => 0.25],
            ['meal_type' => 'lunch', 'categories' => ['karbohidrat', 'sayur_buah'], 'budget_ratio' => 0.10],
            ['meal_type' => 'snack', 'categories' => ['minuman_snack', 'lemak_sehat', 'sayur_buah'], 'budget_ratio' => 0.12],
            ['meal_type' => 'dinner', 'categories' => ['protein'], 'budget_ratio' => 0.13],
            ['meal_type' => 'dinner', 'categories' => ['karbohidrat', 'sayur_buah'], 'budget_ratio' => 0.10],
        ];

        foreach ($slots as $slot) {
            $food = $pickBest($slot['categories'], $user->goal, $usedIds);
            if (! $food) {
                continue;
            }

            $usedIds[] = $food->id;
            $slotCalories = $targetCalories * $slot['budget_ratio'];

            // Snap servings to clean increments: 0.5, 1.0, 1.5, 2.0
            $rawServings = $food->calories > 0 ? $slotCalories / $food->calories : 1;
            $servings = max(0.5, min(2.0, round($rawServings * 2) / 2));

            $created->push(MealPlan::create([
                'user_id' => $user->id,
                'food_id' => $food->id,
                'plan_date' => $planDate,
                'meal_type' => $slot['meal_type'],
                'servings' => $servings,
                'is_completed' => false,
                'notes' => 'Auto-generated untuk target '.$user->goalLabel(),
            ]));
        }

        return $created;
    }
}
