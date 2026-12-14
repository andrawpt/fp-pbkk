<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MealPlanTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'goal',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(MealPlanTemplateItem::class);
    }

    public function goalLabel(): string
    {
        return match ($this->goal) {
            'cutting' => 'Diet / Cutting',
            'bulking' => 'Bulking',
            default => 'Maintenance',
        };
    }

    public function totalCalories(): float
    {
        return round($this->items->sum(fn (MealPlanTemplateItem $item) => ($item->food?->calories ?? 0) * $item->servings), 0);
    }

    public function totalProtein(): float
    {
        return round($this->items->sum(fn (MealPlanTemplateItem $item) => ($item->food?->protein ?? 0) * $item->servings), 1);
    }

    public function totalCarbs(): float
    {
        return round($this->items->sum(fn (MealPlanTemplateItem $item) => ($item->food?->carbs ?? 0) * $item->servings), 1);
    }

    public function totalFat(): float
    {
        return round($this->items->sum(fn (MealPlanTemplateItem $item) => ($item->food?->fat ?? 0) * $item->servings), 1);
    }
}
