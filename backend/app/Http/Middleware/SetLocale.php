<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Priorité : URL query param > Cookie > Browser > Default
        $locale = $request->query('lang')
            ?? $request->cookie('locale')
            ?? $request->getPreferredLanguage(['fr', 'en'])
            ?? config('app.locale');

        // S'assurer que la langue est valide
        if (!in_array($locale, ['fr', 'en'])) {
            $locale = config('app.locale', 'fr');
        }

        App::setLocale($locale);

        // Stocker dans un cookie pour les futures requêtes (1 an)
        if (!$request->hasCookie('locale') || $request->cookie('locale') !== $locale) {
            Cookie::queue('locale', $locale, 525600); // 1 an en minutes
        }

        return $next($request);
    }
}
