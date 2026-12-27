<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_visits', function (Blueprint $table) {
            $table->id();
            $table->string('visitor_id', 64);
            $table->date('visited_date')->index();
            $table->timestamps();

            $table->unique(['visitor_id', 'visited_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_visits');
    }
};
