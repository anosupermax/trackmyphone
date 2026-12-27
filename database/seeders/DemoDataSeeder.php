<?php

namespace Database\Seeders;

use App\Models\DemoLocation;
use App\Models\PhoneReport;
use App\Models\User;
use App\Services\DemoTrackingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(DemoTrackingService $tracking): void
    {
        if (! config('tracking.demo.enabled')) {
            return;
        }

        if (DemoLocation::query()->active()->count() === 0) {
            $this->call(DemoLocationSeeder::class);
        }

        $email = strtolower((string) config('tracking.demo.user_email', 'sample@trackmyphone.ng'));
        $password = config('tracking.demo.user_password');
        $generated = false;

        if (! is_string($password) || strlen($password) < 8) {
            $password = Str::password(16, true, true, true, false);
            $generated = true;
        }

        $user = User::query()->firstOrCreate(
            ['email' => $email],
            [
                'full_name' => (string) config('tracking.demo.user_name', 'Sample Reporter'),
                'phone' => (string) config('tracking.demo.user_phone', '08030000000'),
                'password' => $password,
                'is_active' => true,
            ]
        );

        $this->command?->info("Demo user ready: {$email}");

        if ($generated) {
            $this->command?->warn("Demo user password: {$password}");
        }

        if ($user->phoneReports()->exists()) {
            return;
        }

        $samples = [
            [
                'state' => 'Lagos',
                'city' => 'Ikeja',
                'phone_number' => '08031234567',
                'phone_brand' => 'Samsung',
                'phone_model' => 'Galaxy S24 Ultra',
                'imei' => '356789012345678',
                'demo_reference' => 'LAG/CR/2026/001',
                'stolen_at' => now()->subDays(3)->toDateString(),
                'description' => 'Sample report used to illustrate the tracking dashboard. This is not a real theft report.',
                'status' => PhoneReport::STATUS_ACTIVE,
                'steps' => [45, 15],
            ],
            [
                'state' => 'Federal Capital Territory',
                'city' => 'Wuse',
                'phone_number' => '08123456789',
                'phone_brand' => 'iPhone',
                'phone_model' => 'iPhone 15 Pro',
                'imei' => '353456789012345',
                'demo_reference' => 'FCT/CR/2026/002',
                'stolen_at' => now()->subDays(2)->toDateString(),
                'description' => 'Sample report in the Federal Capital Territory for the location engine.',
                'status' => PhoneReport::STATUS_ACTIVE,
                'steps' => [120, 75, 10],
            ],
            [
                'state' => 'Rivers',
                'city' => 'Port Harcourt',
                'phone_number' => '07098765432',
                'phone_brand' => 'Tecno',
                'phone_model' => 'Camon 30 Pro',
                'imei' => null,
                'demo_reference' => 'RIV/CR/2026/003',
                'stolen_at' => now()->subDays(5)->toDateString(),
                'description' => 'Sample paused tracking session. An administrator can reactivate it from the admin console.',
                'status' => PhoneReport::STATUS_PAUSED,
                'steps' => [300, 240],
            ],
            [
                'state' => 'Kano',
                'city' => 'Kano',
                'phone_number' => '09012345678',
                'phone_brand' => 'Infinix',
                'phone_model' => 'Note 40 Pro',
                'imei' => '351234567890123',
                'demo_reference' => 'KAN/CR/2026/004',
                'stolen_at' => now()->subDays(9)->toDateString(),
                'description' => 'Sample completed recovery used to illustrate completed reports on the dashboard.',
                'status' => PhoneReport::STATUS_COMPLETED,
                'steps' => [480, 390],
            ],
        ];

        foreach ($samples as $sample) {
            DB::transaction(function () use ($user, $sample, $tracking) {
                $report = $user->phoneReports()->create([
                    'phone_number' => $sample['phone_number'],
                    'phone_brand' => $sample['phone_brand'],
                    'phone_model' => $sample['phone_model'],
                    'imei' => $sample['imei'],
                    'demo_reference' => $sample['demo_reference'],
                    'state' => $sample['state'],
                    'city' => $sample['city'],
                    'stolen_at' => $sample['stolen_at'],
                    'description' => $sample['description'],
                    'simulation_status' => PhoneReport::STATUS_ACTIVE,
                    'paid_at' => now(),
                ]);

                $stepCount = count($sample['steps']);

                foreach ($sample['steps'] as $index => $minutesAgo) {
                    $moment = now()->subMinutes($minutesAgo);

                    if ($index === 0) {
                        $tracking->start($report, $moment);
                    } else {
                        $tracking->advance($report, $moment, true);
                    }
                }

                if ($sample['status'] === PhoneReport::STATUS_PAUSED) {
                    $report->forceFill([
                        'simulation_status' => PhoneReport::STATUS_PAUSED,
                        'next_update_at' => null,
                    ])->save();
                }

                if ($sample['status'] === PhoneReport::STATUS_COMPLETED) {
                    $report->forceFill([
                        'simulation_status' => PhoneReport::STATUS_COMPLETED,
                        'next_update_at' => null,
                        'completed_at' => now()->subMinutes(300),
                    ])->save();
                }
            });
        }

        $this->command?->info('Sample demo reports were created for the demo user.');
    }
}
