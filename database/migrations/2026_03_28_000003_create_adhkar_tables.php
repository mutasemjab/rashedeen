<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adhkar_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');           // Morning Adhkar
            $table->string('name_ar');        // أذكار الصباح
            $table->string('icon')->nullable();
            $table->string('color', 7)->nullable();  // hex color
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('adhkars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('adhkar_categories')->cascadeOnDelete();
            $table->text('text');               // نص الذكر
            $table->text('transliteration')->nullable();
            $table->text('translation')->nullable();
            $table->text('virtue')->nullable();  // فضل الذكر
            $table->string('source')->nullable(); // المصدر
            $table->unsignedSmallInteger('repeat_count')->default(1);
            $table->string('audio_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adhkars');
        Schema::dropIfExists('adhkar_categories');
    }
};
