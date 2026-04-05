<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdhkarCategory;
use Illuminate\Http\Request;

class AdhkarCategoryController extends Controller
{
    public function index()
    {
        $data = AdhkarCategory::orderBy('sort_order')->get();
        return view('admin.adhkar_categories.index', compact('data'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('adhkar-add'), 403);

        $request->validate([
            'name'       => 'required|string|max:255',
            'name_ar'    => 'required|string|max:255',
            'icon'       => 'nullable|string|max:100',
            'color'      => 'nullable|string|max:7',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        AdhkarCategory::create([
            'name'       => $request->name,
            'name_ar'    => $request->name_ar,
            'icon'       => $request->icon,
            'color'      => $request->color,
            'sort_order' => $request->sort_order ?? 0,
            'is_active'  => $request->has('is_active'),
        ]);

        return redirect()->route('admin.adhkar-categories.index')->with('success', __('messages.created_successfully'));
    }

    public function update(Request $request, AdhkarCategory $adhkarCategory)
    {
        abort_unless(auth()->user()->can('adhkar-edit'), 403);

        $request->validate([
            'name'       => 'required|string|max:255',
            'name_ar'    => 'required|string|max:255',
            'icon'       => 'nullable|string|max:100',
            'color'      => 'nullable|string|max:7',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $adhkarCategory->update([
            'name'       => $request->name,
            'name_ar'    => $request->name_ar,
            'icon'       => $request->icon,
            'color'      => $request->color,
            'sort_order' => $request->sort_order ?? 0,
            'is_active'  => $request->has('is_active'),
        ]);

        return redirect()->route('admin.adhkar-categories.index')->with('success', __('messages.updated_successfully'));
    }

    public function destroy(AdhkarCategory $adhkarCategory)
    {
        abort_unless(auth()->user()->can('adhkar-delete'), 403);
        $adhkarCategory->delete();

        return redirect()->route('admin.adhkar-categories.index')->with('success', __('messages.deleted_successfully'));
    }
}
