<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Models\MealLog;
use App\Models\MealPlanTemplate;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalFoods = Food::whereNull('user_id')->count();
        $totalCustomFoods = Food::whereNotNull('user_id')->count();
        $totalTemplates = MealPlanTemplate::where('is_active', true)->count();
        $totalMealLogs = MealLog::count();

        $goalStats = [
            'cutting' => User::where('role', 'user')->where('goal', 'cutting')->count(),
            'maintenance' => User::where('role', 'user')->where('goal', 'maintenance')->count(),
            'bulking' => User::where('role', 'user')->where('goal', 'bulking')->count(),
        ];

        $avgCaloriesByGoal = [
            'cutting' => round((float) User::where('role', 'user')->where('goal', 'cutting')->avg('daily_calorie_target')),
            'maintenance' => round((float) User::where('role', 'user')->where('goal', 'maintenance')->avg('daily_calorie_target')),
            'bulking' => round((float) User::where('role', 'user')->where('goal', 'bulking')->avg('daily_calorie_target')),
        ];

        $rawCategoryCounts = Food::whereNull('user_id')
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $categoryStats = [];
        foreach (Food::categories() as $key => $label) {
            $categoryStats[] = [
                'key' => $key,
                'label' => $label,
                'total' => (int) ($rawCategoryCounts[$key] ?? 0),
            ];
        }

        $recentUsers = User::latest()->limit(6)->get();

        $popularFoods = MealLog::selectRaw('food_name, COUNT(*) as total_logged, AVG(calories) as avg_calories')
            ->groupBy('food_name')
            ->orderByDesc('total_logged')
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalAdmins',
            'totalFoods',
            'totalCustomFoods',
            'totalTemplates',
            'totalMealLogs',
            'goalStats',
            'avgCaloriesByGoal',
            'categoryStats',
            'recentUsers',
            'popularFoods'
        ));
    }
}
