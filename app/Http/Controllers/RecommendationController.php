<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\MealLog;
use App\Services\NutritionCalculatorService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecommendationController extends Controller
{
    public function index(Request $request, NutritionCalculatorService $calculator): View
    {
        $user = $request->user();
        $today = Carbon::today()->toDateString();
        $dietFilter = $request->query('diet');
        $category = $request->query('category');
        $search = $request->query('search');
        $maxPrice = $request->query('max_price');

        $todayLogs = MealLog::where('user_id', $user->id)
            ->whereDate('logged_date', $today)
            ->get();

        $todayTotals = [
            'calories' => round((float) $todayLogs->sum('calories'), 1),
            'protein' => round((float) $todayLogs->sum('protein'), 1),
            'carbs' => round((float) $todayLogs->sum('carbs'), 1),
            'fat' => round((float) $todayLogs->sum('fat'), 1),
        ];

        $recommendations = $calculator->recommendFoods($user, $todayTotals, $dietFilter, $category, 24);

        if ($search) {
            $needle = mb_strtolower($search);
            $recommendations = $recommendations->filter(function (array $item) use ($needle) {
                return str_contains(mb_strtolower($item['food']->name), $needle)
                    || str_contains(mb_strtolower((string) $item['food']->notes), $needle);
            })->values();
        }

        if ($maxPrice && is_numeric($maxPrice)) {
            $limitPrice = (int) $maxPrice;
            $recommendations = $recommendations->filter(function (array $item) use ($limitPrice) {
                return $item['food']->estimated_price !== null && $item['food']->estimated_price <= $limitPrice;
            })->values();
        }

        return view('recommendations.index', [
            'user' => $user,
            'today' => $today,
            'todayTotals' => $todayTotals,
            'recommendations' => $recommendations,
            'dietFilter' => $dietFilter,
            'category' => $category,
            'search' => $search,
            'maxPrice' => $maxPrice,
            'categories' => Food::categories(),
            'mealTypes' => MealLog::mealTypes(),
        ]);
    }
}
