<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminFoodController;
use App\Http\Controllers\Admin\AdminTemplateController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MealLogController;
use App\Http\Controllers\MealPlanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Public Landing Page
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('dashboard');
    }

    return view('welcome');
})->name('home');

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Authenticated Routes (All Roles)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Regular User Monitoring Routes
Route::middleware(['auth', 'role:user'])->group(function () {
    // User Dashboard & Trackers
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/weight-logs', [ProfileController::class, 'storeWeight'])->name('weight-logs.store');
    Route::delete('/weight-logs/{weightLog}', [ProfileController::class, 'destroyWeight'])->name('weight-logs.destroy');
    Route::post('/water-logs', [ProfileController::class, 'addWater'])->name('water-logs.add');
    Route::delete('/water-logs', [ProfileController::class, 'resetWater'])->name('water-logs.reset');

    // Food Logging CRUD & Custom Food
    Route::get('/meal-logs', [MealLogController::class, 'index'])->name('meal-logs.index');
    Route::post('/meal-logs', [MealLogController::class, 'store'])->name('meal-logs.store');
    Route::post('/custom-foods', [MealLogController::class, 'storeCustomFood'])->name('custom-foods.store');
    Route::get('/meal-logs/{mealLog}/edit', [MealLogController::class, 'edit'])->name('meal-logs.edit');
    Route::put('/meal-logs/{mealLog}', [MealLogController::class, 'update'])->name('meal-logs.update');
    Route::delete('/meal-logs/{mealLog}', [MealLogController::class, 'destroy'])->name('meal-logs.destroy');

    // Meal Planner CRUD, Auto-Generate & Preset Templates
    Route::get('/meal-plans', [MealPlanController::class, 'index'])->name('meal-plans.index');
    Route::post('/meal-plans', [MealPlanController::class, 'store'])->name('meal-plans.store');
    Route::post('/meal-plans/auto-generate', [MealPlanController::class, 'autoGenerate'])->name('meal-plans.auto-generate');
    Route::post('/meal-plans/apply-template/{template}', [MealPlanController::class, 'applyTemplate'])->name('meal-plans.apply-template');
    Route::put('/meal-plans/{mealPlan}', [MealPlanController::class, 'update'])->name('meal-plans.update');
    Route::post('/meal-plans/{mealPlan}/complete', [MealPlanController::class, 'completeAndLog'])->name('meal-plans.complete');
    Route::delete('/meal-plans/{mealPlan}', [MealPlanController::class, 'destroy'])->name('meal-plans.destroy');

    // Smart Food Recommendations
    Route::get('/recommendations', [RecommendationController::class, 'index'])->name('recommendations.index');

    // Nutrition Reports & PDF Export
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
});

// Admin Panel (Admin Role Only — aktif ketika modul Admin tersedia)
if (class_exists(AdminDashboardController::class)) {
    Route::middleware(['auth', 'role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::post('foods/{food}/promote', [AdminFoodController::class, 'promote'])->name('foods.promote');
            Route::resource('foods', AdminFoodController::class)->except(['show']);
            Route::resource('templates', AdminTemplateController::class)->except(['show']);
            Route::resource('users', AdminUserController::class)->except(['show']);
        });
}
