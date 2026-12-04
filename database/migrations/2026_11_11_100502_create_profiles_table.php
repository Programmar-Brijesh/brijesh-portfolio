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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            // Strict database-level guarantee that only one singleton record can exist
            $table->boolean('is_singleton')->default(true)->unique();

            // Personal Information
            $table->string('full_name');
            $table->string('professional_title');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('location');
            $table->string('availability_status');

            // Hero Section
            $table->string('hero_heading');
            $table->string('hero_intro');
            $table->text('hero_description')->nullable();
            $table->string('hero_primary_cta_text')->nullable();
            $table->string('hero_primary_cta_url')->nullable();
            $table->string('hero_secondary_cta_text')->nullable();
            $table->string('hero_secondary_cta_url')->nullable();

            // About Section
            $table->string('about_heading');
            $table->text('about_description');
            $table->text('about_biography')->nullable();

            // Profile Image (Relative to public directory, e.g. uploads/profile/filename.ext)
            $table->string('profile_image_path')->nullable();

            // Social Links (Optional)
            $table->string('github_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('website_url')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
