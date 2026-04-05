<?php

namespace App\Http\Controllers\Api;

use App\Models\Sermon;
use Illuminate\Http\Request;

class SermonController extends BaseApiController
{
    /** GET /api/sermons?search=&sheikh_id=&page= */
    public function index(Request $request)
    {
        $sermons = Sermon::with('sheikh:id,name,name_ar,image')
            ->published()
            ->when($request->search, fn($q) => $q->where('title', 'like', "%{$request->search}%"))
            ->when($request->sheikh_id, fn($q) => $q->where('sheikh_id', $request->sheikh_id))
            ->latest('sermon_date')
            ->paginate(15);

        return $this->paginated($sermons->through(fn($s) => $this->sermonResource($s)));
    }

    /** GET /api/sermons/{id} */
    public function show(Sermon $sermon)
    {
        abort_if(!$sermon->is_published, 404);
        $sermon->incrementViews();
        $sermon->load('sheikh:id,name,name_ar,image');

        $comments = $sermon->comments()
            ->published()->topLevel()
            ->with('user:id,name,avatar')
            ->withCount('replies')
            ->latest()->paginate(20);

        return $this->success([
            'sermon'   => $this->sermonResource($sermon, true),
            'comments' => $comments->items(),
            'comments_meta' => [
                'total'        => $comments->total(),
                'current_page' => $comments->currentPage(),
                'last_page'    => $comments->lastPage(),
            ],
        ]);
    }

    private function sermonResource(Sermon $sermon, bool $full = false): array
    {
        $data = [
            'id'          => $sermon->id,
            'title'       => $sermon->title,
            'thumbnail'   => $sermon->thumbnail_url,
            'video_url'   => $sermon->video_url,
            'sermon_date' => $sermon->sermon_date?->format('Y-m-d'),
            'views'       => $sermon->views,
            'duration'    => $sermon->duration_seconds,
            'sheikh'      => $sermon->sheikh ? [
                'id'      => $sermon->sheikh->id,
                'name_ar' => $sermon->sheikh->name_ar,
                'image'   => $sermon->sheikh->image_url,
            ] : null,
        ];

        if ($full) {
            $data['description'] = $sermon->description;
        }

        return $data;
    }
}
