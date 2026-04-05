<?php

namespace App\Http\Controllers\Api;

use App\Models\AdhkarCategory;
use Illuminate\Http\Request;

class AdhkarController extends BaseApiController
{
    /** GET /api/adhkar/categories — كل التصنيفات */
    public function categories()
    {
        $categories = AdhkarCategory::active()
            ->withCount('adhkars')
            ->get()
            ->map(fn($c) => [
                'id'          => $c->id,
                'name'        => $c->name,
                'name_ar'     => $c->name_ar,
                'icon'        => $c->icon,
                'color'       => $c->color,
                'adhkars_count' => $c->adhkars_count,
            ]);

        return $this->success($categories);
    }

    /** GET /api/adhkar/categories/{id} — أذكار تصنيف معين */
    public function byCategory(int $id)
    {
        $category = AdhkarCategory::with(['adhkars' => fn($q) => $q->ordered()])
            ->where('is_active', true)
            ->findOrFail($id);

        return $this->success([
            'id'      => $category->id,
            'name'    => $category->name,
            'name_ar' => $category->name_ar,
            'icon'    => $category->icon,
            'color'   => $category->color,
            'adhkars' => $category->adhkars->map(fn($d) => [
                'id'              => $d->id,
                'text'            => $d->text,
                'transliteration' => $d->transliteration,
                'translation'     => $d->translation,
                'virtue'          => $d->virtue,
                'source'          => $d->source,
                'repeat_count'    => $d->repeat_count,
                'audio_url'       => $d->audio_url,
            ]),
        ]);
    }
}
