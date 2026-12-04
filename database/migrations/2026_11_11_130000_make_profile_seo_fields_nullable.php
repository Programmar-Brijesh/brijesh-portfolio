<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     * Makes profile fields nullable so the admin is not forced to provide
     * every single field and null-handling can be strictly respected.
     */
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
            $table->string('location')->nullable()->change();
            $table->string('professional_title')->nullable()->change();
            $table->string('availability_status')->nullable()->change();
            $table->string('hero_heading')->nullable()->change();
            $table->string('hero_intro')->nullable()->change();
            $table->string('about_heading')->nullable()->change();
            $table->text('about_description')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
            $table->string('location')->nullable(false)->change();
            $table->string('professional_title')->nullable(false)->change();
            $table->string('availability_status')->nullable(false)->change();
            $table->string('hero_heading')->nullable(false)->change();
            $table->string('hero_intro')->nullable(false)->change();
            $table->string('about_heading')->nullable(false)->change();
            $table->text('about_description')->nullable(false)->change();
        });
    }
};
