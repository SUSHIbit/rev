<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserFollow extends Model
{
    use HasFactory;

    protected $fillable = [
        'follower_id',
        'following_id',
    ];

    /**
     * Boot the model and set up model events
     */
    protected static function boot()
    {
        parent::boot();

        // Update follow counts when follow relationship is created
        static::created(function ($follow) {
            User::find($follow->follower_id)->increment('following_count');
            User::find($follow->following_id)->increment('follower_count');
        });

        // Update follow counts when follow relationship is deleted
        static::deleted(function ($follow) {
            User::find($follow->follower_id)->decrement('following_count');
            User::find($follow->following_id)->decrement('follower_count');
        });
    }

    /**
     * Get the user who is following
     */
    public function follower()
    {
        return $this->belongsTo(User::class, 'follower_id');
    }

    /**
     * Get the user being followed
     */
    public function following()
    {
        return $this->belongsTo(User::class, 'following_id');
    }
}