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
        Schema::create('booked_rooms', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('booking_id')->default(0);
            $table->unsignedBigInteger('room_id')->default(0);
            $table->unsignedBigInteger('partition_id')->default(0);


            $table->date('booked_for')->nullable();

            $table->decimal('fare', 28, 2)->nullable();
            $table->decimal('tax_charge', 28, 2)->default(0);
            $table->decimal('cancellation_fee', 28, 2)->default(0);

            $table->unsignedTinyInteger('status')
                ->default(0)
                ->comment('1= success/active; 3 = cancelled; 9 = checked Out');

            $table->timestamps();
        });
    }

    /*2
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booked_rooms');
    }
};
