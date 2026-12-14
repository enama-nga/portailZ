<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    // Verify email and password
    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $user = Auth::user();

        // Check if the user account is active
        if (! $user->active) {
            Auth::logout();

            return back()->withErrors([
                'email' => __('Your account is inactive. Please contact an administrator.'),
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        // Set application locale (1 = fr, 2 = en)
        $locale = $user->lang === User::LANG_EN ? 'en' : 'fr';
        session(['locale' => $locale]);
        app()->setLocale($locale);

        return redirect()->intended(route('home'));
    }

    return back()->withErrors([
        'email' => __('Invalid email or password.'),
    ])->onlyInput('email');
}
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
