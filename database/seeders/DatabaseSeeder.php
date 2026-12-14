<?php

namespace Database\Seeders;

use App\Models\Food;
use App\Models\MealLog;
use App\Models\MealPlan;
use App\Models\User;
use App\Models\WaterLog;
use App\Models\WeightLog;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(FoodSeeder::class);

        // Admin Account
        User::updateOrCreate(
            ['email' => 'admin@nutriplan.test'],
            [
                'name' => 'Admin NutriPlan',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'gender' => 'male',
                'age' => 25,
                'height_cm' => 172,
                'weight_kg' => 68,
                'target_weight_kg' => 68,
                'activity_level' => 'moderate',
                'goal' => 'maintenance',
                'daily_calorie_target' => 2400,
                'daily_protein_target' => 150,
                'daily_carbs_target' => 270,
                'daily_fat_target' => 75,
                'daily_water_target_ml' => 2500,
                'dietary_preference' => 'high_protein',
            ]
        );

        // Demo User Account (Cutting / Diet mode)
        $demoUser = User::updateOrCreate(
            ['email' => 'user@nutriplan.test'],
            [
                'name' => 'Kadek Andra Wikanjaya Putra',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'gender' => 'male',
                'age' => 21,
                'height_cm' => 173,
                'weight_kg' => 74.5,
                'target_weight_kg' => 68.0,
                'activity_level' => 'moderate',
                'goal' => 'cutting',
                'daily_calorie_target' => 2050,
                'daily_protein_target' => 160,
                'daily_carbs_target' => 200,
                'daily_fat_target' => 65,
                'daily_water_target_ml' => 2600,
                'dietary_preference' => 'high_protein',
            ]
        );

        // Seed realistic 7-day sample logs for Demo User if empty
        if ($demoUser->mealLogs()->count() === 0) {
            $foods = Food::whereNull('user_id')->get()->keyBy('name');

            $sampleMeals = [
                ['meal_type' => 'breakfast', 'name' => 'Oatmeal Masak (Rolled Oats)', 'servings' => 1],
                ['meal_type' => 'breakfast', 'name' => 'Telur Ayam Rebus (2 Butir)', 'servings' => 1],
                ['meal_type' => 'lunch', 'name' => 'Nasi Merah + Dada Ayam Bakar + Lalapan', 'servings' => 1],
                ['meal_type' => 'lunch', 'name' => 'Tempe Panggang / Kukus', 'servings' => 1],
                ['meal_type' => 'snack', 'name' => 'Greek Yogurt Plain Low-Fat', 'servings' => 1],
                ['meal_type' => 'dinner', 'name' => 'Dada Ayam Panggang Tanpa Kulit', 'servings' => 1.5],
                ['meal_type' => 'dinner', 'name' => 'Kentang Rebus', 'servings' => 1],
                ['meal_type' => 'dinner', 'name' => 'Brokoli Kukus', 'servings' => 1],
            ];

            for ($daysAgo = 6; $daysAgo >= 0; $daysAgo--) {
                $date = Carbon::today()->subDays($daysAgo)->toDateString();

                // Today: log only breakfast + lunch so user sees remaining calories & recommendations
                $itemsToLog = $daysAgo === 0 ? array_slice($sampleMeals, 0, 5) : $sampleMeals;

                foreach ($itemsToLog as $item) {
                    $food = $foods->get($item['name']);
                    if (! $food) {
                        continue;
                    }

                    $multiplier = $item['servings'];
                    MealLog::create([
                        'user_id' => $demoUser->id,
                        'food_id' => $food->id,
                        'logged_date' => $date,
                        'meal_type' => $item['meal_type'],
                        'food_name' => $food->name,
                        'servings' => $multiplier,
                        'serving_label' => $food->serving_size,
                        'calories' => round($food->calories * $multiplier, 1),
                        'protein' => round($food->protein * $multiplier, 1),
                        'carbs' => round($food->carbs * $multiplier, 1),
                        'fat' => round($food->fat * $multiplier, 1),
                        'fiber' => round($food->fiber * $multiplier, 1),
                    ]);
                }

                // Water log
                WaterLog::create([
                    'user_id' => $demoUser->id,
                    'logged_date' => $date,
                    'amount_ml' => $daysAgo === 0 ? 1500 : (2200 + ($daysAgo % 3) * 200),
                ]);

                // Weight log (gradual downward trend for cutting)
                WeightLog::create([
                    'user_id' => $demoUser->id,
                    'logged_date' => $date,
                    'weight_kg' => round(74.5 + ($daysAgo * 0.2), 1),
                    'notes' => $daysAgo === 0 ? 'Timbang pagi sebelum sarapan' : null,
                ]);
            }

            // Sample Meal Plan for today
            $today = Carbon::today()->toDateString();
            $planItems = [
                ['meal_type' => 'breakfast', 'name' => 'Overnight Oats Protein + Chia Seed & Pisang', 'servings' => 1, 'done' => true],
                ['meal_type' => 'lunch', 'name' => 'Nasi Merah + Dada Ayam Bakar + Lalapan', 'servings' => 1, 'done' => true],
                ['meal_type' => 'snack', 'name' => 'Apel Fuji (1 Buah)', 'servings' => 1, 'done' => false],
                ['meal_type' => 'dinner', 'name' => 'Ikan Kembung Bakar', 'servings' => 1, 'done' => false],
                ['meal_type' => 'dinner', 'name' => 'Ubi Jalar Kukus (Cilembu/Ungu)', 'servings' => 1, 'done' => false],
                ['meal_type' => 'dinner', 'name' => 'Tumis Bayam & Bawang Putih', 'servings' => 1, 'done' => false],
            ];

            foreach ($planItems as $plan) {
                $food = $foods->get($plan['name']);
                if ($food) {
                    MealPlan::create([
                        'user_id' => $demoUser->id,
                        'food_id' => $food->id,
                        'plan_date' => $today,
                        'meal_type' => $plan['meal_type'],
                        'servings' => $plan['servings'],
                        'is_completed' => $plan['done'],
                    ]);
                }
            }
        }
    }
}
