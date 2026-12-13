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
        Schema::create('investments', function (Blueprint $table) {
            $table->id();

            // Category (Real Estate / Business etc.)
            $table->foreignId('investment_category_id')->nullable();

            // 🔥 0 = Normal Investment, 1 = Apartment Investment
            $table->boolean('is_apartment')->default(0);

            // Optional hierarchy (only used if is_apartment = 1)
            $table->foreignId('building_id')->nullable();
            $table->foreignId('room_id')->nullable();

            // Payment
            $table->enum('payment_method', ['cash', 'bank']);
            $table->foreignId('bank_account_id')->nullable();

            // Financial data
            $table->decimal('amount', 16, 2);
            $table->date('investment_date');

            $table->text('details')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('investments');
    }
};
