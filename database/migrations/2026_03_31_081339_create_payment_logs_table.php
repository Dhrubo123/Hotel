<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_logs', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('booking_id')->nullable();
            $table->unsignedBigInteger('tenant_id')->nullable();
            $table->unsignedBigInteger('owner_id')->nullable();
            $table->decimal('amount', 28, 8)->default(0);

            $table->string('type', 40)->nullable();
            $table->string('payment_method')->nullable();
            $table->string('account_id')->nullable();
            $table->string('cheque_number')->nullable();

            $table->string('transaction_id')->nullable();
            $table->unsignedBigInteger('bank_id')->nullable();

            $table->unsignedBigInteger('admin_id')->nullable();

            $table->timestamps();

            $table->foreign('admin_id')
                ->references('id')->on('admins')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_logs');
    }
};
