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
        Schema::create('general_settings', function (Blueprint $table) {
            $table->id();

            $table->string('site_name', 40)->nullable();
            $table->string('cur_text', 40)->nullable();
            $table->string('cur_sym', 40)->nullable();

            $table->string('email_from', 40)->nullable();
            $table->string('email_from_name')->nullable();

            $table->longText('email_template')->nullable();
            $table->string('sms_template')->nullable();
            $table->string('sms_from')->nullable();

            $table->string('push_title')->nullable();
            $table->string('push_template')->nullable();

            $table->string('base_color', 40)->nullable();

            $table->text('mail_config')->nullable();
            $table->text('sms_config')->nullable();
            $table->text('firebase_config')->nullable();
            $table->text('global_shortcodes')->nullable();

            $table->tinyInteger('kv')->default(0);
            $table->tinyInteger('ev')->default(0);
            $table->tinyInteger('en')->default(0);
            $table->tinyInteger('sv')->default(0);
            $table->tinyInteger('sn')->default(0);
            $table->tinyInteger('pn')->default(1);

            $table->decimal('tax', 5, 2)->default(0);
            $table->string('tax_name')->nullable();

            $table->tinyInteger('multi_language')->default(1);
            $table->tinyInteger('maintenance_mode')->default(1);
            $table->tinyInteger('force_ssl')->default(0);
            $table->tinyInteger('secure_password')->default(0);
            $table->tinyInteger('agree')->default(0);
            $table->tinyInteger('registration')->default(0);

            $table->string('active_template')->nullable();

            $table->text('socialite_credentials')->nullable();

            $table->tinyInteger('system_customized')->default(0);
            $table->integer('paginate_number')->default(0);
            $table->tinyInteger('currency_format')->default(0);

            $table->time('checkin_time')->nullable();
            $table->time('checkout_time')->nullable();

            $table->unsignedInteger('upcoming_checkin_days')->default(1);
            $table->unsignedInteger('upcoming_checkout_days')->default(1);

            $table->string('available_version')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('general_settings');
    }
};
