<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount(['posts', 'comments', 'likes'])
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->loadCount(['posts', 'comments', 'likes'])
            ->load(['posts' => fn ($query) => $query->latest()->take(5)]);

        return view('admin.users.show', compact('user'));
    }

    public function create()
    {
        abort(404);
    }

    public function store()
    {
        abort(404);
    }

    public function edit()
    {
        abort(404);
    }

    public function update()
    {
        abort(404);
    }

    public function destroy(User $user)
    {
        abort_if($user->isAdmin(), 403, 'Admin users cannot be deleted from this screen.');

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User removed.');
    }
}
