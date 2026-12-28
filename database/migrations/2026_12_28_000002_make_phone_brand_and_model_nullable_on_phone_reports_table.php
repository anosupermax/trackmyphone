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
            $table->string('phone_brand', 50)->nullable()->change();
            $table->string('phone_model', 120)->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('phone_reports')->whereNull('phone_brand')->update(['phone_brand' => '']);
        DB::table('phone_reports')->whereNull('phone_model')->update(['phone_model' => '']);

        Schema::table('phone_reports', function (Blueprint $table) {
            $table->string('phone_brand', 50)->nullable(false)->change();
            $table->string('phone_model', 120)->nullable(false)->change();
        });
    }
};
