<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const SUPPORTED_LOCALES = ['id', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $sessionLocale = $request->session()->get('locale');
        $fallback = config('app.locale', 'id');

        $locale = in_array($sessionLocale, self::SUPPORTED_LOCALES, true)
            ? $sessionLocale
            : (in_array($fallback, self::SUPPORTED_LOCALES, true) ? $fallback : 'id');

        App::setLocale($locale);

        return $next($request);
    }
}
