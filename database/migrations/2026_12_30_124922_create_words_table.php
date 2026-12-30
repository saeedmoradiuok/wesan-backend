<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('words', function (Blueprint $table) {
            $table->id();
            $table->foreignId('section_id')->constrained('sections', 'id')->cascadeOnDelete();
            $table->string('title');
            $table->string('pronunciation');
            $table->string('translation');
            $table->text('description');
            $table->string('part_of_speech');
            $table->string('voice_path');
            $table->string('image_path');
            $table->timestamps();

            $table->unique(['section_id', 'title']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('words');
    }
};
