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
        Schema::create('booking_requests', function (Blueprint $table) {
            $table->bigInteger('id')->unsigned()->primary();
            $table->unsignedInteger('booking_id')->default(0);
            $table->unsignedInteger('tenant_id')->default(0);
            $table->unsignedInteger('number_of_rooms')->default(0);
            $table->unsignedInteger('room_type_id')->default(0);
            $table->decimal('unit_fare', 28, 8)->default(0.00000000);
            $table->date('check_in')->nullable();
            $table->date('check_out')->nullable();
            $table->decimal('tax_charge', 28, 8)->default(0.00000000);
            $table->decimal('total_amount', 28, 8)->default(0.00000000);
            $table->tinyInteger('status')->default(0)->comment("0 = pending,\n1 = approved,\n3 = cancelled");
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            // Optional: if you want Laravel to manage timestamps automatically, replace the last two lines with:
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_requests');
    }
};
