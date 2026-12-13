<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('room_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('slug')->nullable();
            $table->string('main_image')->nullable();
            $table->integer('total_adult')->default(0);
            $table->integer('total_child')->default(0);
            $table->decimal('fare', 10, 2)->nullable();
            $table->text('keywords')->nullable();
            $table->text('description')->nullable();
            $table->text('beds')->nullable();
            $table->decimal('cancellation_fee', 10, 8)->default(0);
            $table->text('cancellation_policy')->nullable();
            $table->boolean('is_featured')->default(0);
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_types');
    }
};
