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
        Schema::create('unit_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('building_id')->nullable();
            $table->foreignId('owner_id')->constrained()->cascadeOnDelete();
            $table->decimal('total_amount', 12, 2); // The purchase/contract price
            $table->decimal('paid_amount', 28, 2)->default(0);
            $table->decimal('due_amount', 28, 2)->default(0);
            $table->date('booking_date'); // Agreement Start
            $table->date('end_date');     // Agreement End
            $table->string('contract_number')->unique();
            $table->enum('payment_status', ['paid', 'unpaid'])->default('unpaid');
            $table->tinyInteger('status')->default(1); // 1: Active, 0: Cancelled
            $table->unsignedInteger('created_by')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unit_bookings');
    }
};
