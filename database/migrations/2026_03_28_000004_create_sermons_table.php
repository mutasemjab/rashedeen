<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // خطب الجمعة
        Schema::create('sermons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sheikh_id')->nullable()->constrained('sheikhs')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('video_url');
            $table->string('thumbnail')->nullable();
            $table->date('sermon_date')->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'sermon_date']);
            $table->index('sheikh_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sermons');
    }
};
