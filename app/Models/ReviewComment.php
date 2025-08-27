<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReviewComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'review_id',
        'comment',
    ];

    /**
     * Boot the model and set up model events
     */
    protected static function boot()
    {
        parent::boot();

        // Update comment count when comment is created
        static::created(function ($comment) {
            $comment->review->increment('comments_count');
        });

        // Update comment count when comment is deleted
        static::deleted(function ($comment) {
            $comment->review->decrement('comments_count');
        });
    }

    /**
     * Get the user who made the comment
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the review this comment is on
     */
    public function review()
    {
        return $this->belongsTo(Review::class);
    }
}