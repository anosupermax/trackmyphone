<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('phone_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('phone_number', 30);
            $table->string('phone_brand', 50);
            $table->string('phone_model', 120);
            $table->string('imei', 20)->nullable();
            $table->string('demo_reference', 100)->nullable();
            $table->string('state', 100)->index();
            $table->string('city', 100);
            $table->date('stolen_at');
            $table->text('description')->nullable();
            $table->string('simulation_status', 20)->default('active');
            $table->foreignId('current_demo_location_id')->nullable()->constrained('demo_locations')->nullOnDelete();
            $table->string('current_city', 100)->nullable();
            $table->decimal('current_latitude', 10, 7)->nullable();
            $table->decimal('current_longitude', 10, 7)->nullable();
            $table->timestamp('last_simulated_at')->nullable();
            $table->timestamp('next_update_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['simulation_status', 'next_update_at']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('phone_reports');
    }
};
