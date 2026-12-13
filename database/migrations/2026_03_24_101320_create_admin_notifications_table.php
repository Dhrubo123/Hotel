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
        Schema::create('admin_notifications', function (Blueprint $table) {
            $table->bigInteger('id')->unsigned()->primary();
            $table->unsignedInteger('user_id')->default(0);
            $table->text('title')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable();
            $table->tinyInteger('is_read')->default(0);
            $table->text('click_url')->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            // Optional: if you want Laravel to manage timestamps automatically:
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_notifications');
    }
};
