<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // مفضلة — polymorphic (آيات، أذكار، خطب، دروس)
        Schema::create('bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->morphs('bookmarkable');
            $table->string('note')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'bookmarkable_type', 'bookmarkable_id']);
        });

        // إشعارات الصلاة وإعدادات المستخدم
        Schema::create('prayer_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('calculation_method')->default('Karachi');  // Aladhan API methods
            $table->boolean('notify_fajr')->default(true);
            $table->boolean('notify_dhuhr')->default(true);
            $table->boolean('notify_asr')->default(true);
            $table->boolean('notify_maghrib')->default(true);
            $table->boolean('notify_isha')->default(true);
            $table->boolean('notify_morning_adhkar')->default(true);
            $table->boolean('notify_evening_adhkar')->default(true);
            $table->unsignedTinyInteger('notify_before_minutes')->default(5);
            $table->timestamps();
        });

        // قرآن — آخر موضع للمستخدم (bookmark القرآن)
        Schema::create('quran_bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('surah_number');
            $table->unsignedSmallInteger('ayah_number');
            $table->string('label')->nullable();
            $table->timestamps();

            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quran_bookmarks');
        Schema::dropIfExists('prayer_settings');
        Schema::dropIfExists('bookmarks');
    }
};
