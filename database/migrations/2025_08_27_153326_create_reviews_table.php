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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('cafe_id')->constrained()->onDelete('cascade');
            
            // Phase 1: Required 5-star categorical ratings
            $table->tinyInteger('coffee_rating'); // 1-5 stars
            $table->tinyInteger('food_rating');   // 1-5 stars
            $table->tinyInteger('atmosphere_rating'); // 1-5 stars
            $table->tinyInteger('service_rating'); // 1-5 stars
            $table->tinyInteger('value_rating'); // 1-5 stars
            
            // Phase 2: Optional detailed review
            $table->text('review_text')->nullable();
            $table->json('visit_context')->nullable(); // Store visit details as JSON
            
            // Calculated overall rating
            $table->decimal('overall_rating', 3, 2);
            
            // Social engagement counters
            $table->integer('likes_count')->default(0);
            $table->integer('comments_count')->default(0);
            
            $table->timestamps();
            
            // Indexes
            $table->index(['cafe_id', 'created_at']);
            $table->index(['user_id', 'created_at']);
            $table->index('overall_rating');
            $table->unique(['user_id', 'cafe_id']); // One review per user per cafe
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};