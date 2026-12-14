<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MealLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'food_id',
        'logged_date',
        'meal_type',
        'food_name',
        'servings',
        'serving_label',
        'calories',
        'protein',
        'carbs',
        'fat',
        'fiber',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'logged_date' => 'date',
            'servings' => 'float',
            'calories' => 'float',
            'protein' => 'float',
            'carbs' => 'float',
            'fat' => 'float',
            'fiber' => 'float',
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

    public static function mealTypes(): array
    {
        return [
            'breakfast' => 'Sarapan',
            'lunch' => 'Makan Siang',
            'dinner' => 'Makan Malam',
            'snack' => 'Camilan',
        ];
    }

    public function mealTypeLabel(): string
    {
        return self::mealTypes()[$this->meal_type] ?? ucfirst($this->meal_type);
    }
}
