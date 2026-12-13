<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('premium_services', function (Blueprint $table) {
            $table->id();

            $table->string('name', 40)->nullable();

            $table->decimal('cost', 28, 8)->default(0);

            $table->unsignedTinyInteger('status')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('premium_services');
    }
};
