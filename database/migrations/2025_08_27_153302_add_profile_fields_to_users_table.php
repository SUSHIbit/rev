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
        Schema::table('users', function (Blueprint $table) {
            $table->text('bio')->nullable()->after('email');
            $table->boolean('is_profile_public')->default(true)->after('bio');
            $table->string('title')->default('Intern')->after('is_profile_public');
            $table->integer('review_count')->default(0)->after('title');
            $table->integer('follower_count')->default(0)->after('review_count');
            $table->integer('following_count')->default(0)->after('follower_count');
            $table->string('avatar')->nullable()->after('following_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'bio',
                'is_profile_public', 
                'title',
                'review_count',
                'follower_count',
                'following_count',
                'avatar'
            ]);
        });
    }
};