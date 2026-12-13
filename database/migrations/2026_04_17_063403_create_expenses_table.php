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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('expense_category_id');
            // $table->unsignedBigInteger('category_id');
            $table->string('title')->nullable(); // Expense Type description

            $table->decimal('amount', 12, 2);
            $table->decimal('booking_amount', 12, 2)->default(0); // Paid setting amount
            $table->date('expense_date');
            $table->text('details')->nullable(); // Note / Reference
            $table->string('payment_method')->default('Cash'); // Cash or Bank
            $table->unsignedBigInteger('bank_account_id')->nullable(); // Link to banks table
            $table->string('cheque_number')->nullable();
            $table->date('given_date')->nullable();
            $table->string('attachment')->nullable(); // Receipt image/PDF
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
