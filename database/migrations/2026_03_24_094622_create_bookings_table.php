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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id(); // auto increment (int in SQL, bigint here is fine)
            $table->string('booking_number', 40)->nullable();
            $table->unsignedInteger('tenant_id')->default(0);
            $table->unsignedInteger('partition_id')->nullable();
            $table->unsignedInteger('room_id')->default(0);
            $table->unsignedInteger('building_id')->default(0);
            $table->date('check_in')->nullable();
            $table->date('check_out')->nullable();
            $table->date('final_check_out')->nullable();
            $table->text('guest_details')->nullable();
            $table->decimal('tax_charge', 28, 2)->default(0);
            $table->decimal('security_deposit', 28, 2)->default(0);
            $table->decimal('booking_fare', 28, 2)->default(0)->comment('Total of room * nights fare');
            $table->decimal('service_cost', 28, 2)->nullable();
            $table->decimal('admin_charge', 28, 2)->default(0);
            $table->decimal('extra_charge', 28, 2)->default(0);
            $table->decimal('ejari', 28, 2)->default(0);
            $table->decimal('paid_amount', 28, 2)->default(0);
            $table->decimal('discount', 28, 2)->default(0);
            $table->decimal('refunded_amount', 28, 2)->default(0);
            $table->decimal('cancellation_fee', 28, 2)->default(0);
            $table->enum('payment_status', ['paid', 'unpaid'])->default('unpaid');
            $table->tinyInteger('key_status')->default(0);
            $table->unsignedTinyInteger('status')
                ->default(0)
                ->comment('1= success/active; 3 = cancelled; 9 = checked Out');
            $table->dateTime('checked_in_at')->nullable();
            $table->dateTime('checked_out_at')->nullable();
            $table->unsignedInteger('created_by')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
