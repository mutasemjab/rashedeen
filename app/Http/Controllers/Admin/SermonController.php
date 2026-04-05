<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sermon;
use App\Models\Sheikh;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SermonController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $data = Sermon::with('sheikh')
            ->when($search, fn($q) => $q->where('title', 'like', "%{$search}%"))
            ->latest()
            ->paginate(PAGINATION_COUNT);

        return view('admin.sermons.index', compact('data', 'search'));
    }

    public function create()
    {
        abort_unless(auth()->user()->can('sermon-add'), 403);
        $sheikhs = Sheikh::active()->get();
        return view('admin.sermons.create', compact('sheikhs'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('sermon-add'), 403);

        $validated = $request->validate([
            'sheikh_id'        => 'nullable|exists:sheikhs,id',
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'video_url'        => 'required|url|max:500',
            'sermon_date'      => 'nullable|date',
            'duration_seconds' => 'nullable|integer|min:0',
            'is_published'     => 'nullable|boolean',
            'thumbnail'        => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('sermons', 'public');
        }
        $validated['is_published'] = $request->has('is_published');

        Sermon::create($validated);

        return redirect()->route('admin.sermons.index')->with('success', __('messages.created_successfully'));
    }

    public function edit(Sermon $sermon)
    {
        abort_unless(auth()->user()->can('sermon-edit'), 403);
        $sheikhs = Sheikh::active()->get();
        return view('admin.sermons.edit', compact('sermon', 'sheikhs'));
    }

    public function update(Request $request, Sermon $sermon)
    {
        abort_unless(auth()->user()->can('sermon-edit'), 403);

        $validated = $request->validate([
            'sheikh_id'        => 'nullable|exists:sheikhs,id',
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'video_url'        => 'required|url|max:500',
            'sermon_date'      => 'nullable|date',
            'duration_seconds' => 'nullable|integer|min:0',
            'is_published'     => 'nullable|boolean',
            'thumbnail'        => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($sermon->thumbnail) Storage::disk('public')->delete($sermon->thumbnail);
            $validated['thumbnail'] = $request->file('thumbnail')->store('sermons', 'public');
        }
        $validated['is_published'] = $request->has('is_published');

        $sermon->update($validated);

        return redirect()->route('admin.sermons.index')->with('success', __('messages.updated_successfully'));
    }

    public function destroy(Sermon $sermon)
    {
        abort_unless(auth()->user()->can('sermon-delete'), 403);
        if ($sermon->thumbnail) Storage::disk('public')->delete($sermon->thumbnail);
        $sermon->delete();

        return redirect()->route('admin.sermons.index')->with('success', __('messages.deleted_successfully'));
    }
}
