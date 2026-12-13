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
        Schema::create('employee_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->date('date')->nullable();
            $table->integer('month')->nullable();
            $table->integer('year')->nullable();
            $table->decimal('amount', 18, 2)->default(0);
            $table->decimal('extra_pay', 18, 2)->default(0);
            $table->decimal('cut', 18, 2)->default(0);
            $table->string('payment_type');    // Cash, Online Transfer, Cheque
            $table->string('payment_account')->nullable(); // Petty Cash, Bank Account
            $table->decimal('paid_amount', 18, 2)->default(0);
            $table->string('note')->nullable();
            // Optional indexes (recommended)
            $table->index(['employee_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_payments');
    }
};
