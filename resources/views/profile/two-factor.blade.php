<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Double authentification (2FA)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @if(session('status'))
                        <p role="status" style="color:#0a7a3f;margin-bottom:12px;">{{ session('status') }}</p>
                    @endif

                    @if(auth()->user()->two_factor_secret)
                        <p style="margin-top:0;">La double authentification est <strong>activée</strong> sur votre compte.</p>
                        <form method="POST" action="{{ route('two-factor.disable') }}" onsubmit="return confirm('Désactiver la double authentification ?');">
                            @csrf
                            <x-danger-button>{{ __('Désactiver la 2FA') }}</x-danger-button>
                        </form>
                    @elseif($secret)
                        <p style="margin-top:0;">1. Ajoutez ce secret dans votre application d’authentification (Google Authenticator, Authy, 1Password…) :</p>
                        <p style="font-family:monospace;font-size:18px;letter-spacing:2px;background:#f1f5f4;padding:12px 16px;border-radius:8px;word-break:break-all;">{{ $secret }}</p>
                        <p style="font-size:13px;color:#6b756f;">Ou saisissez manuellement l’URI suivante :</p>
                        <p style="font-family:monospace;font-size:12px;word-break:break-all;color:#6b756f;">{{ $provisioningUri }}</p>

                        <p>2. Entrez le code à 6 chiffres généré pour confirmer :</p>
                        <form method="POST" action="{{ route('two-factor.enable') }}">
                            @csrf
                            <x-input-label for="code" :value="'Code de vérification'" />
                            <x-text-input id="code" class="block mt-1 w-full" type="text" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autocomplete="one-time-code" />
                            <x-input-error :messages="$errors->get('code')" class="mt-2" />
                            <div style="margin-top:14px;">
                                <x-primary-button>{{ __('Activer la 2FA') }}</x-primary-button>
                            </div>
                        </form>
                    @else
                        <p style="margin-top:0;">La double authentification ajoute une étape de vérification : après votre mot de passe, un code à 6 chiffres généré par votre téléphone sera demandé pour accéder à l’administration.</p>
                        <form method="POST" action="{{ route('two-factor.generate') }}">
                            @csrf
                            <x-primary-button>{{ __('Configurer la 2FA') }}</x-primary-button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
