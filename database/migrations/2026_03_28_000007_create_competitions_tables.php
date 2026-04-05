<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // مسابقات قرآنية
        Schema::create('competitions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('prize')->nullable();            // وصف الجائزة
            $table->string('prize_image')->nullable();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->unsignedSmallInteger('time_limit_minutes')->default(30);
            $table->enum('status', ['draft', 'active', 'ended'])->default('draft');
            $table->unsignedSmallInteger('participants_count')->default(0);
            $table->timestamps();

            $table->index(['status', 'starts_at', 'ends_at']);
        });

        // أسئلة المسابقة
        Schema::create('competition_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_id')->constrained()->cascadeOnDelete();
            $table->text('question');
            $table->unsignedSmallInteger('surah_number')->nullable();   // السورة المرجعية
            $table->unsignedSmallInteger('ayah_number')->nullable();
            $table->json('options');            // ["أ - ...", "ب - ...", "ج - ...", "د - ..."]
            $table->unsignedTinyInteger('correct_option');  // 0-3
            $table->unsignedSmallInteger('points')->default(10);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('competition_id');
        });

        // مشاركو المسابقة
        Schema::create('competition_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('score')->default(0);
            $table->unsignedSmallInteger('correct_answers')->default(0);
            $table->unsignedSmallInteger('total_questions')->default(0);
            $table->unsignedSmallInteger('time_taken_seconds')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['competition_id', 'user_id']);
            $table->index(['competition_id', 'score']);
        });

        // إجابات المشارك على كل سؤال
        Schema::create('competition_participant_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('participant_id')->constrained('competition_participants')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('competition_questions')->cascadeOnDelete();
            $table->unsignedTinyInteger('chosen_option');
            $table->boolean('is_correct')->default(false);
            $table->timestamps();

            $table->unique(['participant_id', 'question_id'], 'comp_answers_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competition_participant_answers');
        Schema::dropIfExists('competition_participants');
        Schema::dropIfExists('competition_questions');
        Schema::dropIfExists('competitions');
    }
};
