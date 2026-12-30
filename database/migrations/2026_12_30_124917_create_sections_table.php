<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained('lessons', 'id')->cascadeOnDelete();
            $table->string('title');
            $table->timestamps();

            $table->unique(['lesson_id', 'title']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};
