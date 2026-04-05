<?php

namespace App\Http\Controllers\Api;

use App\Models\Lesson;
use App\Models\LessonCategory;
use Illuminate\Http\Request;

class LessonController extends BaseApiController
{
    /** GET /api/lesson-categories */
    public function categories()
    {
        $cats = LessonCategory::active()
            ->withCount(['lessons' => fn($q) => $q->published()])
            ->get(['id', 'name', 'name_ar', 'icon']);

        return $this->success($cats);
    }

    /** GET /api/lessons?search=&sheikh_id=&category_id=&series=&page= */
    public function index(Request $request)
    {
        $lessons = Lesson::with(['sheikh:id,name,name_ar,image', 'category:id,name,name_ar'])
            ->published()
            ->when($request->search,      fn($q) => $q->where('title', 'like', "%{$request->search}%"))
            ->when($request->sheikh_id,   fn($q) => $q->where('sheikh_id', $request->sheikh_id))
            ->when($request->category_id, fn($q) => $q->where('category_id', $request->category_id))
            ->when($request->series,      fn($q) => $q->bySeries($request->series))
            ->latest()
            ->paginate(15);

        return $this->paginated($lessons->through(fn($l) => $this->lessonResource($l)));
    }

    /** GET /api/lessons/{id} */
    public function show(Lesson $lesson)
    {
        abort_if(!$lesson->is_published, 404);
        $lesson->incrementViews();
        $lesson->load(['sheikh:id,name,name_ar,image', 'category:id,name,name_ar']);

        // Related lessons from same series
        $related = [];
        if ($lesson->series_name) {
            $related = Lesson::published()
                ->where('series_name', $lesson->series_name)
                ->where('id', '!=', $lesson->id)
                ->orderBy('episode_number')
                ->get(['id', 'title', 'episode_number', 'thumbnail', 'duration_seconds'])
                ->map(fn($l) => [
                    'id'             => $l->id,
                    'title'          => $l->title,
                    'episode_number' => $l->episode_number,
                    'thumbnail'      => $l->thumbnail_url,
                    'duration'       => $l->duration_seconds,
                ]);
        }

        $comments = $lesson->comments()
            ->published()->topLevel()
            ->with('user:id,name,avatar')
            ->withCount('replies')
            ->latest()->paginate(20);

        return $this->success([
            'lesson'  => $this->lessonResource($lesson, true),
            'series'  => $related,
            'comments' => $comments->items(),
            'comments_meta' => [
                'total'        => $comments->total(),
                'current_page' => $comments->currentPage(),
                'last_page'    => $comments->lastPage(),
            ],
        ]);
    }

    private function lessonResource(Lesson $lesson, bool $full = false): array
    {
        $data = [
            'id'             => $lesson->id,
            'title'          => $lesson->title,
            'thumbnail'      => $lesson->thumbnail_url,
            'video_url'      => $lesson->video_url,
            'series_name'    => $lesson->series_name,
            'episode_number' => $lesson->episode_number,
            'duration'       => $lesson->duration_seconds,
            'views'          => $lesson->views,
            'sheikh'         => $lesson->sheikh ? [
                'id'      => $lesson->sheikh->id,
                'name_ar' => $lesson->sheikh->name_ar,
                'image'   => $lesson->sheikh->image_url,
            ] : null,
            'category'       => $lesson->category ? [
                'id'      => $lesson->category->id,
                'name_ar' => $lesson->category->name_ar,
            ] : null,
        ];

        if ($full) {
            $data['description'] = $lesson->description;
        }

        return $data;
    }
}
