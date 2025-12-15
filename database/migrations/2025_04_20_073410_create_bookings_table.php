<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('studentID')->constrained();
            $table->foreignId('roomID')->constrained();
            $table->date('checkInDate');
            $table->date('checkOutDate');
            $table->enum('booking_status',['approve', 'reject', 'in_progress']);
            $table->enum('remarks', ['Disabilities', 'Illness', 'Injuries', 'Group Booking'])->nullable();
            $table->string('medical_img')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
