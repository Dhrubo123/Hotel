<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buildings', function (Blueprint $table) {
            $table->string('owner_name')->nullable();
            $table->string('makani_number', 100)->nullable();
            $table->string('plot_no', 100)->nullable();
            $table->string('dm_no', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('buildings', function (Blueprint $table) {
            $table->dropColumn(['owner_name', 'makani_number', 'plot_no', 'dm_no']);
        });
    }
};
