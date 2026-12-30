<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = $this->filter($request, 'search');

        $users = User::query()
            ->when($search, fn ($query) => $query->whereAny(['name', 'email'], 'like', "%{$search}%"))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('users.index', compact('users', 'search'));
    }

    public function create(): View
    {
        return view('users.create', ['user' => new User]);
    }

    public function store(SaveUserRequest $request): RedirectResponse
    {
        $request->fillUser(new User)->save();

        return to_route('users.index')->with('success', __('User saved.'));
    }

    public function edit(User $user): View
    {
        return view('users.edit', ['user' => $user]);
    }

    public function update(SaveUserRequest $request, User $user): RedirectResponse
    {
        $request->fillUser($user)->save();

        return to_route('users.index')->with('success', __('User saved.'));
    }

    /** An administrator always remains, because nobody deletes their own account. */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 403);

        $user->delete();

        return to_route('users.index')->with('success', __('User deleted.'));
    }
}
