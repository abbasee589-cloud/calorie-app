<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('challenges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('challenge_type');
            $table->decimal('target_distance_km', 8, 3);
            $table->string('food_item')->nullable();
            $table->integer('food_calories')->nullable();
            $table->decimal('distance_covered_km', 8, 3)->default(0);
            $table->decimal('calories_burned', 8, 2)->default(0);
            $table->integer('duration_seconds')->default(0);
            $table->boolean('completed')->default(false);
            $table->decimal('remaining_km', 8, 3)->default(0);

            // Location columns
            $table->decimal('start_latitude', 10, 8)->nullable();
            $table->decimal('start_longitude', 11, 8)->nullable();
            $table->decimal('end_latitude', 10, 8)->nullable();
            $table->decimal('end_longitude', 11, 8)->nullable();
        
            $table->integer('user_weight_kg')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('challenges');
    }
};
