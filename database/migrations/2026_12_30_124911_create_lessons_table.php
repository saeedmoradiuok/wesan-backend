<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses', 'id')->cascadeOnDelete();
            $table->string('title');
            $table->string('image_path');
            $table->boolean('published')->default(true);
            $table->timestamps();

            $table->unique(['course_id', 'title']);
            $table->index(['course_id', 'published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
