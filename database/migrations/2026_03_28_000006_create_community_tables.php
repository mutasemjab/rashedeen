<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // أسئلة المجتمع
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('body');
            $table->string('image')->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->unsignedSmallInteger('answers_count')->default(0);
            $table->boolean('is_answered')->default(false);
            $table->boolean('is_published')->default(true);  // admin moderation
            $table->timestamps();

            $table->index(['is_published', 'created_at']);
            $table->index('user_id');
        });

        // إجابات الأسئلة
        Schema::create('answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->boolean('is_best')->default(false);     // الإجابة المقبولة
            $table->boolean('is_published')->default(true);
            $table->unsignedSmallInteger('likes_count')->default(0);
            $table->timestamps();

            $table->index(['question_id', 'is_best']);
        });

        // تعليقات — polymorphic (على الأسئلة، الإجابات، الخطب، الدروس)
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->morphs('commentable');             // commentable_id, commentable_type
            $table->foreignId('parent_id')->nullable()->constrained('comments')->cascadeOnDelete();
            $table->text('body');
            $table->boolean('is_published')->default(true);
            $table->unsignedSmallInteger('likes_count')->default(0);
            $table->timestamps();

            $table->index(['commentable_type', 'commentable_id', 'is_published']);
            $table->index('parent_id');
        });

        // إعجابات — polymorphic
        Schema::create('likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->morphs('likeable');
            $table->timestamps();

            $table->unique(['user_id', 'likeable_type', 'likeable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('likes');
        Schema::dropIfExists('comments');
        Schema::dropIfExists('answers');
        Schema::dropIfExists('questions');
    }
};
