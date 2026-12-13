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
        Schema::create('expense_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('expense_id');
            $table->date('payment_date');
            $table->string('month');
            $table->year('year');

            $table->string('payment_type');    // Cash, Online Transfer, Cheque
            $table->string('payment_account')->nullable(); // Petty Cash, Bank Account
            $table->decimal('amount', 12, 2);
            $table->string('voucher_no')->unique();
            $table->text('note')->nullable();
            $table->tinyInteger('status')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expense_payments');
    }
};
