<?php

namespace Database\Seeders;

use App\Models\Food;
use App\Models\MealPlanTemplate;
use Illuminate\Database\Seeder;

class MealPlanTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $foods = Food::whereNull('user_id')->get()->keyBy('name');
        if ($foods->isEmpty()) {
            return;
        }

        $presets = [
            [
                'name' => 'Paket Cutting Anak Kos (1.700–1.900 kcal)',
                'goal' => 'cutting',
                'description' => 'Menu defisit kalori ramah kantong dengan protein tinggi dari dada ayam, telur, tempe, dan nasi merah.',
                'items' => [
                    ['meal_type' => 'breakfast', 'name' => 'Oatmeal Masak (Rolled Oats)', 'servings' => 1],
                    ['meal_type' => 'breakfast', 'name' => 'Telur Ayam Rebus (2 Butir)', 'servings' => 1],
                    ['meal_type' => 'lunch', 'name' => 'Nasi Merah + Dada Ayam Bakar + Lalapan', 'servings' => 1],
                    ['meal_type' => 'snack', 'name' => 'Apel Fuji (1 Buah)', 'servings' => 1],
                    ['meal_type' => 'dinner', 'name' => 'Dada Ayam Panggang Tanpa Kulit', 'servings' => 1.5],
                    ['meal_type' => 'dinner', 'name' => 'Tempe Panggang / Kukus', 'servings' => 1],
                    ['meal_type' => 'dinner', 'name' => 'Brokoli Kukus', 'servings' => 1],
                ],
            ],
            [
                'name' => 'Paket Bulking High Protein (2.600+ kcal)',
                'goal' => 'bulking',
                'description' => 'Surplus kalori bersih dengan smoothie bulking, rice bowl sapi, salmon, dan sumber karbohidrat padat.',
                'items' => [
                    ['meal_type' => 'breakfast', 'name' => 'Overnight Oats Protein + Chia Seed & Pisang', 'servings' => 1],
                    ['meal_type' => 'breakfast', 'name' => 'Telur Ayam Rebus (2 Butir)', 'servings' => 1],
                    ['meal_type' => 'lunch', 'name' => 'Rice Bowl Daging Sapi Teriyaki + Telur + Brokoli', 'servings' => 1],
                    ['meal_type' => 'snack', 'name' => 'Smoothie Bulking (Oat + Pisang + Susu + Selai Kacang)', 'servings' => 1],
                    ['meal_type' => 'dinner', 'name' => 'Ikan Salmon Panggang', 'servings' => 1.5],
                    ['meal_type' => 'dinner', 'name' => 'Nasi Putih', 'servings' => 1.5],
                ],
            ],
            [
                'name' => 'Paket Maintenance Seimbang',
                'goal' => 'maintenance',
                'description' => 'Kombinasi menu harian seimbang untuk menjaga berat badan ideal dan energi stabil sepanjang hari.',
                'items' => [
                    ['meal_type' => 'breakfast', 'name' => 'Roti Gandum Utuh (2 Lembar)', 'servings' => 1],
                    ['meal_type' => 'breakfast', 'name' => 'Telur Ayam Rebus (2 Butir)', 'servings' => 1],
                    ['meal_type' => 'lunch', 'name' => 'Gado-Gado Tanpa Kerupuk (Bumbu Kacang Sedang)', 'servings' => 1],
                    ['meal_type' => 'snack', 'name' => 'Greek Yogurt Plain Low-Fat', 'servings' => 1],
                    ['meal_type' => 'dinner', 'name' => 'Ikan Kembung Bakar', 'servings' => 1],
                    ['meal_type' => 'dinner', 'name' => 'Ubi Jalar Kukus (Cilembu/Ungu)', 'servings' => 1],
                    ['meal_type' => 'dinner', 'name' => 'Tumis Bayam & Bawang Putih', 'servings' => 1],
                ],
            ],
        ];

        foreach ($presets as $preset) {
            $template = MealPlanTemplate::updateOrCreate(
                ['name' => $preset['name']],
                [
                    'goal' => $preset['goal'],
                    'description' => $preset['description'],
                    'is_active' => true,
                ]
            );

            $template->items()->delete();

            foreach ($preset['items'] as $item) {
                $food = $foods->get($item['name']);
                if ($food) {
                    $template->items()->create([
                        'food_id' => $food->id,
                        'meal_type' => $item['meal_type'],
                        'servings' => $item['servings'],
                    ]);
                }
            }
        }
    }
}
