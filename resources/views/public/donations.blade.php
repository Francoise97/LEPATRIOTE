<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $seoTitle = 'Dons — '.config('site.name');
        $seoDescription = 'Soutenez '.config('site.name').' par un don pour nous aider à continuer notre travail journalistique.';
    @endphp
    @include('public.partials.seo')
    <style>
        @include('public.partials.chrome-styles')
        :root {
            color-scheme: light;
            --green: #0a7a3f;
            --green-dark: #075c30;
            --green-soft: #eaf4ee;
            --green-deep: #0f2a1c;
            --red: #c8202f;
            --red-dark: #a21826;
            --ink: #16201a;
            --muted: #6b756f;
            --line: #e4e8e5;
            --paper: #fff;
            --navy: var(--ink);
            --navy-deep: var(--green-deep);
            --serif: 'Merriweather', Georgia, 'Times New Roman', serif;
            --sans: 'Source Sans 3', Arial, sans-serif;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--paper); color: var(--ink); font-family: var(--sans); }
        a { color: inherit; }
        .container { width: min(760px, calc(100% - 40px)); margin: 0 auto; }
        main { padding: 28px 0 52px; }
        .back-link { display: inline-block; margin-bottom: 20px; color: var(--navy); font-size: 12px; font-weight: 700; text-decoration: none; }
        .back-link:hover { color: var(--red); }
        .page-heading { margin-bottom: 26px; padding: 26px 30px; border-radius: 20px; background: rgba(255,255,255,.74); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); box-shadow: 0 10px 30px rgba(16,32,24,.07); }
        .page-heading p { margin: 0 0 8px; color: var(--red); font-size: 10px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
        .page-heading h1 { margin: 0; color: var(--navy); font: 700 clamp(30px, 5vw, 42px) var(--serif); }
        .page-heading p.desc { margin: 10px 0 0; color: var(--muted); font-size: 14px; line-height: 1.6; }
        .donation-form { background: white; padding: 32px; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--ink); }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 12px; border: 2px solid var(--line); border-radius: 8px; font-size: 16px; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: var(--green); }
        .form-group textarea { resize: vertical; min-height: 100px; }
        .amount-presets { display: flex; gap: 10px; margin-bottom: 12px; flex-wrap: wrap; }
        .amount-preset { padding: 10px 20px; border: 2px solid var(--line); border-radius: 8px; background: white; cursor: pointer; font-weight: 600; }
        .amount-preset:hover { border-color: var(--green); }
        .amount-preset.selected { border-color: var(--green); background: var(--green-soft); }
        .checkbox-group { display: flex; align-items: center; gap: 8px; }
        .checkbox-group input { width: auto; }
        .btn-submit { background: var(--green); color: white; padding: 14px 28px; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; width: 100%; }
        .btn-submit:hover { background: var(--green-dark); }
        .success-message { background: var(--green-soft); color: var(--green-dark); padding: 16px; border-radius: 8px; margin-bottom: 20px; }
        .error-message { background: #f8d7da; color: #721c24; padding: 16px; border-radius: 8px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <main>
            <a href="{{ url('/') }}" class="back-link">← Retour à l'accueil</a>

            <div class="page-heading">
                <p>Soutenir le journalisme</p>
                <h1>Faire un don</h1>
                <p class="desc">Votre soutien nous permet de continuer à couvrir l'actualité du Togo et de l'Afrique de manière indépendante.</p>
            </div>

            @if(session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="error-message">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('donations.store') }}" class="donation-form">
                @csrf

                <div class="form-group">
                    <label>Montant du don (FCFA) *</label>
                    <div class="amount-presets">
                        <button type="button" class="amount-preset" onclick="setAmount(1000)">1 000 FCFA</button>
                        <button type="button" class="amount-preset" onclick="setAmount(5000)">5 000 FCFA</button>
                        <button type="button" class="amount-preset" onclick="setAmount(10000)">10 000 FCFA</button>
                        <button type="button" class="amount-preset" onclick="setAmount(25000)">25 000 FCFA</button>
                        <button type="button" class="amount-preset" onclick="setAmount(50000)">50 000 FCFA</button>
                    </div>
                    <input type="number" id="amount" name="amount" required min="100" value="5000" placeholder="Montant minimum : 100 FCFA">
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" id="anonymous" name="is_anonymous" value="1" onchange="toggleIdentity()">
                        Rester anonyme
                    </label>
                </div>

                <div id="identity-fields">
                    <div class="form-group">
                        <label for="name">Nom (optionnel)</label>
                        <input type="text" id="name" name="name" placeholder="Votre nom">
                    </div>

                    <div class="form-group">
                        <label for="email">Email (optionnel)</label>
                        <input type="email" id="email" name="email" placeholder="votre@email.com">
                    </div>
                </div>

                <div class="form-group">
                    <label for="message">Message (optionnel)</label>
                    <textarea id="message" name="message" placeholder="Un petit mot pour nous..."></textarea>
                </div>

                <button type="submit" class="btn-submit">Valider mon don</button>
            </form>
        </main>
    </div>

    <script>
        function setAmount(amount) {
            document.getElementById('amount').value = amount;
            document.querySelectorAll('.amount-preset').forEach(btn => btn.classList.remove('selected'));
            event.target.classList.add('selected');
        }

        function toggleIdentity() {
            const isAnonymous = document.getElementById('anonymous').checked;
            const identityFields = document.getElementById('identity-fields');
            identityFields.style.display = isAnonymous ? 'none' : 'block';
        }
    </script>
</body>
</html>
