<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LocationHistory extends Model
{
    protected $table = 'location_history';

    protected $fillable = [
        'phone_report_id',
        'demo_location_id',
        'state',
        'city',
        'latitude',
        'longitude',
        'update_number',
        'is_initial',
        'is_simulated',
        'simulated_at',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'update_number' => 'integer',
            'is_initial' => 'boolean',
            'is_simulated' => 'boolean',
            'simulated_at' => 'datetime',
        ];
    }

    public function phoneReport(): BelongsTo
    {
        return $this->belongsTo(PhoneReport::class);
    }

    public function demoLocation(): BelongsTo
    {
        return $this->belongsTo(DemoLocation::class);
    }
}
