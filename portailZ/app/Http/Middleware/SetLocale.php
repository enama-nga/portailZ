<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $map = [
            1 => 'fr',
            2 => 'en',
        ];

        if (Auth::check() && isset($map[(int) Auth::user()->lang])) {
            $locale = $map[(int) Auth::user()->lang];
        } else {
            $sessionLang = (int) Session::get('lang', 1);
            $locale = $map[$sessionLang] ?? config('app.locale', 'fr');
        }

        App::setLocale($locale);

        return $next($request);
    }
}
