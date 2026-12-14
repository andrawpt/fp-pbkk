<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MealPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'food_id',
        'plan_date',
        'meal_type',
        'servings',
        'is_completed',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'plan_date' => 'date',
            'servings' => 'float',
            'is_completed' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function food(): BelongsTo
    {
        return $this->belongsTo(Food::class);
    }

    public function mealTypeLabel(): string
    {
        return MealLog::mealTypes()[$this->meal_type] ?? ucfirst($this->meal_type);
    }

    public function totalCalories(): float
    {
        return round(($this->food?->calories ?? 0) * $this->servings, 1);
    }

    public function totalProtein(): float
    {
        return round(($this->food?->protein ?? 0) * $this->servings, 1);
    }

    public function totalCarbs(): float
    {
        return round(($this->food?->carbs ?? 0) * $this->servings, 1);
    }

    public function totalFat(): float
    {
        return round(($this->food?->fat ?? 0) * $this->servings, 1);
    }
}
