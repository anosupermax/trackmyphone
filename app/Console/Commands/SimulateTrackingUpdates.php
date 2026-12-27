<?php

namespace App\Console\Commands;

use App\Services\DemoTrackingService;
use Illuminate\Console\Command;

class SimulateTrackingUpdates extends Command
{
    protected $signature = 'tracking:simulate';

    protected $description = 'Advance all due demo tracking simulations to a new predefined location';

    public function handle(DemoTrackingService $tracking): int
    {
        $processed = $tracking->processDue();

        $this->info("Processed {$processed} due demo tracking update(s).");

        return self::SUCCESS;
    }
}
