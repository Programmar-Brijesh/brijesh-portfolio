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
        Schema::create('educations', function (Blueprint $table) {
            $table->id();

            // Academic Institution & Credential
            $table->string('institution_name');
            $table->string('degree');
            $table->string('field_of_study');
            $table->string('education_level')->default("Bachelor's")->index(); // High School, Diploma, Bachelor's, Master's, Other
            $table->string('location')->nullable();

            // Timeline
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false)->index();

            // Performance & Details
            $table->string('grade')->nullable(); // CGPA, Percentage, Distinction
            $table->text('description')->nullable();

            // Assets & Links
            $table->string('institution_website')->nullable();
            $table->string('institution_logo_path')->nullable();

            // Visibility & Ordering
            $table->integer('display_order')->default(0)->index();
            $table->boolean('is_published')->default(true)->index();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('educations');
    }
};
