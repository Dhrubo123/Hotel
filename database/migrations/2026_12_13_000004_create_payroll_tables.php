<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('month');
            $table->timestamp('approved_at')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamps();
            $table->unique(['year', 'month']);
        });

        Schema::create('payroll_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_id')->constrained();
            $table->unsignedBigInteger('employee_id');
            $table->string('employee_id_no')->nullable();
            $table->string('employee_name');
            $table->string('department')->nullable();
            $table->decimal('basic_salary', 12, 2);
            $table->decimal('allowance', 12, 2)->default(0);
            $table->decimal('deduction', 12, 2)->default(0);
            $table->decimal('paid', 18, 2)->default(0);
            $table->timestamps();
            $table->unique(['payroll_id', 'employee_id']);
        });

        Schema::table('employee_payments', function (Blueprint $table) {
            $table->foreignId('payroll_line_id')->nullable()->constrained();
        });
    }

    public function down(): void
    {
        Schema::table('employee_payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('payroll_line_id');
        });
        Schema::dropIfExists('payroll_lines');
        Schema::dropIfExists('payrolls');
    }
};
