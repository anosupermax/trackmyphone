<?php

namespace Database\Seeders;

use App\Models\DemoLocation;
use Illuminate\Database\Seeder;

class DemoLocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = config('nigeria.demo_locations', []);

        foreach ($locations as $location) {
            DemoLocation::query()->updateOrCreate(
                [
                    'state' => $location['state'],
                    'city' => $location['city'],
                ],
                [
                    'latitude' => $location['lat'],
                    'longitude' => $location['lng'],
                    'is_active' => true,
                ]
            );
        }

        $this->command?->info(count($locations).' demo locations are ready across '.count(config('nigeria.states')).' states and the FCT.');
    }
}
