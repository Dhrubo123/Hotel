<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('used_premium_services', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('booking_id')->default(0);
            $table->unsignedBigInteger('premium_service_id')->default(0);
            $table->unsignedBigInteger('room_id')->default(0);
            $table->unsignedBigInteger('booked_room_id')->nullable();

            $table->unsignedInteger('qty')->default(0);

            $table->decimal('unit_price', 28, 8)->default(0);
            $table->decimal('total_amount', 28, 8)->default(0);

            $table->date('service_date')->nullable();

            $table->unsignedBigInteger('admin_id')->default(0);

            $table->timestamps();

            // ✅ Optional Foreign Keys (Recommended)

            $table->foreign('booking_id')
                ->references('id')->on('bookings')
                ->onDelete('cascade');

            $table->foreign('premium_service_id')
                ->references('id')->on('premium_services')
                ->onDelete('cascade');

            $table->foreign('room_id')
                ->references('id')->on('rooms') // since you use units as rooms
                ->onDelete('cascade');

            $table->foreign('booked_room_id')
                ->references('id')->on('booked_rooms')
                ->onDelete('cascade');

            $table->foreign('admin_id')
                ->references('id')->on('admins')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('used_premium_services');
    }
};
