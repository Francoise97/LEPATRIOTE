<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <h3 style="margin-top:0;">{{ __('Double authentification') }}</h3>
                    <p style="color:#6b756f;font-size:14px;">
                        {{ auth()->user()->two_factor_secret ? __('Activée — un code de votre application est demandé pour l’administration.') : __('Désactivée — recommandé pour les comptes admin et éditeur.') }}
                    </p>
                    <a href="{{ route('two-factor.setup') }}" style="color:#0a7a3f;font-weight:600;">
                        {{ auth()->user()->two_factor_secret ? __('Gérer la 2FA') : __('Configurer la 2FA') }}
                    </a>
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
