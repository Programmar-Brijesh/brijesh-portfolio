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
        Schema::create('skills', function (Blueprint $table) {
            $table->id();

            // Core Information
            $table->string('name');
            $table->string('category')->default('Other')->index();
            $table->string('proficiency_level')->default('Intermediate'); // Beginner, Intermediate, Advanced, Expert
            $table->unsignedTinyInteger('proficiency_percentage')->default(75); // 0 - 100

            // Details & Visuals
            $table->string('icon_name')->nullable();
            $table->text('short_description')->nullable();
            $table->decimal('years_of_experience', 4, 1)->nullable();

            // Display & Visibility
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->integer('display_order')->default(0)->index();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skills');
    }
};
