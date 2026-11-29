<x-guest-layout>
    <div style="text-align:center;margin-bottom:18px;">
        <h2 style="margin:0 0 6px;font-size:22px;">Vérification en deux étapes</h2>
        <p style="margin:0;color:#6b756f;font-size:14px;">Saisissez le code à 6 chiffres de votre application d’authentification.</p>
    </div>

    <form method="POST" action="{{ route('two-factor.verify') }}">
        @csrf

        <div>
            <x-input-label for="code" :value="'Code de vérification'" />
            <x-text-input id="code" class="block mt-1 w-full text-center" type="text" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autofocus autocomplete="one-time-code" style="letter-spacing:8px;font-size:22px;" />
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

        <div style="margin-top:20px;">
            <x-primary-button style="width:100%;justify-content:center;">
                Vérifier
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
