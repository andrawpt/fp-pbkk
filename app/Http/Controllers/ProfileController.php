<?php

namespace App\Http\Controllers;

use App\Models\WaterLog;
use App\Models\WeightLog;
use App\Services\NutritionCalculatorService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request, NutritionCalculatorService $calculator): View
    {
        $user = $request->user();
        $calculated = null;

        if ($user->gender && $user->age && $user->height_cm && $user->weight_kg) {
            $calculated = $calculator->calculateTargets(
                $user->gender,
                $user->age,
                $user->height_cm,
                $user->weight_kg,
                $user->activity_level,
                $user->goal
            );
        }

        $weightLogs = WeightLog::where('user_id', $user->id)
            ->orderByDesc('logged_date')
            ->paginate(10);

        return view('profile.edit', [
            'user' => $user,
            'calculated' => $calculated,
            'weightLogs' => $weightLogs,
        ]);
    }

    public function update(Request $request, NutritionCalculatorService $calculator): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'gender' => ['required', 'in:male,female'],
            'age' => ['required', 'integer', 'min:13', 'max:100'],
            'height_cm' => ['required', 'numeric', 'min:100', 'max:250'],
            'weight_kg' => ['required', 'numeric', 'min:30', 'max:250'],
            'target_weight_kg' => ['nullable', 'numeric', 'min:30', 'max:250'],
            'activity_level' => ['required', 'in:sedentary,light,moderate,active,very_active'],
            'goal' => ['required', 'in:cutting,maintenance,bulking'],
            'dietary_preference' => ['required', 'in:normal,high_protein,low_carb,vegetarian,budget'],
            'auto_calculate' => ['nullable', 'boolean'],
            'daily_calorie_target' => ['nullable', 'integer', 'min:1000', 'max:6000'],
            'daily_protein_target' => ['nullable', 'integer', 'min:30', 'max:400'],
            'daily_carbs_target' => ['nullable', 'integer', 'min:30', 'max:800'],
            'daily_fat_target' => ['nullable', 'integer', 'min:20', 'max:250'],
            'daily_water_target_ml' => ['nullable', 'integer', 'min:1000', 'max:6000'],
        ]);

        if ($request->boolean('auto_calculate', true)) {
            $targets = $calculator->calculateTargets(
                $validated['gender'],
                (int) $validated['age'],
                (float) $validated['height_cm'],
                (float) $validated['weight_kg'],
                $validated['activity_level'],
                $validated['goal']
            );

            $validated['daily_calorie_target'] = $targets['daily_calorie_target'];
            $validated['daily_protein_target'] = $targets['daily_protein_target'];
            $validated['daily_carbs_target'] = $targets['daily_carbs_target'];
            $validated['daily_fat_target'] = $targets['daily_fat_target'];
            $validated['daily_water_target_ml'] = $targets['daily_water_target_ml'];
        }

        unset($validated['auto_calculate']);

        $user->update($validated);

        return redirect()->route('profile.edit')
            ->with('success', 'Profil dan target gizi berhasil diperbarui untuk mode '.$user->goalLabel().'.');
    }

    public function storeWeight(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'logged_date' => ['required', 'date'],
            'weight_kg' => ['required', 'numeric', 'min:30', 'max:250'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();

        WeightLog::updateOrCreate(
            [
                'user_id' => $user->id,
                'logged_date' => $validated['logged_date'],
            ],
            [
                'weight_kg' => $validated['weight_kg'],
                'notes' => $validated['notes'] ?? null,
            ]
        );

        // Keep latest weight synced on user profile
        $latestWeight = WeightLog::where('user_id', $user->id)
            ->orderByDesc('logged_date')
            ->first();

        if ($latestWeight) {
            $user->update(['weight_kg' => $latestWeight->weight_kg]);
        }

        return back()->with('success', 'Catatan berat badan berhasil disimpan.');
    }

    public function destroyWeight(Request $request, WeightLog $weightLog): RedirectResponse
    {
        abort_if($weightLog->user_id !== $request->user()->id, 403);
        $weightLog->delete();

        return back()->with('success', 'Catatan berat badan dihapus.');
    }

    public function addWater(Request $request): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'logged_date' => ['nullable', 'date'],
            'amount_ml' => ['required', 'integer', 'min:50', 'max:2000'],
        ]);

        $user = $request->user();
        $date = $validated['logged_date'] ?? Carbon::today()->toDateString();

        WaterLog::create([
            'user_id' => $user->id,
            'logged_date' => $date,
            'amount_ml' => $validated['amount_ml'],
        ]);

        if ($request->expectsJson()) {
            $waterToday = (int) WaterLog::where('user_id', $user->id)
                ->whereDate('logged_date', $date)
                ->sum('amount_ml');

            $target = max(1, (int) $user->daily_water_target_ml);

            return response()->json([
                'water_today' => $waterToday,
                'target_ml' => $target,
                'percent' => min(100, (int) round(($waterToday / $target) * 100)),
            ]);
        }

        return back()->with('success', 'Asupan air +'.$validated['amount_ml'].' ml berhasil dicatat.');
    }

    public function resetWater(Request $request): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $user = $request->user();
        $date = $request->input('logged_date', Carbon::today()->toDateString());

        WaterLog::where('user_id', $user->id)
            ->whereDate('logged_date', $date)
            ->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'water_today' => 0,
                'target_ml' => max(1, (int) $user->daily_water_target_ml),
                'percent' => 0,
            ]);
        }

        return back()->with('success', 'Catatan air minum hari ini direset.');
    }
}
