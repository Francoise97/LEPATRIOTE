<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $seoTitle = 'Contact — '.config('site.name');
        $seoDescription = 'Contactez la rédaction de '.config('site.name').' : actualités, corrections, partenariats, publicité.';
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
        .flash-ok { padding: 14px 18px; margin-bottom: 22px; border: 1px solid #bfe6cf; border-radius: 14px; background: var(--green-soft); color: var(--green-dark); font-size: 14px; font-weight: 600; }
        .contact-grid { display: grid; grid-template-columns: 1fr 1.4fr; gap: 22px; align-items: start; }
        .info-card, .contact-form { padding: 26px; border: 1px solid rgba(16,32,24,.07); border-radius: 20px; background: rgba(255,255,255,.74); -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); box-shadow: 0 10px 30px rgba(16,32,24,.07); }
        .info-card h2 { margin: 0 0 14px; color: var(--navy); font: 700 19px var(--serif); }
        .info-card p, .info-card li { color: #3a453e; font-size: 14px; line-height: 1.7; }
        .info-card ul { margin: 0; padding-left: 18px; }
        .info-card a { color: var(--green); font-weight: 600; }
        .map-frame { display: block; width: 100%; height: 260px; margin-top: 18px; border: 0; border-radius: 14px; }
        .map-title { margin: 18px 0 0; color: var(--navy); font: 700 15px var(--serif); }
        .field { margin-bottom: 16px; }
        .field label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 700; }
        .field label .req { color: var(--red); }
        .field input, .field select, .field textarea { width: 100%; padding: 11px 14px; border: 1.5px solid var(--line); border-radius: 12px; background: #fff; font: 400 14px var(--sans); transition: border-color .2s, box-shadow .2s; }
        .field input:focus, .field select:focus, .field textarea:focus { outline: none; border-color: var(--green); box-shadow: 0 0 0 3px var(--green-soft); }
        .field textarea { min-height: 150px; resize: vertical; line-height: 1.6; }
        .form-error { margin: 5px 0 0; color: var(--red); font-size: 12px; font-weight: 600; }
        .submit-btn { display: inline-block; padding: 13px 30px; border: 0; border-radius: 999px; background: linear-gradient(135deg, var(--red), var(--red-dark)); color: #fff; font: 700 14px var(--sans); cursor: pointer; box-shadow: 0 8px 20px rgba(200,32,47,.3); transition: transform .2s, box-shadow .2s; }
        .submit-btn:hover { transform: translateY(-2px); }
        @media (max-width: 700px) {
            .contact-grid { grid-template-columns: 1fr; }
            .container { width: calc(100% - 20px); max-width: 100%; }
            main { padding: 20px 0 40px; }
            .page-heading, .info-card, .contact-form { padding: 18px; }
            .page-heading h1 { font-size: 28px; word-wrap: break-word; overflow-wrap: break-word; }
            .map-frame { height: 200px; }
        }
        @media (max-width: 480px) {
            .page-heading h1 { font-size: 24px; }
            .info-card h2 { font-size: 16px; }
            .field input, .field select, .field textarea { padding: 10px 12px; }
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
        <a href="{{ route('home') }}" class="back-link"><span class="material-icons" aria-hidden="true" style="font-size:16px;vertical-align:-3px;">arrow_back</span> Retour à l’accueil</a>
        <header class="page-heading">
            <p>Nous écrire</p>
            <h1>Contact</h1>
            <p class="desc">Une question, une correction, un partenariat ou une publicité ? La rédaction vous lit.</p>
        </header>

        @if(session('success'))
            <p class="flash-ok" role="status">{{ session('success') }}</p>
        @endif

        <div class="contact-grid">
            <aside class="info-card">
                <h2>La rédaction</h2>
                @if($contactInfo['address'] || $contactInfo['phone'] || $contactInfo['email'] || $contactInfo['hours'])
                    <ul>
                        @if($contactInfo['address'])
                            <li>
                                <strong>Adresse :</strong> {{ $contactInfo['address'] }}
                                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($contactInfo['address']) }}" target="_blank" rel="noopener" style="font-size:12px;">Itinéraire ↗</a>
                            </li>
                        @endif
                        @if($contactInfo['phone'])
                            <li><strong>Téléphone :</strong> <a href="tel:{{ preg_replace('/[^+\d]/', '', $contactInfo['phone']) }}">{{ $contactInfo['phone'] }}</a></li>
                        @endif
                        @if($contactInfo['email'])
                            <li><strong>E-mail :</strong> <a href="mailto:{{ $contactInfo['email'] }}">{{ $contactInfo['email'] }}</a></li>
                        @endif
                        @if($contactInfo['hours'])
                            <li><strong>Horaires :</strong> {{ $contactInfo['hours'] }}</li>
                        @endif
                    </ul>
                @endif
                <ul>
                    <li><strong>Actualités &amp; corrections :</strong> via le formulaire ci-contre, en précisant l’article concerné.</li>
                    <li><strong>Droit de réponse :</strong> disponible pour toute personne citée dans un article.</li>
                    <li><strong>Offres d’emploi :</strong> utilisez le <a href="{{ route('jobs.submit') }}">formulaire dédié</a>.</li>
                    <li><strong>Publicité :</strong> nos espaces sont gérés par la régie — indiquez « Publicité » dans le sujet.</li>
                </ul>
                @if($contactInfo['address'])
                    <h2 class="map-title">Nous trouver</h2>
                    <iframe class="map-frame" src="https://maps.google.com/maps?q={{ urlencode($contactInfo['address']) }}&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Carte — {{ $contactInfo['address'] }}" allowfullscreen></iframe>
                @endif
            </aside>

            <form class="contact-form" method="POST" action="{{ route('contact.store') }}">
                @csrf
                <div class="field">
                    <label for="name">Votre nom <span class="req">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="120" required>
                    @error('name')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="email">Votre e-mail <span class="req">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="160" required>
                    @error('email')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="type">Type de message <span class="req">*</span></label>
                    <select id="type" name="type" required>
                        <option value="contact" {{ (old('type') ?? $type) == 'contact' ? 'selected' : '' }}>Message à la rédaction</option>
                        <option value="bug_report" {{ (old('type') ?? $type) == 'bug_report' ? 'selected' : '' }}>Signaler un bug ou un problème</option>
                    </select>
                    @error('type')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="subject">Sujet <span class="req">*</span></label>
                    <input type="text" id="subject" name="subject" value="{{ old('subject') }}" maxlength="160" required>
                    @error('subject')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="message">Message <span class="req">*</span></label>
                    <textarea id="message" name="message" maxlength="5000" required placeholder="Décrivez votre problème, la page concernée et les étapes pour reproduire...">{{ old('message') }}</textarea>
                    @error('message')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                @if($recaptchaSiteKey)
                    <div class="field">
                        <div class="g-recaptcha" data-sitekey="{{ $recaptchaSiteKey }}"></div>
                        @error('g-recaptcha-response')<p class="form-error">{{ $message }}</p>@enderror
                    </div>
                @endif
                <button type="submit" class="submit-btn">Envoyer le message</button>
            </form>
        </div>
    </main>

        @include('public.partials.footer')

@if($recaptchaSiteKey)
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endif
</body>
</html>
