<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        $this->ensureRegistrationIsAllowed();

        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureRegistrationIsAllowed();

        $user = User::create($request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]));

        Auth::login($user);
        $request->session()->regenerate();

        return to_route('dashboard');
    }

    private function ensureRegistrationIsAllowed(): void
    {
        abort_unless(config('domains.allow_registration'), 404);
    }
}
