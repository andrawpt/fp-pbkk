<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'gender',
        'age',
        'height_cm',
        'weight_kg',
        'target_weight_kg',
        'activity_level',
        'goal',
        'daily_calorie_target',
        'daily_protein_target',
        'daily_carbs_target',
        'daily_fat_target',
        'daily_water_target_ml',
        'dietary_preference',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'age' => 'integer',
            'height_cm' => 'float',
            'weight_kg' => 'float',
            'target_weight_kg' => 'float',
            'daily_calorie_target' => 'integer',
            'daily_protein_target' => 'integer',
            'daily_carbs_target' => 'integer',
            'daily_fat_target' => 'integer',
            'daily_water_target_ml' => 'integer',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function foods(): HasMany
    {
        return $this->hasMany(Food::class);
    }

    public function mealLogs(): HasMany
    {
        return $this->hasMany(MealLog::class);
    }

    public function mealPlans(): HasMany
    {
        return $this->hasMany(MealPlan::class);
    }

    public function weightLogs(): HasMany
    {
        return $this->hasMany(WeightLog::class);
    }

    public function waterLogs(): HasMany
    {
        return $this->hasMany(WaterLog::class);
    }

    public function goalLabel(): string
    {
        return match ($this->goal) {
            'cutting' => 'Diet / Cutting',
            'bulking' => 'Bulking',
            default => 'Maintenance',
        };
    }

    public function activityLabel(): string
    {
        return match ($this->activity_level) {
            'sedentary' => 'Minim Aktivitas (Duduk/Kerja Meja)',
            'light' => 'Ringan (Olahraga 1–3x/minggu)',
            'moderate' => 'Sedang (Olahraga 3–5x/minggu)',
            'active' => 'Aktif (Olahraga 6–7x/minggu)',
            'very_active' => 'Sangat Aktif (Latihan Intens/Atlet)',
            default => 'Sedang',
        };
    }
}
