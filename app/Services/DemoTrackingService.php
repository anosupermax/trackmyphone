<?php

namespace App\Services;

use App\Models\DemoLocation;
use App\Models\LocationHistory;
use App\Models\PhoneReport;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class DemoTrackingService
{
    public function start(PhoneReport $report, ?CarbonInterface $at = null): LocationHistory
    {
        $moment = $at ? Carbon::instance($at) : now();

        return DB::transaction(function () use ($report, $moment) {
            $location = $this->pickLocation($report->state);
            $history = $this->recordHistory($report, $location, 1, $moment, true);

            $report->forceFill([
                'current_demo_location_id' => $location->id,
                'current_city' => $location->city,
                'current_latitude' => $location->latitude,
                'current_longitude' => $location->longitude,
                'last_simulated_at' => $moment,
                'next_update_at' => $moment->copy()->addMinutes($this->intervalMinutes()),
            ])->save();

            return $history;
        });
    }

    public function advance(PhoneReport $report, ?CarbonInterface $at = null, bool $force = false): ?LocationHistory
    {
        $moment = $at ? Carbon::instance($at) : now();

        return DB::transaction(function () use ($report, $moment, $force) {
            $fresh = PhoneReport::query()->lockForUpdate()->find($report->getKey());

            if (! $fresh || $fresh->simulation_status !== PhoneReport::STATUS_ACTIVE) {
                return null;
            }

            if (! $force && $fresh->next_update_at !== null && $fresh->next_update_at->isFuture()) {
                return null;
            }

            $location = $this->pickLocation($fresh->state, $fresh->current_demo_location_id);
            $nextNumber = ((int) $fresh->locationHistory()->max('update_number')) + 1;

            $history = $this->recordHistory($fresh, $location, $nextNumber, $moment, false);

            $fresh->forceFill([
                'current_demo_location_id' => $location->id,
                'current_city' => $location->city,
                'current_latitude' => $location->latitude,
                'current_longitude' => $location->longitude,
                'last_simulated_at' => $moment,
                'next_update_at' => $moment->copy()->addMinutes($this->intervalMinutes()),
            ])->save();

            $report->refresh();

            return $history;
        });
    }

    public function processDue(): int
    {
        $processed = 0;

        $reportIds = PhoneReport::query()
            ->where('simulation_status', PhoneReport::STATUS_ACTIVE)
            ->where(function ($query) {
                $query->whereNull('next_update_at')
                    ->orWhere('next_update_at', '<=', now());
            })
            ->orderBy('next_update_at')
            ->pluck('id');

        foreach ($reportIds as $reportId) {
            $report = PhoneReport::find($reportId);

            if (! $report) {
                continue;
            }

            try {
                if ($this->advance($report) !== null) {
                    $processed++;
                }
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return $processed;
    }

    public function pickLocation(string $state, ?int $excludeId = null): DemoLocation
    {
        $baseQuery = DemoLocation::query()
            ->active()
            ->where('state', $state);

        if ($excludeId !== null) {
            $alternative = (clone $baseQuery)
                ->where('id', '!=', $excludeId)
                ->inRandomOrder()
                ->first();

            if ($alternative) {
                return $alternative;
            }
        }

        $location = (clone $baseQuery)->inRandomOrder()->first();

        if (! $location) {
            throw new RuntimeException("No active demo locations are configured for {$state}.");
        }

        return $location;
    }

    public function intervalMinutes(): int
    {
        return (int) config('tracking.update_interval_minutes', 30);
    }

    private function recordHistory(
        PhoneReport $report,
        DemoLocation $location,
        int $updateNumber,
        Carbon $moment,
        bool $isInitial
    ): LocationHistory {
        return LocationHistory::create([
            'phone_report_id' => $report->id,
            'demo_location_id' => $location->id,
            'state' => $location->state,
            'city' => $location->city,
            'latitude' => $location->latitude,
            'longitude' => $location->longitude,
            'update_number' => $updateNumber,
            'is_initial' => $isInitial,
            'is_simulated' => true,
            'simulated_at' => $moment,
        ]);
    }
}
