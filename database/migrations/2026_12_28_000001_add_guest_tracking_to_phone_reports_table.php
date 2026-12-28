<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('phone_reports', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
            $table->string('access_token', 64)->nullable()->unique()->after('user_id');
            $table->string('tracking_id', 32)->nullable()->unique()->after('access_token');
        });

        DB::table('phone_reports')
            ->whereNotNull('paid_at')
            ->whereNull('tracking_id')
            ->orderBy('id')
            ->each(function ($report) {
                do {
                    $trackingId = 'TMP-'.strtoupper(Str::random(10));
                } while (DB::table('phone_reports')->where('tracking_id', $trackingId)->exists());

                DB::table('phone_reports')->where('id', $report->id)->update(['tracking_id' => $trackingId]);
            });
    }

    public function down(): void
    {
        Schema::table('phone_reports', function (Blueprint $table) {
            $table->dropUnique(['access_token']);
            $table->dropUnique(['tracking_id']);
            $table->dropColumn(['access_token', 'tracking_id']);
        });
    }
};
