<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration form.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Register a new user.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],
            'username' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('users', 'username'),
            ],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ]);

        $username = $validated['username'] ?? null;

        if (blank($username)) {
            $base = Str::lower(
                Str::slug($validated['name'], '')
            );

            $base = substr($base, 0, 35);

            if ($base === '') {
                $base = 'user';
            }

            do {
                $username = $base . Str::lower(
                    Str::random(8)
                );
            } while (
                User::where('username', $username)->exists()
            );
        }

        $user = User::create([
            'username' => $username,
            'full_name' => $validated['name'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make(
                $validated['password']
            ),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(
            route('dashboard', absolute: false)
        );
    }
}
