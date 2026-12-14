<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Food extends Model
{
    use HasFactory;

    protected $table = 'foods';

    protected $fillable = [
        'user_id',
        'name',
        'category',
        'image_url',
        'serving_size',
        'serving_grams',
        'calories',
        'protein',
        'carbs',
        'fat',
        'fiber',
        'goal_tags',
        'diet_tags',
        'estimated_price',
        'notes',
        'is_approved',
    ];

    protected function casts(): array
    {
        return [
            'serving_grams' => 'float',
            'calories' => 'float',
            'protein' => 'float',
            'carbs' => 'float',
            'fat' => 'float',
            'fiber' => 'float',
            'goal_tags' => 'array',
            'diet_tags' => 'array',
            'estimated_price' => 'integer',
            'is_approved' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function mealLogs(): HasMany
    {
        return $this->hasMany(MealLog::class);
    }

    public function mealPlans(): HasMany
    {
        return $this->hasMany(MealPlan::class);
    }

    public function scopeAccessibleBy(Builder $query, User $user): Builder
    {
        return $query->where(function (Builder $q) use ($user) {
            $q->where(function (Builder $global) {
                $global->whereNull('user_id')->where('is_approved', true);
            })->orWhere('user_id', $user->id);
        });
    }

    public static function categories(): array
    {
        return [
            'protein' => 'Sumber Protein',
            'karbohidrat' => 'Karbohidrat',
            'sayur_buah' => 'Sayur & Buah',
            'lemak_sehat' => 'Lemak Sehat',
            'menu_lengkap' => 'Menu Lengkap',
            'minuman_snack' => 'Minuman & Snack',
        ];
    }

    public function categoryLabel(): string
    {
        return self::categories()[$this->category] ?? ucfirst($this->category);
    }

    public function imageUrl(): string
    {
        if ($this->image_url) {
            return str_starts_with($this->image_url, 'http') || str_starts_with($this->image_url, '/')
                ? $this->image_url
                : '/'.ltrim($this->image_url, '/');
        }

        return match ($this->category) {
            'protein' => '/images/foods/ayam-panggang.jpg',
            'karbohidrat' => '/images/foods/karbo-lokal.jpg',
            'sayur_buah' => '/images/foods/sayur-gado.jpg',
            'lemak_sehat' => '/images/foods/buah-alpukat.jpg',
            'minuman_snack' => '/images/foods/yogurt-smoothie.jpg',
            'menu_lengkap' => '/images/foods/daging-sapi.jpg',
            default => '/images/foods/ayam-panggang.jpg',
        };
    }
}
