<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meal_plan_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('goal', 20)->index();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('meal_plan_template_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meal_plan_template_id')->constrained('meal_plan_templates')->cascadeOnDelete();
            $table->foreignId('food_id')->constrained('foods')->cascadeOnDelete();
            $table->string('meal_type', 20);
            $table->decimal('servings', 5, 2)->default(1.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meal_plan_template_items');
        Schema::dropIfExists('meal_plan_templates');
    }
};
