<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class PhoneReport extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_PAUSED = 'paused';

    public const STATUS_COMPLETED = 'completed';

    public const TRACKING_FEE = 5000;

    public const METHOD_PHONE_NUMBER = 'phone_number';

    public const METHOD_IMEI = 'imei';

    protected $fillable = [
        'user_id',
        'access_token',
        'tracking_id',
        'customer_email',
        'tracking_method',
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

    protected static function booted(): void
    {
        static::creating(function (self $report) {
            if (blank($report->access_token)) {
                $report->access_token = Str::random(48);
            }
        });
    }

    public static function generateTrackingId(): string
    {
        do {
            $trackingId = 'TMP-'.strtoupper(Str::random(10));
        } while (self::query()->where('tracking_id', $trackingId)->exists());

        return $trackingId;
    }

    public function notificationEmail(): ?string
    {
        $email = $this->attributes['customer_email'] ?? null;

        if (is_string($email) && $email !== '') {
            return $email;
        }

        return $this->user?->email;
    }

    public function getCustomerEmailAttribute(): string
    {
        return $this->notificationEmail() ?? 'guest-'.$this->id.'@trackmyphone.ng';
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
        return $this->maskIdentifier((string) $this->phone_number);
    }

    public function getMaskedImeiAttribute(): string
    {
        return $this->maskIdentifier((string) $this->imei);
    }

    public function getMaskedIdentifierAttribute(): string
    {
        return $this->tracksByImei() ? $this->masked_imei : $this->masked_phone;
    }

    public function tracksByImei(): bool
    {
        return $this->tracking_method === self::METHOD_IMEI;
    }

    public function getTrackingMethodLabelAttribute(): string
    {
        return $this->tracksByImei() ? 'IMEI' : 'Phone number';
    }

    public function getDeviceSummaryAttribute(): string
    {
        $summary = trim(($this->phone_brand ?? '').' '.($this->phone_model ?? ''));

        return $summary !== '' ? $summary : $this->tracking_method_label;
    }

    private function maskIdentifier(string $value): string
    {
        $value = preg_replace('/\s+/', '', $value) ?? '';
        $length = strlen($value);

        if ($length <= 4) {
            return str_repeat('*', $length);
        }

        $start = $length > 7 ? 4 : 2;
        $end = $length > 7 ? 2 : 1;
        $hidden = max(3, $length - $start - $end);

        return substr($value, 0, $start).str_repeat('*', $hidden).substr($value, -$end);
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
