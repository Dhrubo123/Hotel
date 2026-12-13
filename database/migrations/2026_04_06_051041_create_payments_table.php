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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->foreignId('room_id')->nullable();
            $table->foreignId('owner_id')->nullable();
            // From your Users/Tenants table
            $table->date('received_date');
            $table->string('month');
            $table->year('year');
            $table->string('payment_type'); // Cash, Bank, Online
            $table->string('receipt_account')->nullable(); // Cash in Hand, Bank Account
            $table->string('cheque_number')->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('voucher_no')->unique();
            $table->tinyInteger('status')->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
