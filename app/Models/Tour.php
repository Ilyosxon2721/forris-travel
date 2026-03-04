<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tour extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'slug',
        'country_id',
        'city_id',
        'price_from',
        'price_to',
        'duration_nights',
        'tour_type',
        'meal_type',
        'stars',
        'is_hot',
        'is_featured',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price_from' => 'decimal:2',
            'price_to' => 'decimal:2',
            'duration_nights' => 'integer',
            'stars' => 'integer',
            'is_hot' => 'boolean',
            'is_featured' => 'boolean',
            'views' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    // Relations

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(TourTranslation::class);
    }

    public function dates(): HasMany
    {
        return $this->hasMany(TourDate::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(TourImage::class);
    }

    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function bookings(): MorphMany
    {
        return $this->morphMany(Booking::class, 'reference');
    }

    // Scopes

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeHot(Builder $query): Builder
    {
        return $query->where('is_hot', true);
    }

    // Accessors

    public function getMainImageAttribute(): ?TourImage
    {
        return $this->images->firstWhere('is_main', true)
            ?? $this->images->first();
    }

    public function getTranslationAttribute(): ?TourTranslation
    {
        $locale = app()->getLocale();

        return $this->translations->firstWhere('locale', $locale)
            ?? $this->translations->firstWhere('locale', 'ru');
    }
}
