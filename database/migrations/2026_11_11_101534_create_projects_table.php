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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            // Basic Information
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('short_description');
            $table->longText('full_description');
            $table->string('category')->index();
            $table->string('status')->default('completed')->index(); // completed, in_progress, discontinued

            // Visuals
            $table->string('thumbnail_path')->nullable();
            $table->json('gallery_images')->nullable();
            $table->string('image_alt')->nullable();

            // Technology Stack
            $table->json('technologies')->nullable();

            // Project Links
            $table->string('live_demo_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('documentation_url')->nullable();

            // Display Settings
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->integer('display_order')->default(0)->index();
            $table->date('start_date')->nullable();
            $table->date('completion_date')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
