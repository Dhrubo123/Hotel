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
        Schema::create('expense_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('building_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('vendor_id'); // supplier_id

            $table->date('bill_date');
            $table->string('bill_month');
            $table->year('bill_year');

            $table->string('expense_type'); // Maintenance, Utility, Salary, etc.
            $table->decimal('amount', 12, 2);
            $table->text('note')->nullable();
            $table->tinyInteger('status')->default(0); // 0: Unpaid, 1: Paid

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expense_bills');
    }
};
