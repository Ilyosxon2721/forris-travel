<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourDate extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_id',
        'departure_date',
        'return_date',
        'departure_airport',
        'seats_total',
        'seats_available',
        'price',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'departure_date' => 'date',
            'return_date' => 'date',
            'seats_total' => 'integer',
            'seats_available' => 'integer',
            'price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where('seats_available', '>', 0);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('departure_date', '>=', now()->toDateString());
    }
}
