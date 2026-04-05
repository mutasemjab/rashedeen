<?php

namespace App\Http\Controllers\Api;

use App\Models\Answer;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommunityController extends BaseApiController
{
    // ─── Questions ───────────────────────────────────────────────────

    /** GET /api/questions?search=&filter=answered|unanswered&page= */
    public function questions(Request $request)
    {
        $questions = Question::with('user:id,name,avatar')
            ->published()
            ->when($request->search,                  fn($q) => $q->where('title', 'like', "%{$request->search}%"))
            ->when($request->filter === 'answered',   fn($q) => $q->where('is_answered', true))
            ->when($request->filter === 'unanswered', fn($q) => $q->where('is_answered', false))
            ->latest()
            ->paginate(15);

        return $this->paginated($questions->through(fn($q) => $this->questionResource($q)));
    }

    /** GET /api/questions/{id} */
    public function showQuestion(Question $question)
    {
        abort_if(!$question->is_published, 404);
        $question->incrementViews();

        $answers = $question->answers()
            ->published()
            ->with('user:id,name,avatar')
            ->withCount(['likes', 'comments'])
            ->orderByDesc('is_best')
            ->orderByDesc('likes_count')
            ->get()
            ->map(fn($a) => [
                'id'           => $a->id,
                'body'         => $a->body,
                'is_best'      => $a->is_best,
                'likes_count'  => $a->likes_count,
                'comments_count' => $a->comments_count,
                'user'         => ['id' => $a->user->id, 'name' => $a->user->name, 'avatar' => $a->user->avatar_url],
                'created_at'   => $a->created_at->diffForHumans(),
            ]);

        $comments = $question->comments()
            ->published()->topLevel()
            ->with('user:id,name,avatar')
            ->withCount('replies')
            ->latest()->get()
            ->map(fn($c) => $this->commentResource($c));

        return $this->success([
            'question' => $this->questionResource($question, true),
            'answers'  => $answers,
            'comments' => $comments,
        ]);
    }

    /** POST /api/questions */
    public function storeQuestion(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['title', 'body']);
        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('questions', 'public');
        }

        $question = Question::create($data);

        return $this->success($this->questionResource($question), 'تم نشر سؤالك بنجاح', 201);
    }

    // ─── Answers ─────────────────────────────────────────────────────

    /** POST /api/questions/{id}/answers */
    public function storeAnswer(Request $request, Question $question)
    {
        abort_if(!$question->is_published, 404);

        $request->validate(['body' => 'required|string']);

        $answer = $question->answers()->create([
            'user_id' => $request->user()->id,
            'body'    => $request->body,
        ]);

        // Update answers_count
        $question->increment('answers_count');

        return $this->success([
            'id'         => $answer->id,
            'body'       => $answer->body,
            'created_at' => $answer->created_at->diffForHumans(),
            'user'       => ['id' => $request->user()->id, 'name' => $request->user()->name],
        ], 'تمت إضافة إجابتك', 201);
    }

    // ─── Comments ────────────────────────────────────────────────────

    /** POST /api/comments */
    public function storeComment(Request $request)
    {
        $request->validate([
            'commentable_type' => 'required|in:question,answer,sermon,lesson',
            'commentable_id'   => 'required|integer',
            'body'             => 'required|string|max:1000',
            'parent_id'        => 'nullable|exists:comments,id',
        ]);

        $modelMap = [
            'question' => Question::class,
            'answer'   => Answer::class,
            'sermon'   => \App\Models\Sermon::class,
            'lesson'   => \App\Models\Lesson::class,
        ];

        $model = $modelMap[$request->commentable_type];
        $commentable = $model::findOrFail($request->commentable_id);

        $comment = $commentable->comments()->create([
            'user_id'   => $request->user()->id,
            'body'      => $request->body,
            'parent_id' => $request->parent_id,
        ]);

        return $this->success($this->commentResource($comment->load('user')), 'تم إضافة التعليق', 201);
    }

    /** GET /api/comments?type=sermon&id=5&page= — تعليقات عنصر معين */
    public function comments(Request $request)
    {
        $request->validate([
            'type' => 'required|in:question,answer,sermon,lesson',
            'id'   => 'required|integer',
        ]);

        $modelMap = [
            'question' => Question::class,
            'answer'   => Answer::class,
            'sermon'   => \App\Models\Sermon::class,
            'lesson'   => \App\Models\Lesson::class,
        ];

        $model = $modelMap[$request->type];
        $commentable = $model::findOrFail($request->id);

        $comments = $commentable->comments()
            ->published()->topLevel()
            ->with('user:id,name,avatar')
            ->withCount('replies')
            ->latest()
            ->paginate(20);

        return $this->paginated($comments->through(fn($c) => $this->commentResource($c)));
    }

    /** GET /api/comments/{id}/replies */
    public function replies(Comment $comment)
    {
        $replies = $comment->replies()
            ->published()
            ->with('user:id,name,avatar')
            ->latest()
            ->paginate(20);

        return $this->paginated($replies->through(fn($c) => $this->commentResource($c)));
    }

    // ─── Likes ───────────────────────────────────────────────────────

    /** POST /api/like — toggle like */
    public function toggleLike(Request $request)
    {
        $request->validate([
            'type' => 'required|in:question,answer,comment,sermon,lesson',
            'id'   => 'required|integer',
        ]);

        $modelMap = [
            'question' => Question::class,
            'answer'   => Answer::class,
            'comment'  => Comment::class,
            'sermon'   => \App\Models\Sermon::class,
            'lesson'   => \App\Models\Lesson::class,
        ];

        $model = $modelMap[$request->type];
        $likeable = $model::findOrFail($request->id);

        $existing = Like::where([
            'user_id'       => $request->user()->id,
            'likeable_type' => $model,
            'likeable_id'   => $request->id,
        ])->first();

        if ($existing) {
            $existing->delete();
            // Decrement counter if model has likes_count column
            if (in_array($request->type, ['answer', 'comment'])) {
                $likeable->decrement('likes_count');
            }
            return $this->success(['liked' => false], 'تم إلغاء الإعجاب');
        }

        Like::create([
            'user_id'       => $request->user()->id,
            'likeable_type' => $model,
            'likeable_id'   => $request->id,
        ]);

        if (in_array($request->type, ['answer', 'comment'])) {
            $likeable->increment('likes_count');
        }

        return $this->success(['liked' => true], 'تم الإعجاب');
    }

    // ─── Private Helpers ─────────────────────────────────────────────

    private function questionResource(Question $question, bool $full = false): array
    {
        $data = [
            'id'            => $question->id,
            'title'         => $question->title,
            'is_answered'   => $question->is_answered,
            'answers_count' => $question->answers_count,
            'views'         => $question->views,
            'created_at'    => $question->created_at->diffForHumans(),
            'user'          => $question->user ? [
                'id'     => $question->user->id,
                'name'   => $question->user->name,
                'avatar' => $question->user->avatar_url,
            ] : null,
        ];

        if ($full) {
            $data['body']  = $question->body;
            $data['image'] = $question->image ? asset('storage/' . $question->image) : null;
        }

        return $data;
    }

    private function commentResource(Comment $comment): array
    {
        return [
            'id'            => $comment->id,
            'body'          => $comment->body,
            'parent_id'     => $comment->parent_id,
            'likes_count'   => $comment->likes_count,
            'replies_count' => $comment->replies_count ?? 0,
            'created_at'    => $comment->created_at->diffForHumans(),
            'user'          => $comment->user ? [
                'id'     => $comment->user->id,
                'name'   => $comment->user->name,
                'avatar' => $comment->user->avatar_url,
            ] : null,
        ];
    }
}
