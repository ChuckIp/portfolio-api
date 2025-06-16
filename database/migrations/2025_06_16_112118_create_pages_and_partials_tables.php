<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePagesAndPartialsTables extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Partials
        Schema::create('partials', function (Blueprint $table) {
            $table->id();
            $table->string('partial_title');
            $table->timestamps();
        });

        // Partials Content
        Schema::create('partial_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partial_id')->constrained('partials')->onDelete('cascade');
            $table->text('content');
            $table->timestamps();
        });

        // Pages
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_title');
            $table->timestamps();
        });

        // Page Sections
        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained('pages')->onDelete('cascade');
            $table->string('section_title');
            $table->integer('section_order')->default(0);
            $table->timestamps();
        });

        // Section Contents
        Schema::create('section_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('section_id')->constrained('page_sections')->onDelete('cascade');
            $table->string('content_title');
            $table->text('content_text');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('section_contents');
        Schema::dropIfExists('page_sections');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('partial_contents');
        Schema::dropIfExists('partials');
    }
}
