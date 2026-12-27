<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DemoLocation extends Model
{
    protected $fillable = [
        'state',
        'city',
        'latitude',
        'longitude',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function locationHistory(): HasMany
    {
        return $this->hasMany(LocationHistory::class);
    }

    public function currentReports(): HasMany
    {
        return $this->hasMany(PhoneReport::class, 'current_demo_location_id');
    }
}
