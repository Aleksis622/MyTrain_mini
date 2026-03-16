<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trains', function (Blueprint $table) {
            $table->id();

            $table->string('train_number')->nullable();
            $table->string('route');
            $table->string('departure_station');
            $table->string('arrival_station');

            $table->date('travel_date');
            $table->time('departure_time');
            $table->time('arrival_time');

            $table->string('carrier')->default('Vivi');
            $table->string('platform')->nullable();

            $table->enum('status', ['scheduled', 'delayed', 'cancelled'])->default('scheduled');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trains');
    }
};
