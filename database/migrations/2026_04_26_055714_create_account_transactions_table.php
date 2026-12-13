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
        Schema::create('account_transactions', function (Blueprint $table) {
            $table->id();

            // Payment type: cheque / transfer / cash
            $table->string('payment_method')->nullable();

            // Bank / account reference
            $table->unsignedBigInteger('expense_id')->nullable();
            $table->unsignedBigInteger('account_id')->nullable();
            $table->unsignedBigInteger('room_id')->nullable();
            // Relations
            $table->unsignedBigInteger('agent_id')->nullable();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('investment_id')->nullable();
            $table->unsignedBigInteger('landlord_id')->nullable();
            $table->unsignedBigInteger('room_cost_id')->nullable();

            // Audit
            $table->unsignedBigInteger('created_by')->nullable();

            // Transaction reference
            $table->string('trxn_id')->nullable();

            // Cheque specific
            $table->string('cheque_number')->nullable();
            $table->date('given_date')->nullable();
            $table->date('clearing_date')->nullable();
            $table->date('transaction_date')->nullable();


            $table->decimal('debit', 18, 2)->default(0);
            $table->decimal('credit', 18, 2)->default(0);
            $table->enum('head_type', ['I', 'E', 'A'])->nullable();
            $table->string('note')->nullable();
            $table->integer('month');
            $table->integer('year');
            $table->tinyInteger('status')->default(0);
            $table->timestamps();

            // Optional indexes (recommended)
            $table->index(['booking_id']);
            $table->index(['tenant_id']);
            $table->index(['landlord_id']);
            $table->index(['account_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_transactions');
    }
};
