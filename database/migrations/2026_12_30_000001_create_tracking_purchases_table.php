<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracking_purchases', function (Blueprint $table) {
            $table->id();
            $table->string('email', 255)->index();
            $table->string('access_token', 64)->nullable()->unique();
            $table->string('tracking_id', 32)->nullable()->unique();
            $table->string('payment_reference', 100)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('used_at')->nullable();
            $table->foreignId('phone_report_id')->nullable()->constrained('phone_reports')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracking_purchases');
    }
};
