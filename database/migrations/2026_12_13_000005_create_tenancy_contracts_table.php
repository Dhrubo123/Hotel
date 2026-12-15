<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenancy_contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->unique()->constrained();
            $table->json('details');
            $table->unsignedInteger('revision')->default(1);
            $table->dateTime('issued_at')->nullable();
            $table->unsignedBigInteger('issued_by')->nullable();
            $table->longText('issued_pdf')->nullable();
            $table->longText('signed_pdf')->nullable();
            $table->dateTime('signed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenancy_contracts');
    }
};
