<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Country extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'flag_emoji',
        'visa_required',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'visa_required' => 'boolean',
        ];
    }

    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }

    public function tours(): HasMany
    {
        return $this->hasMany(Tour::class);
    }

    public function hotels(): HasManyThrough
    {
        return $this->hasManyThrough(Hotel::class, City::class);
    }

    public function visaRequests(): HasMany
    {
        return $this->hasMany(VisaRequest::class);
    }
}
