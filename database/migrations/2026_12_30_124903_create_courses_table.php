<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories', 'id')
                ->nullOnDelete();

            $table->string('title')->unique();
            $table->text('description');
            $table->string('image_path')->nullable();
            $table->boolean('is_premium')->default(true);
            $table->boolean('published')->default(false)->index();
            $table->timestamps();
            $table->index('category_id');
            $table->index(['published', 'is_premium']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
