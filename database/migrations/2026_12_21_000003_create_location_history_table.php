<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('location_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('phone_report_id')->constrained('phone_reports')->cascadeOnDelete();
            $table->foreignId('demo_location_id')->nullable()->constrained('demo_locations')->nullOnDelete();
            $table->string('state', 100);
            $table->string('city', 100);
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->unsignedInteger('update_number');
            $table->boolean('is_initial')->default(false);
            $table->boolean('is_simulated')->default(true);
            $table->timestamp('simulated_at');
            $table->timestamps();

            $table->unique(['phone_report_id', 'update_number']);
            $table->index(['state', 'simulated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('location_history');
    }
};
