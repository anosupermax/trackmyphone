<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('phone_reports', function (Blueprint $table) {
            $table->string('tracking_method', 20)->default('phone_number')->after('user_id');
        });

        Schema::table('phone_reports', function (Blueprint $table) {
            $table->string('phone_number', 30)->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('phone_reports')->whereNull('phone_number')->update(['phone_number' => '']);

        Schema::table('phone_reports', function (Blueprint $table) {
            $table->string('phone_number', 30)->nullable(false)->change();
            $table->dropColumn('tracking_method');
        });
    }
};
