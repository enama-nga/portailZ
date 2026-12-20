<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.preferences', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'lang' => ['required', 'integer', Rule::in([User::LANG_FR, User::LANG_EN])],
        ]);

        $user->update($validated);

        // Applique immédiatement la langue choisie dans la session
        $locale = (int) $validated['lang'] === User::LANG_EN ? 'en' : 'fr';
        session(['lang' => (int) $validated['lang'], 'locale' => $locale]);
        app()->setLocale($locale);

        return back()->with('success', __('profile.messages.updated', [], $locale));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.current_password' => __('profile.messages.current_password_incorrect'),
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', __('profile.messages.password_updated'));
    }
}
