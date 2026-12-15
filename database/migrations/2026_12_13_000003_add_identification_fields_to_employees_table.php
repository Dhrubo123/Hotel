<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('nationality', 100)->nullable();
            $table->string('passport_number', 100)->nullable();
            $table->string('employee_id_no', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['nationality', 'passport_number', 'employee_id_no']);
        });
    }
};
