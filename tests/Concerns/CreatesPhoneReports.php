<?php

namespace Tests\Concerns;

use App\Models\PhoneReport;
use App\Models\User;
use App\Services\DemoTrackingService;
use Illuminate\Support\Str;

trait CreatesPhoneReports
{
    protected function makeReport(?User $user, array $overrides = [], string $status = PhoneReport::STATUS_ACTIVE): PhoneReport
    {
        $attributes = array_merge([
            'customer_email' => 'buyer@example.com',
            'phone_number' => '08031234567',
            'phone_brand' => 'Samsung',
            'phone_model' => 'Galaxy S24 Ultra',
            'state' => 'Lagos',
            'city' => 'Ikeja',
            'stolen_at' => now()->subDay()->toDateString(),
            'simulation_status' => PhoneReport::STATUS_ACTIVE,
            'paid_at' => now(),
            'tracking_id' => 'TMP-'.strtoupper(Str::random(10)),
        ], $overrides);

        $report = $user !== null
            ? $user->phoneReports()->create($attributes)
            : PhoneReport::create($attributes);

        app(DemoTrackingService::class)->start($report, now()->subHour());

        if ($status === PhoneReport::STATUS_PAUSED) {
            $report->forceFill([
                'simulation_status' => PhoneReport::STATUS_PAUSED,
                'next_update_at' => null,
            ])->save();
        }

        if ($status === PhoneReport::STATUS_COMPLETED) {
            $report->forceFill([
                'simulation_status' => PhoneReport::STATUS_COMPLETED,
                'next_update_at' => null,
                'completed_at' => now(),
            ])->save();
        }

        return $report->refresh();
    }
}
