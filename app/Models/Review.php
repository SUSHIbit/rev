<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'cafe_id',
        'coffee_rating',
        'food_rating',
        'atmosphere_rating',
        'service_rating',
        'value_rating',
        'review_text',
        'visit_context',
        'overall_rating',
    ];

    protected $casts = [
        'visit_context' => 'array',
        'overall_rating' => 'decimal:2',
    ];

    /**
     * Boot the model and set up model events
     */
    protected static function boot()
    {
        parent::boot();

        // Calculate overall rating before saving
        static::saving(function ($review) {
            $review->overall_rating = (
                $review->coffee_rating + 
                $review->food_rating + 
                $review->atmosphere_rating + 
                $review->service_rating + 
                $review->value_rating
            ) / 5;
        });

        // Update cafe ratings and user stats after creating
        static::created(function ($review) {
            $review->cafe->updateAggregatedRatings();
            $review->user->increment('review_count');
            $review->user->updateTitle();
        });

        // Update cafe ratings after updating
        static::updated(function ($review) {
            $review->cafe->updateAggregatedRatings();
        });

        // Update cafe ratings and user stats after deleting
        static::deleted(function ($review) {
            $review->cafe->updateAggregatedRatings();
            $review->user->decrement('review_count');
            $review->user->updateTitle();
        });
    }

    /**
     * Get the user who wrote this review
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the cafe this review is for
     */
    public function cafe()
    {
        return $this->belongsTo(Cafe::class);
    }

    /**
     * Get all images for this review
     */
    public function images()
    {
        return $this->hasMany(ReviewImage::class)->orderBy('sort_order');
    }

    /**
     * Get all likes for this review
     */
    public function likes()
    {
        return $this->hasMany(ReviewLike::class);
    }

    /**
     * Get all comments for this review
     */
    public function comments()
    {
        return $this->hasMany(ReviewComment::class)->orderBy('created_at');
    }

    /**
     * Get users who liked this review
     */
    public function likedByUsers()
    {
        return $this->belongsToMany(User::class, 'review_likes');
    }
}