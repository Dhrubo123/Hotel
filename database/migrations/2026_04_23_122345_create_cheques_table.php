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
        Schema::create('cheques', function (Blueprint $table) {
            $table->id();
            $table->string('booking_id')->nullable();
            $table->string('expense_id')->nullable();
            $table->enum('transaction_type', ['cheque', 'transfer'])
                ->default('cheque');
            $table->string('cheque_number')->nullable();
            $table->string('reference_number')->nullable();
            $table->string('trxn_id')->nullable();
            $table->string('bank_id')->nullable();
            $table->string('image')->nullable();

            $table->decimal('amount', 28, 2);

            $table->date('given_date');   // issued date
            $table->date('date')->nullable();    // clearance / deposit date

            $table->enum('status', ['pending', 'cleared', 'bounced', 'cancelled'])
                ->default('pending');

            $table->enum('type', ['tenant', 'landlord']);
            $table->unsignedInteger('tenant_id')->nullable();
            $table->unsignedInteger('landlord_id')->nullable();

            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cheques');
    }
};
