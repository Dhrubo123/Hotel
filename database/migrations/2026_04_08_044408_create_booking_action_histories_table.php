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
        Schema::create('booking_action_histories', function (Blueprint $col) {
            $col->id();
            $col->string('remark', 40)->nullable();
            $col->string('details', 40)->nullable();
            $col->unsignedInteger('booking_id')->default(0);
            $col->unsignedInteger('admin_id')->default(0);
            $col->timestamps();

            // Optional: If you want to use standard Laravel Foreign Keys, use these instead:
            // $col->foreignId('booking_id')->constrained()->onDelete('cascade');
            // $col->foreignId('admin_id')->constrained();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_action_histories');
    }
};
