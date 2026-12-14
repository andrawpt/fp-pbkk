<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MealPlanTemplateItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'meal_plan_template_id',
        'food_id',
        'meal_type',
        'servings',
    ];

    protected function casts(): array
    {
        return [
            'servings' => 'float',
        ];
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(MealPlanTemplate::class, 'meal_plan_template_id');
    }

    public function food(): BelongsTo
    {
        return $this->belongsTo(Food::class);
    }

    public function mealTypeLabel(): string
    {
        return MealLog::mealTypes()[$this->meal_type] ?? ucfirst($this->meal_type);
    }
}
