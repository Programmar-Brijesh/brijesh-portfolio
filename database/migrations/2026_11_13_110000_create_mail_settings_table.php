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
        Schema::create('mail_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_singleton')->default(true)->unique();

            // Transport Settings
            $table->string('mail_mailer')->default('smtp');
            $table->string('mail_host')->nullable();
            $table->unsignedInteger('mail_port')->default(587)->nullable();
            $table->string('mail_encryption')->nullable(); // 'tls', 'ssl', null
            $table->string('mail_username')->nullable();
            $table->text('mail_password')->nullable(); // Encrypted string

            // Sender Information
            $table->string('mail_from_address')->nullable();
            $table->string('mail_from_name')->nullable();

            // Notification Preferences
            $table->string('admin_notification_email')->nullable();
            $table->boolean('admin_notifications_enabled')->default(true);
            $table->boolean('visitor_confirmation_enabled')->default(true);

            // Health & Test Logging
            $table->timestamp('last_tested_at')->nullable();
            $table->string('last_test_status')->nullable(); // 'success', 'failed'
            $table->text('last_test_error')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mail_settings');
    }
};

