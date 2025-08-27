<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Cafe extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'address',
        'city',
        'state',
        'country',
        'latitude',
        'longitude',
        'phone',
        'website',
        'hours',
        'created_by',
    ];

    protected $casts = [
        'hours' => 'array',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    /**
     * Boot the model and set up model events
     */
    protected static function boot()
    {
        parent::boot();

        // Automatically create slug when creating a cafe
        static::creating(function ($cafe) {
            $cafe->slug = Str::slug($cafe->name . '-' . $cafe->city);
        });
    }

    /**
     * Get the route key for the model
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Get the user who created this cafe
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all reviews for this cafe
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Update aggregated ratings from all reviews
     */
    public function updateAggregatedRatings()
    {
        $reviews = $this->reviews();
        
        $this->update([
            'avg_coffee_rating' => $reviews->avg('coffee_rating') ?: 0,
            'avg_food_rating' => $reviews->avg('food_rating') ?: 0,
            'avg_atmosphere_rating' => $reviews->avg('atmosphere_rating') ?: 0,
            'avg_service_rating' => $reviews->avg('service_rating') ?: 0,
            'avg_value_rating' => $reviews->avg('value_rating') ?: 0,
            'overall_rating' => $reviews->avg('overall_rating') ?: 0,
            'total_reviews' => $reviews->count(),
        ]);
    }

    /**
     * Get the full address as a single string
     */
    public function getFullAddressAttribute()
    {
        return $this->address . ', ' . $this->city . 
               ($this->state ? ', ' . $this->state : '') . 
               ', ' . $this->country;
    }
}