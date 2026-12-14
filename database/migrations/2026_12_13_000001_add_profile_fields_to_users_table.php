<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('user')->index()->after('password');
            $table->string('gender', 10)->nullable()->after('role');
            $table->unsignedTinyInteger('age')->nullable()->after('gender');
            $table->decimal('height_cm', 5, 1)->nullable()->after('age');
            $table->decimal('weight_kg', 5, 1)->nullable()->after('height_cm');
            $table->decimal('target_weight_kg', 5, 1)->nullable()->after('weight_kg');
            $table->string('activity_level', 20)->default('moderate')->after('target_weight_kg');
            $table->string('goal', 20)->default('maintenance')->after('activity_level');
            $table->unsignedInteger('daily_calorie_target')->default(2000)->after('goal');
            $table->unsignedInteger('daily_protein_target')->default(130)->after('daily_calorie_target');
            $table->unsignedInteger('daily_carbs_target')->default(220)->after('daily_protein_target');
            $table->unsignedInteger('daily_fat_target')->default(65)->after('daily_carbs_target');
            $table->unsignedInteger('daily_water_target_ml')->default(2500)->after('daily_fat_target');
            $table->string('dietary_preference', 30)->default('normal')->after('daily_water_target_ml');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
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
            ]);
        });
    }
};
