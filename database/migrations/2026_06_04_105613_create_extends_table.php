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
        Schema::create('extends', function (Blueprint $table) {
            $table->id(); // auto increment (int in SQL, bigint here is fine)
            $table->string('booking_id', 40)->nullable();
            $table->date('check_in')->nullable();
            $table->date('check_out')->nullable();
            $table->decimal('booking_fare', 28, 2)->default(0)->comment('Total of room * nights fare');
            $table->unsignedTinyInteger('status')
                ->default(0)
                ->comment('1= success/active; 3 = cancelled; 9 = checked Out');
            $table->unsignedInteger('created_by')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('extends');
    }
};
