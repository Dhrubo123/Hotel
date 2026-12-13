<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buildings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('division')->nullable();
            $table->string('zip')->nullable();
            $table->string('country')->nullable();
            $table->string('area')->nullable();

            $table->string('developer_name')->nullable();
            $table->year('construction_year')->nullable();

            $table->integer('total_floors')->default(0);
            $table->integer('total_units')->default(0);

            $table->decimal('total_area', 12, 2)->nullable();
            $table->decimal('total_land_area', 12, 2)->nullable();

            $table->integer('lift_count')->default(0);
            $table->integer('parking_floors')->default(0);

            $table->json('images')->nullable();

            $table->boolean('status')->default(1);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buildings');
    }
};
