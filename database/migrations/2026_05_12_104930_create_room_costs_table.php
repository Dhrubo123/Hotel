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
        Schema::create('room_costs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->onDelete('cascade');
            $table->integer('total_area')->nullable();
            $table->decimal('rent_rate', 10, 2)->nullable();
            $table->decimal('service_rate', 10, 2)->nullable();
            $table->decimal('commission')->nullable();
            $table->decimal('dewa')->nullable();
            $table->decimal('ejari', 10, 2)->default(0);
            $table->decimal('gas', 10, 2)->default(0);
            $table->decimal('wifi', 10, 2)->default(0);
            $table->decimal('electricity', 10, 2)->default(0);
            $table->decimal('water', 10, 2)->default(0);
            $table->integer('month');
            $table->integer('year');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_costs');
    }
};
