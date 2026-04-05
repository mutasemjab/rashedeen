<?php

namespace App\Http\Controllers\Api;

use App\Models\Sheikh;
use Illuminate\Http\Request;

class SheikhController extends BaseApiController
{
    /** GET /api/sheikhs */
    public function index()
    {
        $sheikhs = Sheikh::active()
            ->withCount(['sermons', 'lessons'])
            ->get()
            ->map(fn($s) => $this->sheikhResource($s));

        return $this->success($sheikhs);
    }

    /** GET /api/sheikhs/{id} */
    public function show(Sheikh $sheikh)
    {
        $sheikh->loadCount(['sermons', 'lessons']);

        $latestSermons = $sheikh->sermons()
            ->published()->latest('sermon_date')->take(5)
            ->get(['id', 'title', 'thumbnail', 'sermon_date', 'views']);

        $latestLessons = $sheikh->lessons()
            ->published()->latest()->take(5)
            ->get(['id', 'title', 'thumbnail', 'series_name', 'episode_number', 'views']);

        return $this->success([
            'sheikh'         => $this->sheikhResource($sheikh),
            'latest_sermons' => $latestSermons->map(fn($s) => [
                'id'          => $s->id,
                'title'       => $s->title,
                'thumbnail'   => $s->thumbnail_url,
                'sermon_date' => $s->sermon_date?->format('Y-m-d'),
                'views'       => $s->views,
            ]),
            'latest_lessons' => $latestLessons->map(fn($l) => [
                'id'             => $l->id,
                'title'          => $l->title,
                'thumbnail'      => $l->thumbnail_url,
                'series_name'    => $l->series_name,
                'episode_number' => $l->episode_number,
                'views'          => $l->views,
            ]),
        ]);
    }

    private function sheikhResource(Sheikh $sheikh): array
    {
        return [
            'id'             => $sheikh->id,
            'name'           => $sheikh->name,
            'name_ar'        => $sheikh->name_ar,
            'bio'            => $sheikh->bio,
            'image'          => $sheikh->image_url,
            'country'        => $sheikh->country,
            'sermons_count'  => $sheikh->sermons_count ?? 0,
            'lessons_count'  => $sheikh->lessons_count ?? 0,
        ];
    }
}
