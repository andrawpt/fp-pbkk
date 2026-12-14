<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WeightLog;
use App\Services\NutritionCalculatorService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if ($request->user()->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Email atau password tidak sesuai.'])
            ->onlyInput('email');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request, NutritionCalculatorService $calculator): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'gender' => ['required', 'in:male,female'],
            'age' => ['required', 'integer', 'min:13', 'max:100'],
            'height_cm' => ['required', 'numeric', 'min:100', 'max:250'],
            'weight_kg' => ['required', 'numeric', 'min:30', 'max:250'],
            'target_weight_kg' => ['nullable', 'numeric', 'min:30', 'max:250'],
            'activity_level' => ['required', 'in:sedentary,light,moderate,active,very_active'],
            'goal' => ['required', 'in:cutting,maintenance,bulking'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $targets = $calculator->calculateTargets(
            $validated['gender'],
            (int) $validated['age'],
            (float) $validated['height_cm'],
            (float) $validated['weight_kg'],
            $validated['activity_level'],
            $validated['goal']
        );

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
            'gender' => $validated['gender'],
            'age' => $validated['age'],
            'height_cm' => $validated['height_cm'],
            'weight_kg' => $validated['weight_kg'],
            'target_weight_kg' => $validated['target_weight_kg'] ?? $validated['weight_kg'],
            'activity_level' => $validated['activity_level'],
            'goal' => $validated['goal'],
            'daily_calorie_target' => $targets['daily_calorie_target'],
            'daily_protein_target' => $targets['daily_protein_target'],
            'daily_carbs_target' => $targets['daily_carbs_target'],
            'daily_fat_target' => $targets['daily_fat_target'],
            'daily_water_target_ml' => $targets['daily_water_target_ml'],
            'dietary_preference' => 'normal',
        ]);

        WeightLog::create([
            'user_id' => $user->id,
            'logged_date' => Carbon::today()->toDateString(),
            'weight_kg' => $validated['weight_kg'],
            'notes' => 'Berat badan awal saat pendaftaran',
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Selamat datang di NutriPlan! Target kalori & makro harianmu sudah dihitung otomatis.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }
}
