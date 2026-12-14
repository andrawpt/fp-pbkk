<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('category', 40)->index();
            $table->string('serving_size', 80)->default('100g');
            $table->decimal('serving_grams', 7, 1)->default(100);
            $table->decimal('calories', 7, 1);
            $table->decimal('protein', 6, 1);
            $table->decimal('carbs', 6, 1);
            $table->decimal('fat', 6, 1);
            $table->decimal('fiber', 6, 1)->default(0);
            $table->json('goal_tags')->nullable();
            $table->json('diet_tags')->nullable();
            $table->unsignedInteger('estimated_price')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_approved')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foods');
    }
};
