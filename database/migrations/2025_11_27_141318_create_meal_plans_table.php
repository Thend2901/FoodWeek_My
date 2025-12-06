<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('meal_plans', function (Blueprint $table) {
            $table->id('meal_plan_id');
            $table->date('plan_date');
            $table->date('meal_time');
            $table->string('slot_type');
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('user_id')->on('users');
            $table->unsignedBigInteger('dish_id');
            $table->foreign('dish_id')->references('dish_id')->on('dishes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.4
     */
    public function down(): void
    {
        Schema::dropIfExists('meal_plans');
    }
};