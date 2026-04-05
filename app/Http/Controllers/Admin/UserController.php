<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $data = User::when($search, fn($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"))
            ->latest()
            ->paginate(PAGINATION_COUNT);

        return view('admin.users.index', compact('data', 'search'));
    }

    public function create()
    {
        abort_unless(auth()->user()->can('user-add'), 403);
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('user-add'), 403);

        $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'required|string|unique:users,phone',
            'email'    => 'nullable|email|unique:users,email',
            'password' => 'required|string|min:6',
            'country'  => 'nullable|string|max:100',
            'city'     => 'nullable|string|max:100',
            'address'  => 'nullable|string|max:500',
            'status'   => 'nullable|in:active,banned',
            'avatar'   => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'phone', 'email', 'country', 'city', 'address']);
        $data['password'] = Hash::make($request->password);
        $data['status']   = $request->status ?? 'active';

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        User::create($data);

        return redirect()->route('users.index')->with('success', __('messages.created_successfully'));
    }

    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        abort_unless(auth()->user()->can('user-edit'), 403);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        abort_unless(auth()->user()->can('user-edit'), 403);

        $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'required|string|unique:users,phone,' . $user->id,
            'email'   => 'nullable|email|unique:users,email,' . $user->id,
            'country' => 'nullable|string|max:100',
            'city'    => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'status'  => 'nullable|in:active,banned',
            'avatar'  => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'phone', 'email', 'country', 'city', 'address']);
        $data['status'] = $request->status ?? 'active';

        if ($request->hasFile('avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', __('messages.updated_successfully'));
    }

    public function destroy(User $user)
    {
        abort_unless(auth()->user()->can('user-delete'), 403);
        if ($user->avatar) Storage::disk('public')->delete($user->avatar);
        $user->delete();

        return redirect()->route('users.index')->with('success', __('messages.deleted_successfully'));
    }
}
