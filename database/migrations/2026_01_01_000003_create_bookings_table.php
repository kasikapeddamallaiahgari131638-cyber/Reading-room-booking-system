<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // restrictOnDelete: MySQL refuses to delete a user/seat that still has bookings.
            // The controllers show a friendly message instead of crashing.
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('seat_id')->constrained()->restrictOnDelete();

            $table->date('booking_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('status', 20)->default('pending'); // pending | confirmed | cancelled | completed
            $table->string('purpose')->nullable();
            $table->timestamps();

            // Speeds up the overlap check and the filters.
            $table->index(['seat_id', 'booking_date']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
