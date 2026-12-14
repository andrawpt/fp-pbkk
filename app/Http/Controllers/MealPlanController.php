<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\MealLog;
use App\Models\MealPlan;
use App\Models\MealPlanTemplate;
use App\Services\NutritionCalculatorService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MealPlanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $date = $request->query('date', Carbon::today()->toDateString());

        $plans = MealPlan::with('food')
            ->where('user_id', $user->id)
            ->whereDate('plan_date', $date)
            ->orderByRaw("CASE meal_type WHEN 'breakfast' THEN 1 WHEN 'lunch' THEN 2 WHEN 'snack' THEN 3 WHEN 'dinner' THEN 4 ELSE 5 END")
            ->get();

        $plannedTotals = [
            'calories' => round($plans->sum(fn (MealPlan $p) => $p->totalCalories()), 1),
            'protein' => round($plans->sum(fn (MealPlan $p) => $p->totalProtein()), 1),
            'carbs' => round($plans->sum(fn (MealPlan $p) => $p->totalCarbs()), 1),
            'fat' => round($plans->sum(fn (MealPlan $p) => $p->totalFat()), 1),
        ];

        $foods = Food::query()
            ->accessibleBy($user)
            ->orderBy('name')
            ->get();

        $templates = MealPlanTemplate::with(['items.food'])
            ->where('is_active', true)
            ->orderByRaw('CASE WHEN goal = ? THEN 0 ELSE 1 END', [$user->goal])
            ->orderBy('name')
            ->get();

        return view('meal-plans.index', [
            'user' => $user,
            'date' => $date,
            'plans' => $plans,
            'plansByMeal' => $plans->groupBy('meal_type'),
            'plannedTotals' => $plannedTotals,
            'foods' => $foods,
            'templates' => $templates,
            'mealTypes' => MealLog::mealTypes(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'food_id' => ['required', 'exists:foods,id'],
            'plan_date' => ['required', 'date'],
            'meal_type' => ['required', 'in:breakfast,lunch,dinner,snack'],
            'servings' => ['required', 'numeric', 'min:0.25', 'max:20'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $food = Food::query()->accessibleBy($user)->findOrFail($validated['food_id']);

        MealPlan::create([
            'user_id' => $user->id,
            'food_id' => $food->id,
            'plan_date' => $validated['plan_date'],
            'meal_type' => $validated['meal_type'],
            'servings' => $validated['servings'],
            'is_completed' => false,
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', $food->name.' ditambahkan ke Meal Plan.');
    }

    public function update(Request $request, MealPlan $mealPlan): RedirectResponse
    {
        abort_if($mealPlan->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'meal_type' => ['required', 'in:breakfast,lunch,dinner,snack'],
            'servings' => ['required', 'numeric', 'min:0.25', 'max:20'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $mealPlan->update($validated);

        return back()->with('success', 'Item Meal Plan berhasil diperbarui.');
    }

    public function completeAndLog(Request $request, MealPlan $mealPlan): RedirectResponse
    {
        abort_if($mealPlan->user_id !== $request->user()->id, 403);

        if (! $mealPlan->is_completed && $mealPlan->food) {
            $food = $mealPlan->food;
            $servings = $mealPlan->servings;

            MealLog::create([
                'user_id' => $request->user()->id,
                'food_id' => $food->id,
                'logged_date' => $mealPlan->plan_date->toDateString(),
                'meal_type' => $mealPlan->meal_type,
                'food_name' => $food->name,
                'servings' => $servings,
                'serving_label' => $food->serving_size,
                'calories' => round($food->calories * $servings, 1),
                'protein' => round($food->protein * $servings, 1),
                'carbs' => round($food->carbs * $servings, 1),
                'fat' => round($food->fat * $servings, 1),
                'fiber' => round($food->fiber * $servings, 1),
                'notes' => 'Dari Meal Plan',
            ]);

            $mealPlan->update(['is_completed' => true]);

            return back()->with('success', $food->name.' ditandai selesai dan otomatis masuk ke Log Makan.');
        }

        return back()->with('success', 'Item ini sudah ditandai selesai.');
    }

    public function autoGenerate(Request $request, NutritionCalculatorService $calculator): RedirectResponse
    {
        $validated = $request->validate([
            'plan_date' => ['required', 'date'],
        ]);

        $created = $calculator->generateDailyMealPlan($request->user(), $validated['plan_date']);

        return redirect()->route('meal-plans.index', ['date' => $validated['plan_date']])
            ->with('success', 'Meal Plan otomatis berhasil dibuat ('.$created->count().' item) sesuai target '.$request->user()->goalLabel().'.');
    }

    public function applyTemplate(Request $request, MealPlanTemplate $template): RedirectResponse
    {
        abort_unless($template->is_active, 404);

        $validated = $request->validate([
            'plan_date' => ['required', 'date'],
        ]);

        $user = $request->user();
        $planDate = $validated['plan_date'];

        MealPlan::where('user_id', $user->id)
            ->whereDate('plan_date', $planDate)
            ->delete();

        $template->load('items');
        foreach ($template->items as $item) {
            MealPlan::create([
                'user_id' => $user->id,
                'food_id' => $item->food_id,
                'plan_date' => $planDate,
                'meal_type' => $item->meal_type,
                'servings' => $item->servings,
                'is_completed' => false,
                'notes' => 'Dari Paket Preset: '.$template->name,
            ]);
        }

        return redirect()->route('meal-plans.index', ['date' => $planDate])
            ->with('success', 'Paket Menu Preset "'.$template->name.'" berhasil diterapkan ke Meal Plan tanggal '.$planDate.'.');
    }

    public function destroy(Request $request, MealPlan $mealPlan): RedirectResponse
    {
        abort_if($mealPlan->user_id !== $request->user()->id, 403);

        $date = $mealPlan->plan_date->toDateString();
        $mealPlan->delete();

        return redirect()->route('meal-plans.index', ['date' => $date])
            ->with('success', 'Item Meal Plan dihapus.');
    }
}
