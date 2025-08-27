<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReviewLike extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'review_id',
    ];

    /**
     * Boot the model and set up model events
     */
    protected static function boot()
    {
        parent::boot();

        // Update like count when like is created
        static::created(function ($like) {
            $like->review->increment('likes_count');
        });

        // Update like count when like is deleted
        static::deleted(function ($like) {
            $like->review->decrement('likes_count');
        });
    }

    /**
     * Get the user who liked the review
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the review that was liked
     */
    public function review()
    {
        return $this->belongsTo(Review::class);
    }
}