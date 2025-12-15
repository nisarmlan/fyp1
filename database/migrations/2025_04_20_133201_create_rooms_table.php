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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('roomNo');
            $table->enum('roomType', ['Superior Sharing', 'Deluxe Sharing', 'Superior Single', 'Deluxe Single', 'Premium Single']);
            $table->enum('residency', ['Amanah', 'Cendikiawan', 'Murni', 'Ilmu']);
            $table->integer('block');
            $table->decimal('price', 10, 2);
            $table->enum('room_status',['Available', 'Unavailable']);
            $table->foreignId('studentID')->nullable()->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
