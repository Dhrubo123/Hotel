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
        Schema::create('agent_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('agent_id');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->date('date')->nullable();
            $table->decimal('amount', 18, 2)->default(0);
            $table->string('payment_type'); // Cash, Bank, Cheque
            $table->string('transaction_id')->nullable();
            $table->string('note')->nullable();
            $table->tinyInteger('status')->default(1)->comment('1=Success');
            $table->index(['agent_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_payments');
    }
};
