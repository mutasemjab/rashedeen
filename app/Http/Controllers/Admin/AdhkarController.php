<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Adhkar;
use App\Models\AdhkarCategory;
use Illuminate\Http\Request;

class AdhkarController extends Controller
{
    public function index(Request $request)
    {
        $search     = $request->input('search');
        $categoryId = $request->input('category_id');

        $data = Adhkar::with('category')
            ->when($search, fn($q) => $q->where('text', 'like', "%{$search}%"))
            ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
            ->orderBy('category_id')->orderBy('sort_order')
            ->paginate(PAGINATION_COUNT);

        $categories = AdhkarCategory::orderBy('sort_order')->get();

        return view('admin.adhkars.index', compact('data', 'search', 'categories', 'categoryId'));
    }

    public function create()
    {
        abort_unless(auth()->user()->can('adhkar-add'), 403);
        $categories = AdhkarCategory::active()->get();
        return view('admin.adhkars.create', compact('categories'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('adhkar-add'), 403);

        $validated = $request->validate([
            'category_id'     => 'required|exists:adhkar_categories,id',
            'text'            => 'required|string',
            'transliteration' => 'nullable|string',
            'translation'     => 'nullable|string',
            'virtue'          => 'nullable|string',
            'source'          => 'nullable|string|max:255',
            'repeat_count'    => 'required|integer|min:1',
            'audio_url'       => 'nullable|url|max:500',
            'sort_order'      => 'nullable|integer|min:0',
        ]);

        Adhkar::create($validated);

        return redirect()->route('admin.adhkars.index')->with('success', __('messages.created_successfully'));
    }

    public function edit(Adhkar $adhkar)
    {
        abort_unless(auth()->user()->can('adhkar-edit'), 403);
        $categories = AdhkarCategory::active()->get();
        return view('admin.adhkars.edit', compact('adhkar', 'categories'));
    }

    public function update(Request $request, Adhkar $adhkar)
    {
        abort_unless(auth()->user()->can('adhkar-edit'), 403);

        $validated = $request->validate([
            'category_id'     => 'required|exists:adhkar_categories,id',
            'text'            => 'required|string',
            'transliteration' => 'nullable|string',
            'translation'     => 'nullable|string',
            'virtue'          => 'nullable|string',
            'source'          => 'nullable|string|max:255',
            'repeat_count'    => 'required|integer|min:1',
            'audio_url'       => 'nullable|url|max:500',
            'sort_order'      => 'nullable|integer|min:0',
        ]);

        $adhkar->update($validated);

        return redirect()->route('admin.adhkars.index')->with('success', __('messages.updated_successfully'));
    }

    public function destroy(Adhkar $adhkar)
    {
        abort_unless(auth()->user()->can('adhkar-delete'), 403);
        $adhkar->delete();

        return redirect()->route('admin.adhkars.index')->with('success', __('messages.deleted_successfully'));
    }
}
