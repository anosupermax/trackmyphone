<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demo_locations', function (Blueprint $table) {
            $table->id();
            $table->string('state', 100)->index();
            $table->string('city', 100);
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->unique(['state', 'city']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demo_locations');
    }
};
