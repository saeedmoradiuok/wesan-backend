<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('completed_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_course_id')->constrained('user_courses', 'id')->cascadeOnDelete();
            $table->foreignId('section_id')->constrained('sections', 'id')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_course_id', 'section_id']);
            $table->index('section_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('completed_sections');
    }
};
