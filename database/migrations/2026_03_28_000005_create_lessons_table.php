<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lesson_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_ar');
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // دروس الشيخ
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sheikh_id')->nullable()->constrained('sheikhs')->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('lesson_categories')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('video_url');
            $table->string('thumbnail')->nullable();
            $table->unsignedSmallInteger('episode_number')->nullable();
            $table->string('series_name')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'created_at']);
            $table->index(['sheikh_id', 'series_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
        Schema::dropIfExists('lesson_categories');
    }
};
