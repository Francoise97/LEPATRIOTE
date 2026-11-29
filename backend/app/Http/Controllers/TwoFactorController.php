<?php

namespace App\Http\Controllers;

use App\Support\Totp;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TwoFactorController extends Controller
{
    public function challenge(): View
    {
        return view('auth.two-factor');
    }

    public function verify(Request $request)
    {
        $request->validate(['code' => ['required', 'string']]);

        $user = $request->user();

        if (! $user->two_factor_secret || ! Totp::verify($user->two_factor_secret, $request->input('code'))) {
            return back()->withErrors(['code' => 'Code invalide. Vérifiez l’heure de votre appareil et réessayez.']);
        }

        $request->session()->put('2fa_verified_'.$user->id, true);

        return redirect()->intended(route('dashboard'));
    }

    public function setup(Request $request): View
    {
        $secret = $request->session()->get('2fa_pending_secret');

        return view('profile.two-factor', [
            'secret' => $secret,
            'provisioningUri' => $secret
                ? Totp::provisioningUri($secret, $request->user()->email)
                : null,
        ]);
    }

    public function generate(Request $request)
    {
        $request->session()->put('2fa_pending_secret', Totp::generateSecret());

        return redirect()->route('two-factor.setup');
    }

    public function enable(Request $request)
    {
        $request->validate(['code' => ['required', 'string']]);

        $secret = $request->session()->get('2fa_pending_secret');

        if (! $secret || ! Totp::verify($secret, $request->input('code'))) {
            return back()->withErrors(['code' => 'Code invalide. Assurez-vous d’utiliser le secret affiché.']);
        }

        $user = $request->user();
        $user->forceFill([
            'two_factor_secret' => $secret,
            'two_factor_confirmed_at' => now(),
        ])->save();

        $request->session()->forget('2fa_pending_secret');
        $request->session()->put('2fa_verified_'.$user->id, true);

        return redirect()->route('profile.edit')->with('status', 'two-factor-enabled');
    }

    public function disable(Request $request)
    {
        $user = $request->user();
        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        $request->session()->forget('2fa_verified_'.$user->id);
        $request->session()->forget('2fa_pending_secret');

        return redirect()->route('profile.edit')->with('status', 'two-factor-disabled');
    }
}
