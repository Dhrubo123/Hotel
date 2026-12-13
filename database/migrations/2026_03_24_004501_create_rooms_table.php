<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('flat_name')->nullable();

            // Commercial
            $table->integer('total_area')->nullable();
            $table->decimal('rent_rate', 10, 2)->nullable();
            $table->decimal('service_rate', 10, 2)->nullable();
            $table->integer('commission')->nullable();
            $table->date('agreement_start_date')->nullable();
            $table->date('agreement_end_date')->nullable();
            // Meter
            $table->string('meter_name')->nullable();
            $table->string('general_meter')->nullable();
            $table->string('main_meter')->nullable();

            // Owner
            $table->unsignedBigInteger('owner_id')->nullable();

            $table->foreign('owner_id')->references('id')->on('owners')->onDelete('set null');

            // روابط (VERY IMPORTANT)
            $table->unsignedBigInteger('building_id');
            $table->unsignedBigInteger('agent_id')->nullable();
            $table->unsignedBigInteger('floor_id')->nullable();
            $table->unsignedBigInteger('room_type_id')->nullable();

            // Identity
            $table->string('room_number')->nullable(); // unit number

            // Structure
            $table->integer('bedrooms')->nullable();
            $table->integer('bathrooms')->nullable();
            $table->integer('size_sqft')->nullable();

            // Pricing
            $table->decimal('rent', 10, 2)->nullable();

            // Media
            $table->text('slider_imgs')->nullable();
            $table->string('featured_img')->nullable();

            // Optional (keep for template compatibility)
            $table->integer('max_guests')->nullable();

            // Status & flags
            $table->boolean('is_featured')->default(0);
            $table->boolean('is_partitioned')->default(0);
            $table->string('document')->nullable();

            $table->boolean('status')->default(1);

            // Optional (can keep or remove later)
            $table->decimal('avg_rating', 8, 2)->nullable();

            $table->timestamps();

            // Foreign Keys
            $table->foreign('building_id')->references('id')->on('buildings')->onDelete('cascade');
            // $table->foreign('floor_id')->references('id')->on('floors')->onDelete('cascade');
            // $table->foreign('room_type_id')->references('id')->on('room_types')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rooms');
    }
};
