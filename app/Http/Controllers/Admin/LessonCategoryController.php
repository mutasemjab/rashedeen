<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LessonCategory;
use Illuminate\Http\Request;

class LessonCategoryController extends Controller
{
    public function index()
    {
        $data = LessonCategory::orderBy('sort_order')->get();
        return view('admin.lesson_categories.index', compact('data'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('lesson-add'), 403);

        $request->validate([
            'name'       => 'required|string|max:255',
            'name_ar'    => 'required|string|max:255',
            'icon'       => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        LessonCategory::create([
            'name'       => $request->name,
            'name_ar'    => $request->name_ar,
            'icon'       => $request->icon,
            'sort_order' => $request->sort_order ?? 0,
            'is_active'  => $request->has('is_active'),
        ]);

        return redirect()->route('admin.lesson-categories.index')->with('success', __('messages.created_successfully'));
    }

    public function update(Request $request, LessonCategory $lessonCategory)
    {
        abort_unless(auth()->user()->can('lesson-edit'), 403);

        $request->validate([
            'name'       => 'required|string|max:255',
            'name_ar'    => 'required|string|max:255',
            'icon'       => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $lessonCategory->update([
            'name'       => $request->name,
            'name_ar'    => $request->name_ar,
            'icon'       => $request->icon,
            'sort_order' => $request->sort_order ?? 0,
            'is_active'  => $request->has('is_active'),
        ]);

        return redirect()->route('admin.lesson-categories.index')->with('success', __('messages.updated_successfully'));
    }

    public function destroy(LessonCategory $lessonCategory)
    {
        abort_unless(auth()->user()->can('lesson-delete'), 403);
        $lessonCategory->delete();

        return redirect()->route('admin.lesson-categories.index')->with('success', __('messages.deleted_successfully'));
    }
}
