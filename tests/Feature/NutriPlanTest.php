<?php

namespace Tests\Feature;

use App\Models\Food;
use App\Models\MealLog;
use App\Models\MealPlan;
use App\Models\User;
use Database\Seeders\FoodSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NutriPlanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(FoodSeeder::class);
    }

    public function test_guest_can_register_and_gets_calculated_nutrition_targets(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'gender' => 'male',
            'age' => 22,
            'height_cm' => 175,
            'weight_kg' => 75,
            'target_weight_kg' => 68,
            'activity_level' => 'moderate',
            'goal' => 'cutting',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $user = User::where('email', 'budi@example.com')->firstOrFail();
        $this->assertEquals('user', $user->role);
        $this->assertEquals('cutting', $user->goal);
        $this->assertGreaterThan(1500, $user->daily_calorie_target);
        $this->assertGreaterThan(100, $user->daily_protein_target);
    }

    public function test_role_middleware_blocks_regular_user_from_admin_routes(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($user)->get('/admin/foods')->assertForbidden();
        $this->actingAs($user)->get('/admin/users')->assertForbidden();
    }

    public function test_user_can_crud_meal_logs_and_create_custom_food(): void
    {
        $user = User::factory()->create(['role' => 'user', 'goal' => 'bulking']);
        $food = Food::firstOrFail();
        $today = now()->toDateString();

        // Create meal log
        $this->actingAs($user)->post('/meal-logs', [
            'food_id' => $food->id,
            'logged_date' => $today,
            'meal_type' => 'lunch',
            'servings' => 1.5,
            'notes' => 'Porsi bulking',
        ])->assertRedirect();

        $log = MealLog::where('user_id', $user->id)->firstOrFail();
        $this->assertEquals(round($food->calories * 1.5, 1), $log->calories);

        // Update meal log
        $this->actingAs($user)->put('/meal-logs/'.$log->id, [
            'logged_date' => $today,
            'meal_type' => 'dinner',
            'servings' => 2,
            'notes' => 'Diubah jadi 2 porsi',
        ])->assertRedirect();

        $log->refresh();
        $this->assertEquals('dinner', $log->meal_type);
        $this->assertEquals(round($food->calories * 2, 1), $log->calories);

        // Create custom food & log immediately
        $this->actingAs($user)->post('/custom-foods', [
            'name' => 'Nasi Goreng Telur Homemade',
            'category' => 'menu_lengkap',
            'serving_size' => '1 piring',
            'calories' => 520,
            'protein' => 20,
            'carbs' => 65,
            'fat' => 18,
            'log_immediately' => 1,
            'logged_date' => $today,
            'meal_type' => 'breakfast',
        ])->assertRedirect();

        $this->assertDatabaseHas('foods', ['name' => 'Nasi Goreng Telur Homemade', 'user_id' => $user->id]);

        // Delete meal log
        $this->actingAs($user)->delete('/meal-logs/'.$log->id)->assertRedirect();
        $this->assertDatabaseMissing('meal_logs', ['id' => $log->id]);
    }

    public function test_user_can_auto_generate_meal_plan_and_complete_to_log(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'goal' => 'cutting',
            'daily_calorie_target' => 1900,
        ]);
        $today = now()->toDateString();

        $this->actingAs($user)->post('/meal-plans/auto-generate', [
            'plan_date' => $today,
        ])->assertRedirect();

        $plan = MealPlan::where('user_id', $user->id)->firstOrFail();
        $this->assertFalse($plan->is_completed);

        $this->actingAs($user)->post('/meal-plans/'.$plan->id.'/complete')
            ->assertRedirect();

        $plan->refresh();
        $this->assertTrue($plan->is_completed);
        $this->assertDatabaseHas('meal_logs', [
            'user_id' => $user->id,
            'food_id' => $plan->food_id,
        ]);
    }

    public function test_user_can_view_dashboard_recommendations_and_export_pdf_report(): void
    {
        $user = User::factory()->create(['role' => 'user', 'goal' => 'cutting']);
        $food = Food::firstOrFail();

        MealLog::create([
            'user_id' => $user->id,
            'food_id' => $food->id,
            'logged_date' => now()->toDateString(),
            'meal_type' => 'breakfast',
            'food_name' => $food->name,
            'servings' => 1,
            'serving_label' => $food->serving_size,
            'calories' => $food->calories,
            'protein' => $food->protein,
            'carbs' => $food->carbs,
            'fat' => $food->fat,
            'fiber' => $food->fiber,
        ]);

        $this->actingAs($user)->get('/dashboard')->assertOk();
        $this->actingAs($user)->get('/recommendations?diet=high_protein')->assertOk();
        $this->actingAs($user)->get('/reports')->assertOk();

        $pdfResponse = $this->actingAs($user)->get('/reports/pdf');
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $pdfResponse->getContent());
    }

    public function test_admin_can_access_dashboard_and_manage_foods_and_users(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/foods')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertOk();

        // Admin creates food
        $this->actingAs($admin)->post('/admin/foods', [
            'name' => 'Ikan Tuna Panggang',
            'category' => 'protein',
            'serving_size' => '100g',
            'serving_grams' => 100,
            'calories' => 144,
            'protein' => 23.3,
            'carbs' => 0,
            'fat' => 4.9,
            'fiber' => 0,
            'goal_tags' => ['cutting', 'bulking'],
            'diet_tags' => ['high_protein'],
            'estimated_price' => 18000,
        ])->assertRedirect('/admin/foods');

        $this->assertDatabaseHas('foods', ['name' => 'Ikan Tuna Panggang']);

        // Admin creates user
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Siti Rahma',
            'email' => 'siti@example.com',
            'password' => 'password123',
            'role' => 'user',
            'goal' => 'maintenance',
            'daily_calorie_target' => 2000,
            'daily_protein_target' => 120,
            'daily_carbs_target' => 230,
            'daily_fat_target' => 65,
        ])->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', ['email' => 'siti@example.com']);
    }

    public function test_user_can_add_and_reset_water_via_json_without_page_reload(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'daily_water_target_ml' => 2000,
        ]);
        $today = now()->toDateString();

        $this->actingAs($user)
            ->postJson('/water-logs', [
                'logged_date' => $today,
                'amount_ml' => 500,
            ])
            ->assertOk()
            ->assertJson([
                'water_today' => 500,
                'target_ml' => 2000,
                'percent' => 25,
            ]);

        $this->actingAs($user)
            ->deleteJson('/water-logs', ['logged_date' => $today])
            ->assertOk()
            ->assertJson([
                'water_today' => 0,
                'percent' => 0,
            ]);
    }

    public function test_admin_can_promote_custom_food_and_manage_preset_templates(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user', 'goal' => 'cutting']);
        $food = Food::firstOrFail();

        // Admin should not access user-only nutrition reports
        $this->actingAs($admin)->get('/reports')->assertForbidden();

        // User creates custom food, Admin promotes it to global catalog
        $customFood = Food::create([
            'user_id' => $user->id,
            'name' => 'Pepes Ikan Tongkol',
            'category' => 'protein',
            'serving_size' => '1 bungkus',
            'serving_grams' => 120,
            'calories' => 180,
            'protein' => 26,
            'carbs' => 3,
            'fat' => 6,
            'is_approved' => true,
        ]);

        $this->actingAs($admin)
            ->post('/admin/foods/'.$customFood->id.'/promote')
            ->assertRedirect();

        $customFood->refresh();
        $this->assertNull($customFood->user_id);

        // Admin creates a preset meal plan template
        $this->actingAs($admin)
            ->post('/admin/templates', [
                'name' => 'Paket Cutting Harian',
                'goal' => 'cutting',
                'description' => 'Menu rendah kalori',
                'is_active' => 1,
                'items' => [
                    ['meal_type' => 'breakfast', 'food_id' => $food->id, 'servings' => 1],
                    ['meal_type' => 'lunch', 'food_id' => $customFood->id, 'servings' => 1],
                ],
            ])
            ->assertRedirect('/admin/templates');

        $template = \App\Models\MealPlanTemplate::where('name', 'Paket Cutting Harian')->firstOrFail();

        // User applies preset template to today's meal plan
        $today = now()->toDateString();
        $this->actingAs($user)
            ->post('/meal-plans/apply-template/'.$template->id, ['plan_date' => $today])
            ->assertRedirect();

        $this->assertDatabaseHas('meal_plans', [
            'user_id' => $user->id,
            'food_id' => $customFood->id,
        ]);
    }
}
