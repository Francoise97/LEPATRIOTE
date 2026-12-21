<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $seoTitle = 'Publier une offre — '.config('site.name');
        $seoDescription = 'Publiez une offre d’emploi, une bourse ou un appel d’offres sur '.config('site.name').'.';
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
            --text: #2f3a33;
            --muted: #6b756f;
            --line: #e4e8e5;
            --bg: #fff;
            --alt: #f6f8f6;
            --paper: #fff;
            --white: #fff;
            --canvas: #f6f8f6;
            --navy: var(--ink);
            --navy-deep: var(--green-deep);
            --navy-soft: var(--green-dark);
            --gold: var(--green);
            --gold-soft: #3cb878;
            --serif: 'Merriweather', Georgia, 'Times New Roman', serif;
            --sans: 'Source Sans 3', Arial, sans-serif;
            --radius: 14px;
            --shadow-sm: 0 1px 2px rgba(16,32,24,.05), 0 10px 30px rgba(16,32,24,.07);
            --shadow-md: var(--shadow-sm);
            --shadow-lg: var(--shadow-sm);
            --ease: cubic-bezier(.22,.61,.36,1);
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--paper); color: var(--ink); font-family: var(--sans); }
        a { color: inherit; }
        .container { width: min(760px, calc(100% - 40px)); margin: 0 auto; }
        main { padding: 28px 0 52px; }
        .back-link { display: inline-block; margin-bottom: 20px; color: var(--navy); font-size: 12px; font-weight: 700; text-decoration: none; }
        .back-link:hover { color: var(--red); }
        .category-heading { margin-bottom: 26px; padding: 26px 30px; border-left: 4px solid var(--green); border-radius: 20px; background: rgba(255,255,255,.74); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); box-shadow: var(--sh, 0 10px 30px rgba(16,32,24,.07)); }
        .category-heading p { margin: 0 0 8px; color: var(--red); font-size: 10px; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
        .category-heading h1 { margin: 0; color: var(--navy); font: 700 clamp(30px, 5vw, 42px) var(--serif); letter-spacing: -.01em; }
        .category-heading p.desc { margin: 10px 0 0; color: var(--muted); font-size: 14px; line-height: 1.6; }
        .flash-ok { padding: 14px 18px; margin-bottom: 22px; border: 1px solid #bfe6cf; border-radius: 14px; background: var(--green-soft); color: var(--green-dark); font-size: 14px; font-weight: 600; }
        .offer-form { padding: 28px; border: 1px solid rgba(16,32,24,.07); border-radius: 20px; background: rgba(255,255,255,.74); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); box-shadow: var(--sh, 0 10px 30px rgba(16,32,24,.07)); }
        .field { margin-bottom: 18px; }
        .field label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 700; color: var(--ink); }
        .field label .req { color: var(--red); }
        .field input, .field select, .field textarea {
            width: 100%; padding: 11px 14px; border: 1.5px solid var(--line); border-radius: 12px;
            background: #fff; color: var(--ink); font: 400 14px var(--sans); transition: border-color .2s, box-shadow .2s;
        }
        .field input:focus, .field select:focus, .field textarea:focus { outline: none; border-color: var(--green); box-shadow: 0 0 0 3px var(--green-soft); }
        .field textarea { min-height: 160px; resize: vertical; line-height: 1.6; }
        .field .hint { margin-top: 5px; font-size: 12px; color: var(--muted); }
        .form-error { margin: 5px 0 0; color: var(--red); font-size: 12px; font-weight: 600; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0 18px; }
        .submit-row { display: flex; align-items: center; gap: 16px; margin-top: 8px; flex-wrap: wrap; }
        .submit-btn { display: inline-block; padding: 13px 30px; border: 0; border-radius: 999px; background: linear-gradient(135deg, var(--red), var(--red-dark)); color: #fff; font: 700 14px var(--sans); cursor: pointer; box-shadow: 0 8px 20px rgba(200,32,47,.3); transition: transform .2s, box-shadow .2s; }
        .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 26px rgba(200,32,47,.4); }
        .submit-note { color: var(--muted); font-size: 12px; }
        @media (max-width: 560px) {
            .form-grid { grid-template-columns: 1fr; }
            .offer-form { padding: 18px; }
            .container { width: calc(100% - 20px); max-width: 100%; }
            main { padding: 20px 0 40px; }
            .category-heading { padding: 16px; }
            .category-heading h1 { font-size: 26px; }
        }
        @media (max-width: 380px) {
            .category-heading h1 { font-size: 22px; }
            .submit-btn { width: 100%; text-align: center; }
        }
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
        @include('public.partials.header')

    <main class="container" id="contenu">
        <a href="{{ route('jobs.index') }}" class="back-link"><span class="material-icons" aria-hidden="true" style="font-size:16px;vertical-align:-3px;">arrow_back</span> Retour aux offres</a>
        <header class="category-heading">
            <p>Recrutement &amp; petites annonces</p>
            <h1>Publier une offre</h1>
            <p class="desc">Vous recrutez ou vous lancez un appel d’offres ? Décrivez votre offre ci-dessous : elle sera étudiée par la rédaction puis publiée sur Le Patriote.</p>
        </header>

        @if(session('success'))
            <p class="flash-ok" role="status">{{ session('success') }}</p>
        @endif

        <form class="offer-form" method="POST" action="{{ route('jobs.submit.store') }}">
            @csrf

            <div class="form-grid">
                <div class="field">
                    <label for="title">Titre de l’offre <span class="req">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" maxlength="200" required placeholder="Ex. : Comptable confirmé(e) — Cotonou">
                    @error('title')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="company">Organisation / Entreprise <span class="req">*</span></label>
                    <input type="text" id="company" name="company" value="{{ old('company') }}" maxlength="160" required placeholder="Nom de votre structure">
                    @error('company')<p class="form-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="form-grid">
                <div class="field">
                    <label for="job_type">Type d’offre <span class="req">*</span></label>
                    <select id="job_type" name="job_type" required>
                        <option value="">— Choisir —</option>
                        @foreach($types as $value => $label)
                            <option value="{{ $value }}" @selected(old('job_type') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('job_type')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="contract_type">Contrat / Modalité</label>
                    <input type="text" id="contract_type" name="contract_type" value="{{ old('contract_type') }}" maxlength="60" placeholder="CDI, CDD, Stage, Bourse…">
                    @error('contract_type')<p class="form-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="field">
                <label for="location">Lieu</label>
                <input type="text" id="location" name="location" value="{{ old('location') }}" maxlength="120" placeholder="Ville, pays">
                @error('location')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="field">
                <label for="description">Description de l’offre <span class="req">*</span></label>
                <textarea id="description" name="description" maxlength="20000" required placeholder="Missions, profil recherché, conditions, documents à fournir…">{{ old('description') }}</textarea>
                @error('description')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            <div class="form-grid">
                <div class="field">
                    <label for="contact_email">E-mail de contact <span class="req">*</span></label>
                    <input type="email" id="contact_email" name="contact_email" value="{{ old('contact_email') }}" maxlength="160" required placeholder="contact@organisation.com">
                    <p class="hint">Visible par la rédaction pour validation ; les candidats utilisent le lien de candidature.</p>
                    @error('contact_email')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="contact_url">Lien de candidature</label>
                    <input type="url" id="contact_url" name="contact_url" value="{{ old('contact_url') }}" maxlength="2048" placeholder="https://…">
                    @error('contact_url')<p class="form-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="field">
                <label for="deadline">Date limite de candidature</label>
                <input type="date" id="deadline" name="deadline" value="{{ old('deadline') }}" min="{{ now()->toDateString() }}">
                @error('deadline')<p class="form-error">{{ $message }}</p>@enderror
            </div>

            @if($recaptchaSiteKey)
                <div class="field">
                    <div class="g-recaptcha" data-sitekey="{{ $recaptchaSiteKey }}"></div>
                    @error('g-recaptcha-response')<p class="form-error">{{ $message }}</p>@enderror
                </div>
            @endif

            <div class="submit-row">
                <button type="submit" class="submit-btn">Envoyer à la rédaction</button>
                <span class="submit-note">Votre offre sera publiée après vérification. Comptez quelques jours ouvrés.</span>
            </div>
        </form>
    </main>

        @include('public.partials.footer')

@if($recaptchaSiteKey)
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endif
</body>
</html>
