<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'location', 'price', 'bedrooms', 'bathrooms',
        'area_sqm', 'excerpt', 'cover_image', 'description', 'status', 'is_featured',
    ];

    protected $casts = [
        'price' => 'integer',
        'bedrooms' => 'integer',
        'bathrooms' => 'integer',
        'area_sqm' => 'integer',
        'is_featured' => 'boolean',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function viewingRequests(): HasMany
    {
        return $this->hasMany(ViewingRequest::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getCoverImageUrlAttribute(): string
    {
        $cover = $this->cover_image ?: 'city-view-residence.jpg';

        return str_starts_with($cover, 'properties/')
            ? asset('storage/' . $cover)
            : asset('images/' . $cover);
    }
}