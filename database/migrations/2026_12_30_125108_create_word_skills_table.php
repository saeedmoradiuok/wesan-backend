<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('word_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_course_id')->constrained('user_courses', 'id')->cascadeOnDelete();
            $table->foreignId('word_id')->constrained('words', 'id')->cascadeOnDelete();
            $table->unsignedBigInteger('pronunciation_skill')->default(0);
            $table->unsignedBigInteger('meaning_skill')->default(0);
            $table->unsignedBigInteger('spelling_skill')->default(0);
            $table->timestamp('review_at');
            $table->timestamps();

            $table->unique(['user_course_id', 'word_id']);
            $table->index(['user_course_id', 'review_at']);
            $table->index('word_id');
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('word_skills');
    }
};
