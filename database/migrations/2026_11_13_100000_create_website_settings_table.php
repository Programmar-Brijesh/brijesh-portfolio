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
        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_singleton')->default(true)->unique();

            // Website Identity
            $table->string('website_name')->default('Programmer Brijesh');
            $table->string('navbar_brand_text')->default('PROGRAMMER BRIJESH');

            // Logo & Favicon Settings
            $table->string('navbar_logo_path')->nullable();
            $table->string('favicon_path')->nullable();
            $table->string('footer_logo_path')->nullable();
            $table->string('footer_brand_text')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('website_settings');
    }
};

