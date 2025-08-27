<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'bio',
        'is_profile_public',
        'title',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_profile_public' => 'boolean',
    ];

    /**
     * Get all reviews written by this user
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get all cafes created by this user
     */
    public function cafes()
    {
        return $this->hasMany(Cafe::class, 'created_by');
    }

    /**
     * Get all users this user is following
     */
    public function following()
    {
        return $this->belongsToMany(User::class, 'user_follows', 'follower_id', 'following_id')
            ->withTimestamps();
    }

    /**
     * Get all users following this user
     */
    public function followers()
    {
        return $this->belongsToMany(User::class, 'user_follows', 'following_id', 'follower_id')
            ->withTimestamps();
    }

    /**
     * Get all reviews liked by this user
     */
    public function likedReviews()
    {
        return $this->belongsToMany(Review::class, 'review_likes');
    }

    /**
     * Get all comments made by this user
     */
    public function comments()
    {
        return $this->hasMany(ReviewComment::class);
    }

    /**
     * Update the user's title based on review count
     */
    public function updateTitle()
    {
        $reviewCount = $this->review_count;
        
        $title = match (true) {
            $reviewCount >= 100 => 'Legend',
            $reviewCount >= 50 => 'Master Reviewer',
            $reviewCount >= 30 => 'Expert Critic',
            $reviewCount >= 15 => 'Senior Reviewer',
            $reviewCount >= 5 => 'Junior Reviewer',
            default => 'Intern'
        };

        $this->update(['title' => $title]);
    }

    /**
     * Check if this user is following another user
     */
    public function isFollowing(User $user)
    {
        return $this->following()->where('following_id', $user->id)->exists();
    }

    /**
     * Check if this user has liked a review
     */
    public function hasLikedReview(Review $review)
    {
        return $this->likedReviews()->where('review_id', $review->id)->exists();
    }
}