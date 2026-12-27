<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PhoneReport extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_PAUSED = 'paused';

    public const STATUS_COMPLETED = 'completed';

    public const TRACKING_FEE = 25000;

    protected $fillable = [
        'user_id',
        'phone_number',
        'phone_brand',
        'phone_model',
        'imei',
        'demo_reference',
        'state',
        'city',
        'stolen_at',
        'description',
        'simulation_status',
        'current_demo_location_id',
        'current_city',
        'current_latitude',
        'current_longitude',
        'last_simulated_at',
        'next_update_at',
        'completed_at',
        'paid_at',
        'payment_reference',
    ];

    protected function casts(): array
    {
        return [
            'stolen_at' => 'date',
            'current_latitude' => 'float',
            'current_longitude' => 'float',
            'last_simulated_at' => 'datetime',
            'next_update_at' => 'datetime',
            'completed_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function currentDemoLocation(): BelongsTo
    {
        return $this->belongsTo(DemoLocation::class, 'current_demo_location_id');
    }

    public function locationHistory(): HasMany
    {
        return $this->hasMany(LocationHistory::class)->orderBy('update_number');
    }

    public function getReportCodeAttribute(): string
    {
        return 'TMP-'.str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }

    public function getMaskedPhoneAttribute(): string
    {
        $phone = preg_replace('/\s+/', '', (string) $this->phone_number) ?? '';
        $length = strlen($phone);

        if ($length <= 4) {
            return str_repeat('*', $length);
        }

        $start = $length > 7 ? 4 : 2;
        $end = $length > 7 ? 2 : 1;
        $hidden = max(3, $length - $start - $end);

        return substr($phone, 0, $start).str_repeat('*', $hidden).substr($phone, -$end);
    }

    public function getSimulationStatusLabelAttribute(): string
    {
        return match ($this->simulation_status) {
            self::STATUS_ACTIVE => 'Active tracking',
            self::STATUS_PAUSED => 'Tracking paused',
            self::STATUS_COMPLETED => 'Recovery completed',
            default => 'Unknown',
        };
    }

    public function isTrackingActive(): bool
    {
        return $this->simulation_status === self::STATUS_ACTIVE;
    }

    public function isPaid(): bool
    {
        return $this->paid_at !== null;
    }
}
