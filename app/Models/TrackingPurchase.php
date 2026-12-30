<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class TrackingPurchase extends Model
{
    protected $fillable = [
        'email',
        'access_token',
        'tracking_id',
        'payment_reference',
        'paid_at',
        'used_at',
        'phone_report_id',
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
            'used_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $purchase) {
            if (blank($purchase->access_token)) {
                $purchase->access_token = Str::random(48);
            }
        });
    }

    public static function generateTrackingId(): string
    {
        do {
            $trackingId = 'TMP-'.strtoupper(Str::random(10));
        } while (
            self::query()->where('tracking_id', $trackingId)->exists()
            || PhoneReport::query()->where('tracking_id', $trackingId)->exists()
        );

        return $trackingId;
    }

    public function isPaid(): bool
    {
        return $this->paid_at !== null;
    }

    public function isUsed(): bool
    {
        return $this->used_at !== null || $this->phone_report_id !== null;
    }

    public function isAvailable(): bool
    {
        return $this->isPaid() && ! $this->isUsed();
    }

    public function phoneReport(): BelongsTo
    {
        return $this->belongsTo(PhoneReport::class);
    }
}
