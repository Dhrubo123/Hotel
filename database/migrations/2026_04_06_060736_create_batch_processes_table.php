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
        Schema::create('batch_processes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('building_id')->constrained();
            $table->string('batch_type'); // e.g., "Bill Generation", "Bulk SMS"
            $table->string('month');
            $table->integer('total_records');
            $table->foreignId('admin_id'); // Who performed the batch
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch_processes');
    }
};
