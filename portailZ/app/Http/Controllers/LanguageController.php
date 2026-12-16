<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switch(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'lang' => ['required', 'integer', 'in:1,2'],
        ]);

        $langId = (int) $validated['lang'];

        if (Auth::check()) {
            Auth::user()->update(['lang' => $langId]);
        }

        Session::put('lang', $langId);
        App::setLocale($langId === 2 ? 'en' : 'fr');

        return back();
    }
}
