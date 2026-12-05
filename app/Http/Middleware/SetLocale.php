<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applies the storefront language preference (id | en) persisted in session/cookie.
 */
class SetLocale
{
    public const COOKIE_NAME = 'soulensis_locale';

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale')
            ?: $request->cookie(self::COOKIE_NAME)
            ?: config('app.locale', 'id');

        if (! in_array($locale, ['id', 'en'], true)) {
            $locale = 'id';
        }

        App::setLocale($locale);

        return $next($request);
    }
}
