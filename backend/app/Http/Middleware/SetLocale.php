<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const LOCALES = ['fr', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->query('lang');

        if ($locale && in_array($locale, self::LOCALES, true)) {
            $request->session()->put('locale', $locale);
        } else {
            $locale = $request->session()->get('locale', 'fr');
        }

        if (! in_array($locale, self::LOCALES, true)) {
            $locale = 'fr';
        }

        app()->setLocale($locale);
        view()->share('ui', config("ui.{$locale}", config('ui.fr')));
        view()->share('locale', $locale);

        return $next($request);
    }
}
