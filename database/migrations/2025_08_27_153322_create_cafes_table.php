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
        Schema::create('cafes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('address');
            $table->string('city');
            $table->string('state')->nullable();
            $table->string('country');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->json('hours')->nullable(); // Store opening hours as JSON
            
            // Aggregated ratings (will be calculated from reviews)
            $table->decimal('avg_coffee_rating', 3, 2)->default(0);
            $table->decimal('avg_food_rating', 3, 2)->default(0);
            $table->decimal('avg_atmosphere_rating', 3, 2)->default(0);
            $table->decimal('avg_service_rating', 3, 2)->default(0);
            $table->decimal('avg_value_rating', 3, 2)->default(0);
            $table->decimal('overall_rating', 3, 2)->default(0);
            $table->integer('total_reviews')->default(0);
            
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            
            // Indexes for search and performance
            $table->index(['name', 'city']);
            $table->index('overall_rating');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cafes');
    }
};