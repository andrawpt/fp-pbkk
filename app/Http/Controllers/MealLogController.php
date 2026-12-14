<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\MealLog;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MealLogController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $date = $request->query('date', Carbon::today()->toDateString());
        $mealType = $request->query('meal_type');
        $search = $request->query('search');

        $query = MealLog::with('food')
            ->where('user_id', $user->id)
            ->whereDate('logged_date', $date);

        if ($mealType && array_key_exists($mealType, MealLog::mealTypes())) {
            $query->where('meal_type', $mealType);
        }

        if ($search) {
            $query->where('food_name', 'like', '%'.$search.'%');
        }

        $logs = $query->orderByRaw("CASE meal_type WHEN 'breakfast' THEN 1 WHEN 'lunch' THEN 2 WHEN 'snack' THEN 3 WHEN 'dinner' THEN 4 ELSE 5 END")
            ->orderByDesc('created_at')
            ->get();

        $allTodayLogs = MealLog::where('user_id', $user->id)
            ->whereDate('logged_date', $date)
            ->get();

        $totals = [
            'calories' => round((float) $allTodayLogs->sum('calories'), 1),
            'protein' => round((float) $allTodayLogs->sum('protein'), 1),
            'carbs' => round((float) $allTodayLogs->sum('carbs'), 1),
            'fat' => round((float) $allTodayLogs->sum('fat'), 1),
            'fiber' => round((float) $allTodayLogs->sum('fiber'), 1),
        ];

        $foods = Food::query()
            ->accessibleBy($user)
            ->orderBy('name')
            ->get();

        return view('meal-logs.index', [
            'user' => $user,
            'date' => $date,
            'mealType' => $mealType,
            'search' => $search,
            'logs' => $logs,
            'totals' => $totals,
            'foods' => $foods,
            'mealTypes' => MealLog::mealTypes(),
            'categories' => Food::categories(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'food_id' => ['required', 'exists:foods,id'],
            'logged_date' => ['required', 'date'],
            'meal_type' => ['required', 'in:breakfast,lunch,dinner,snack'],
            'servings' => ['required', 'numeric', 'min:0.25', 'max:20'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'food_id.required' => 'Pilih makanan terlebih dahulu.',
            'servings.min' => 'Porsi minimal 0.25.',
        ]);

        $food = Food::query()->accessibleBy($user)->findOrFail($validated['food_id']);
        $servings = (float) $validated['servings'];

        MealLog::create([
            'user_id' => $user->id,
            'food_id' => $food->id,
            'logged_date' => $validated['logged_date'],
            'meal_type' => $validated['meal_type'],
            'food_name' => $food->name,
            'servings' => $servings,
            'serving_label' => $food->serving_size,
            'calories' => round($food->calories * $servings, 1),
            'protein' => round($food->protein * $servings, 1),
            'carbs' => round($food->carbs * $servings, 1),
            'fat' => round($food->fat * $servings, 1),
            'fiber' => round($food->fiber * $servings, 1),
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', $food->name.' ('.$servings.'x) berhasil dicatat ke log makan.');
    }

    public function storeCustomFood(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'in:protein,karbohidrat,sayur_buah,lemak_sehat,menu_lengkap,minuman_snack'],
            'serving_size' => ['required', 'string', 'max:60'],
            'calories' => ['required', 'numeric', 'min:0', 'max:5000'],
            'protein' => ['required', 'numeric', 'min:0', 'max:500'],
            'carbs' => ['required', 'numeric', 'min:0', 'max:500'],
            'fat' => ['required', 'numeric', 'min:0', 'max:300'],
            'fiber' => ['nullable', 'numeric', 'min:0', 'max:150'],
            'estimated_price' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'log_immediately' => ['nullable', 'boolean'],
            'logged_date' => ['nullable', 'date'],
            'meal_type' => ['nullable', 'in:breakfast,lunch,dinner,snack'],
        ]);

        $food = Food::create([
            'user_id' => $user->id,
            'name' => $validated['name'],
            'category' => $validated['category'],
            'serving_size' => $validated['serving_size'],
            'serving_grams' => 100,
            'calories' => $validated['calories'],
            'protein' => $validated['protein'],
            'carbs' => $validated['carbs'],
            'fat' => $validated['fat'],
            'fiber' => $validated['fiber'] ?? 0,
            'goal_tags' => [$user->goal],
            'diet_tags' => [],
            'estimated_price' => $validated['estimated_price'] ?? null,
            'is_approved' => true,
        ]);

        if ($request->boolean('log_immediately', true)) {
            MealLog::create([
                'user_id' => $user->id,
                'food_id' => $food->id,
                'logged_date' => $validated['logged_date'] ?? Carbon::today()->toDateString(),
                'meal_type' => $validated['meal_type'] ?? 'lunch',
                'food_name' => $food->name,
                'servings' => 1,
                'serving_label' => $food->serving_size,
                'calories' => $food->calories,
                'protein' => $food->protein,
                'carbs' => $food->carbs,
                'fat' => $food->fat,
                'fiber' => $food->fiber,
            ]);
        }

        return back()->with('success', 'Makanan custom "'.$food->name.'" berhasil disimpan.');
    }

    public function edit(Request $request, MealLog $mealLog): View
    {
        abort_if($mealLog->user_id !== $request->user()->id, 403);

        return view('meal-logs.edit', [
            'mealLog' => $mealLog,
            'mealTypes' => MealLog::mealTypes(),
        ]);
    }

    public function update(Request $request, MealLog $mealLog): RedirectResponse
    {
        abort_if($mealLog->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'logged_date' => ['required', 'date'],
            'meal_type' => ['required', 'in:breakfast,lunch,dinner,snack'],
            'servings' => ['required', 'numeric', 'min:0.25', 'max:20'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $newServings = (float) $validated['servings'];

        if ($mealLog->food) {
            $calories = round($mealLog->food->calories * $newServings, 1);
            $protein = round($mealLog->food->protein * $newServings, 1);
            $carbs = round($mealLog->food->carbs * $newServings, 1);
            $fat = round($mealLog->food->fat * $newServings, 1);
            $fiber = round($mealLog->food->fiber * $newServings, 1);
        } else {
            $ratio = $mealLog->servings > 0 ? ($newServings / $mealLog->servings) : 1;
            $calories = round($mealLog->calories * $ratio, 1);
            $protein = round($mealLog->protein * $ratio, 1);
            $carbs = round($mealLog->carbs * $ratio, 1);
            $fat = round($mealLog->fat * $ratio, 1);
            $fiber = round($mealLog->fiber * $ratio, 1);
        }

        $mealLog->update([
            'logged_date' => $validated['logged_date'],
            'meal_type' => $validated['meal_type'],
            'servings' => $newServings,
            'calories' => $calories,
            'protein' => $protein,
            'carbs' => $carbs,
            'fat' => $fat,
            'fiber' => $fiber,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('meal-logs.index', ['date' => $validated['logged_date']])
            ->with('success', 'Catatan makan berhasil diperbarui.');
    }

    public function destroy(Request $request, MealLog $mealLog): RedirectResponse
    {
        abort_if($mealLog->user_id !== $request->user()->id, 403);

        $date = $mealLog->logged_date->toDateString();
        $mealLog->delete();

        return redirect()->route('meal-logs.index', ['date' => $date])
            ->with('success', 'Catatan makan dihapus.');
    }
}
