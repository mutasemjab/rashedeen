<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\LessonCategory;
use App\Models\Sheikh;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
    public function index(Request $request)
    {
        $search     = $request->input('search');
        $sheikhId   = $request->input('sheikh_id');
        $categoryId = $request->input('category_id');

        $data = Lesson::with(['sheikh', 'category'])
            ->when($search, fn($q) => $q->where('title', 'like', "%{$search}%"))
            ->when($sheikhId, fn($q) => $q->where('sheikh_id', $sheikhId))
            ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
            ->latest()
            ->paginate(PAGINATION_COUNT);

        $sheikhs    = Sheikh::active()->get();
        $categories = LessonCategory::active()->get();

        return view('admin.lessons.index', compact('data', 'search', 'sheikhs', 'categories', 'sheikhId', 'categoryId'));
    }

    public function create()
    {
        abort_unless(auth()->user()->can('lesson-add'), 403);
        $sheikhs    = Sheikh::active()->get();
        $categories = LessonCategory::active()->get();
        return view('admin.lessons.create', compact('sheikhs', 'categories'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('lesson-add'), 403);

        $validated = $request->validate([
            'sheikh_id'        => 'nullable|exists:sheikhs,id',
            'category_id'      => 'nullable|exists:lesson_categories,id',
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'video_url'        => 'required|url|max:500',
            'series_name'      => 'nullable|string|max:255',
            'episode_number'   => 'nullable|integer|min:1',
            'duration_seconds' => 'nullable|integer|min:0',
            'is_published'     => 'nullable|boolean',
            'thumbnail'        => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('lessons', 'public');
        }
        $validated['is_published'] = $request->has('is_published');

        Lesson::create($validated);

        return redirect()->route('admin.lessons.index')->with('success', __('messages.created_successfully'));
    }

    public function edit(Lesson $lesson)
    {
        abort_unless(auth()->user()->can('lesson-edit'), 403);
        $sheikhs    = Sheikh::active()->get();
        $categories = LessonCategory::active()->get();
        return view('admin.lessons.edit', compact('lesson', 'sheikhs', 'categories'));
    }

    public function update(Request $request, Lesson $lesson)
    {
        abort_unless(auth()->user()->can('lesson-edit'), 403);

        $validated = $request->validate([
            'sheikh_id'        => 'nullable|exists:sheikhs,id',
            'category_id'      => 'nullable|exists:lesson_categories,id',
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'video_url'        => 'required|url|max:500',
            'series_name'      => 'nullable|string|max:255',
            'episode_number'   => 'nullable|integer|min:1',
            'duration_seconds' => 'nullable|integer|min:0',
            'is_published'     => 'nullable|boolean',
            'thumbnail'        => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($lesson->thumbnail) Storage::disk('public')->delete($lesson->thumbnail);
            $validated['thumbnail'] = $request->file('thumbnail')->store('lessons', 'public');
        }
        $validated['is_published'] = $request->has('is_published');

        $lesson->update($validated);

        return redirect()->route('admin.lessons.index')->with('success', __('messages.updated_successfully'));
    }

    public function destroy(Lesson $lesson)
    {
        abort_unless(auth()->user()->can('lesson-delete'), 403);
        if ($lesson->thumbnail) Storage::disk('public')->delete($lesson->thumbnail);
        $lesson->delete();

        return redirect()->route('admin.lessons.index')->with('success', __('messages.deleted_successfully'));
    }
}
