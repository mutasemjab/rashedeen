<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sheikh;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SheikhController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $data = Sheikh::when($search, fn($q) => $q->where('name_ar', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%"))
            ->orderBy('sort_order')
            ->paginate(PAGINATION_COUNT);

        return view('admin.sheikhs.index', compact('data', 'search'));
    }

    public function create()
    {
        abort_unless(auth()->user()->can('sheikh-add'), 403);
        return view('admin.sheikhs.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('sheikh-add'), 403);

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'name_ar'    => 'required|string|max:255',
            'bio'        => 'nullable|string',
            'country'    => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable|boolean',
            'image'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('sheikhs', 'public');
        }
        $validated['is_active'] = $request->has('is_active');

        Sheikh::create($validated);

        return redirect()->route('admin.sheikhs.index')->with('success', __('messages.created_successfully'));
    }

    public function edit(Sheikh $sheikh)
    {
        abort_unless(auth()->user()->can('sheikh-edit'), 403);
        return view('admin.sheikhs.edit', compact('sheikh'));
    }

    public function update(Request $request, Sheikh $sheikh)
    {
        abort_unless(auth()->user()->can('sheikh-edit'), 403);

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'name_ar'    => 'required|string|max:255',
            'bio'        => 'nullable|string',
            'country'    => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable|boolean',
            'image'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($sheikh->image) Storage::disk('public')->delete($sheikh->image);
            $validated['image'] = $request->file('image')->store('sheikhs', 'public');
        }
        $validated['is_active'] = $request->has('is_active');

        $sheikh->update($validated);

        return redirect()->route('admin.sheikhs.index')->with('success', __('messages.updated_successfully'));
    }

    public function destroy(Sheikh $sheikh)
    {
        abort_unless(auth()->user()->can('sheikh-delete'), 403);
        if ($sheikh->image) Storage::disk('public')->delete($sheikh->image);
        $sheikh->delete();

        return redirect()->route('admin.sheikhs.index')->with('success', __('messages.deleted_successfully'));
    }
}
