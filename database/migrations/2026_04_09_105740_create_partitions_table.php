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
        Schema::create('partitions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('room_id'); // Foreign key to rooms table
            $table->string('partition_name');      // e.g., "Room 1", "Bed A"
            $table->decimal('total_area', 10, 2);
            $table->decimal('rent_rate', 10, 2);
            $table->decimal('service_rate', 10, 2)->default(0);
            $table->tinyInteger('status')->default(1); // 1: Available, 0: Maintenance
            $table->timestamps();

            $table->foreign('room_id')->references('id')->on('rooms')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partitions');
    }
};
