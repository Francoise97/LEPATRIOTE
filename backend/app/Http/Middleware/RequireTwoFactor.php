<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireTwoFactor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->two_factor_secret && ! $request->session()->get('2fa_verified_'.$user->id)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Vérification en deux étapes requise.'], 403);
            }

            return redirect()->route('two-factor.challenge');
        }

        return $next($request);
    }
}
