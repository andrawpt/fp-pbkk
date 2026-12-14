<?php

namespace App\Http\Controllers;

use App\Models\MealLog;
use App\Models\MealPlan;
use App\Models\WaterLog;
use App\Models\WeightLog;
use App\Services\NutritionCalculatorService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, NutritionCalculatorService $calculator): View
    {
        $user = $request->user();
        $selectedDate = $request->query('date', Carbon::today()->toDateString());

        try {
            $date = Carbon::parse($selectedDate)->toDateString();
        } catch (\Throwable) {
            $date = Carbon::today()->toDateString();
        }

        $logs = MealLog::where('user_id', $user->id)
            ->whereDate('logged_date', $date)
            ->orderBy('created_at')
            ->get();

        $totals = [
            'calories' => round((float) $logs->sum('calories'), 1),
            'protein' => round((float) $logs->sum('protein'), 1),
            'carbs' => round((float) $logs->sum('carbs'), 1),
            'fat' => round((float) $logs->sum('fat'), 1),
            'fiber' => round((float) $logs->sum('fiber'), 1),
        ];

        $waterToday = (int) WaterLog::where('user_id', $user->id)
            ->whereDate('logged_date', $date)
            ->sum('amount_ml');

        $plansToday = MealPlan::with('food')
            ->where('user_id', $user->id)
            ->whereDate('plan_date', $date)
            ->orderByRaw("CASE meal_type WHEN 'breakfast' THEN 1 WHEN 'lunch' THEN 2 WHEN 'snack' THEN 3 WHEN 'dinner' THEN 4 ELSE 5 END")
            ->get();

        // 7-day calorie trend
        $startDate = Carbon::parse($date)->subDays(6)->toDateString();
        $weeklyRaw = MealLog::where('user_id', $user->id)
            ->whereBetween('logged_date', [$startDate, $date])
            ->get()
            ->groupBy(fn (MealLog $log) => $log->logged_date->toDateString());

        $weeklyChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::parse($date)->subDays($i);
            $key = $day->toDateString();
            $dayLogs = $weeklyRaw->get($key, collect());
            $weeklyChart[] = [
                'label' => $day->translatedFormat('d M'),
                'date' => $key,
                'calories' => round((float) $dayLogs->sum('calories'), 0),
                'protein' => round((float) $dayLogs->sum('protein'), 0),
            ];
        }

        // Recent weight history
        $weightLogs = WeightLog::where('user_id', $user->id)
            ->orderByDesc('logged_date')
            ->limit(7)
            ->get()
            ->reverse()
            ->values();

        $recommendations = $calculator->recommendFoods($user, $totals, null, null, 4);

        $bodyStats = null;
        if ($user->gender && $user->age && $user->height_cm && $user->weight_kg) {
            $bodyStats = $calculator->calculateTargets(
                $user->gender,
                $user->age,
                $user->height_cm,
                $user->weight_kg,
                $user->activity_level,
                $user->goal
            );
        }

        return view('dashboard.index', [
            'user' => $user,
            'date' => $date,
            'logs' => $logs,
            'logsByMeal' => $logs->groupBy('meal_type'),
            'totals' => $totals,
            'waterToday' => $waterToday,
            'plansToday' => $plansToday,
            'weeklyChart' => $weeklyChart,
            'weightLogs' => $weightLogs,
            'recommendations' => $recommendations,
            'bodyStats' => $bodyStats,
            'mealTypes' => MealLog::mealTypes(),
        ]);
    }
}
