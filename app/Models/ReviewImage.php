<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReviewImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'review_id',
        'image_path',
        'description',
        'sort_order',
    ];

    /**
     * Get the review this image belongs to
     */
    public function review()
    {
        return $this->belongsTo(Review::class);
    }
}