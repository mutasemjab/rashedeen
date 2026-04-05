<?php

namespace App\Http\Controllers\Api;

use App\Models\Bookmark;
use App\Models\Lesson;
use App\Models\QuranBookmark;
use App\Models\Sermon;
use Illuminate\Http\Request;

class BookmarkController extends BaseApiController
{
    // ─── Quran Bookmarks ─────────────────────────────────────────────

    /** GET /api/bookmarks/quran */
    public function quranList(Request $request)
    {
        $bookmarks = $request->user()->quranBookmarks()
            ->latest()->get();
        return $this->success($bookmarks);
    }

    /** POST /api/bookmarks/quran */
    public function quranStore(Request $request)
    {
        $request->validate([
            'surah_number' => 'required|integer|between:1,114',
            'ayah_number'  => 'required|integer|min:1',
            'label'        => 'nullable|string|max:100',
        ]);

        $bookmark = $request->user()->quranBookmarks()->create($request->only([
            'surah_number', 'ayah_number', 'label',
        ]));

        return $this->success($bookmark, 'تمت الإضافة للمفضلة', 201);
    }

    /** DELETE /api/bookmarks/quran/{id} */
    public function quranDestroy(Request $request, int $id)
    {
        $bookmark = $request->user()->quranBookmarks()->findOrFail($id);
        $bookmark->delete();
        return $this->success(null, 'تم الحذف من المفضلة');
    }

    // ─── Polymorphic Bookmarks (Sermons, Lessons, Adhkars) ───────────

    /**
     * POST /api/bookmarks/toggle
     * body: { type: "sermon"|"lesson", id: X }
     * Returns: { bookmarked: true|false }
     */
    public function toggle(Request $request)
    {
        $request->validate([
            'type' => 'required|in:sermon,lesson',
            'id'   => 'required|integer',
        ]);

        $modelMap = [
            'sermon' => Sermon::class,
            'lesson' => Lesson::class,
        ];

        $model       = $modelMap[$request->type];
        $item        = $model::findOrFail($request->id);
        $userId      = $request->user()->id;

        $existing = Bookmark::where([
            'user_id'         => $userId,
            'bookmarkable_type' => $model,
            'bookmarkable_id' => $request->id,
        ])->first();

        if ($existing) {
            $existing->delete();
            return $this->success(['bookmarked' => false], 'تم الحذف من المفضلة');
        }

        $item->bookmarks()->create(['user_id' => $userId]);

        return $this->success(['bookmarked' => true], 'تمت الإضافة للمفضلة');
    }

    /** GET /api/bookmarks/sermons */
    public function sermons(Request $request)
    {
        $ids = Bookmark::where('user_id', $request->user()->id)
            ->where('bookmarkable_type', Sermon::class)
            ->pluck('bookmarkable_id');

        $sermons = Sermon::whereIn('id', $ids)
            ->published()
            ->with('sheikh:id,name_ar')
            ->latest()
            ->paginate(15);

        return $this->paginated($sermons->through(fn($s) => [
            'id'          => $s->id,
            'title'       => $s->title,
            'thumbnail'   => $s->thumbnail_url,
            'sermon_date' => $s->sermon_date?->format('Y-m-d'),
            'sheikh'      => $s->sheikh?->name_ar,
        ]));
    }

    /** GET /api/bookmarks/lessons */
    public function lessons(Request $request)
    {
        $ids = Bookmark::where('user_id', $request->user()->id)
            ->where('bookmarkable_type', Lesson::class)
            ->pluck('bookmarkable_id');

        $lessons = Lesson::whereIn('id', $ids)
            ->published()
            ->with('sheikh:id,name_ar')
            ->latest()
            ->paginate(15);

        return $this->paginated($lessons->through(fn($l) => [
            'id'             => $l->id,
            'title'          => $l->title,
            'thumbnail'      => $l->thumbnail_url,
            'series_name'    => $l->series_name,
            'episode_number' => $l->episode_number,
            'sheikh'         => $l->sheikh?->name_ar,
        ]));
    }
}
