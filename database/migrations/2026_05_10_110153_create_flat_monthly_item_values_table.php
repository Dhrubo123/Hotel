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
        Schema::create('flat_monthly_item_values', function (Blueprint $table) {
            $table->id();
            $table->integer('flat_id');
            $table->integer('template_master_id');
            $table->integer('item_id');
            $table->decimal('amount', 18, 2);
            $table->date('date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flat_monthly_item_values');
    }
};
