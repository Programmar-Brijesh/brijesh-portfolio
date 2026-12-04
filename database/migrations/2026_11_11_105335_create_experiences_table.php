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
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();

            // Position & Organization
            $table->string('job_title');
            $table->string('company_name');
            $table->string('employment_type')->default('Full-time')->index(); // Full-time, Part-time, Internship, Freelance, Contract, Other
            $table->string('work_location')->nullable();
            $table->string('work_mode')->default('On-site')->index(); // On-site, Remote, Hybrid, Other

            // Narrative & Tech
            $table->text('short_description')->nullable();
            $table->longText('detailed_responsibilities')->nullable();
            $table->json('technologies')->nullable();

            // Timeline
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false)->index();

            // Assets & Links
            $table->string('company_website')->nullable();
            $table->string('company_logo_path')->nullable();

            // Visibility & Ordering
            $table->integer('display_order')->default(0)->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_published')->default(true)->index();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
