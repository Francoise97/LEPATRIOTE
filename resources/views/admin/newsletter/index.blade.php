@extends('admin.layout')

@section('content')
<h1>Newsletter</h1>
<p style="color: #6b756f; margin-top: -12px;;">{{ $subscribersCount }} abonné(s) confirmé(s)@if($pendingCount) — {{ $pendingCount }} en attente de confirmation @endif
    <a href="{{ route('admin.newsletter.export') }}" style="margin-left:14px;color:#0a7a3f;font-weight:600;">Exporter CSV</a>
</p>

@if(session('success'))
    <p style="padding: 14px 18px; border: 1px solid #bfe6cf; border-radius: 12px; background: #eaf4ee; color: #075c30; font-weight: 600;">{{ session('success') }}</p>
@endif

<div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 24px; align-items: start;">
    <section style="background: white; border: 1px solid #e4e8e5; border-radius: 14px; padding: 24px;">
        <h2 style="margin: 0 0 6px; font-size: 17px;">Envoyer une newsletter</h2>

        <div style="margin-bottom: 18px; padding: 14px; border: 1px dashed #cfe0d4; border-radius: 10px; background: #f6faf7;">
            <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                <input type="text" id="ai-topic" maxlength="200" placeholder="Sujet ou angle : ex. « Les titres du week-end », « Économie : le Togo attire les investisseurs »"
                       style="flex:1;min-width:240px;padding:10px 12px;border:1px solid #d4d0c8;border-radius:8px;">
                <button type="button" id="ai-draft-btn"
                        style="background:#16201a;color:#fff;border:0;padding:10px 18px;border-radius:8px;font-weight:700;cursor:pointer;white-space:nowrap;">
                    ✨ Générer avec l’IA
                </button>
            </div>
            <p id="ai-status" style="display:none;margin:8px 0 0;font-size:12px;color:#6b756f;"></p>
            <p style="margin:6px 0 0;font-size:11px;color:#9aa39c;">L’IA rédige à partir des articles récents — vous relisez et modifiez avant l’envoi. Clé à configurer dans <a href="{{ route('admin.integrations.edit') }}">Intégrations &amp; API</a>.</p>
        </div>

        <form method="POST" action="{{ route('admin.newsletter.send') }}">
            @csrf
            <div style="margin-bottom: 16px;">
                <label for="subject" style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px;">Objet</label>
                <input type="text" id="subject" name="subject" value="{{ old('subject') }}" maxlength="160" required
                       style="width: 100%; padding: 10px 12px; border: 1px solid #d4d0c8; border-radius: 8px;">
                @error('subject')<p style="color: #c8202f; font-size: 12px; margin-top: 4px;">{{ $message }}</p>@enderror
            </div>
            <div style="margin-bottom: 16px;">
                <label for="body" style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px;">Message</label>
                <textarea id="body" name="body" rows="10" required
                          style="width: 100%; padding: 10px 12px; border: 1px solid #d4d0c8; border-radius: 8px; font-family: inherit;"
                          placeholder="Bonjour,&#10;&#10;Voici les titres du jour…">{{ old('body') }}</textarea>
                @error('body')<p style="color: #c8202f; font-size: 12px; margin-top: 4px;">{{ $message }}</p>@enderror
                <p style="color: #6b756f; font-size: 12px; margin-top: 6px;">Le texte est envoyé tel quel (sauts de ligne conservés). Insérez des liens complets (https://…) si besoin.</p>
            </div>
            <p style="color: #6b756f; font-size: 12px; margin-top: 6px;">Astuce : pour automatiser via l’API Brevo, configurez la clé dans <a href="{{ route('admin.emails.edit') }}">E-mails (SMTP)</a> puis utilisez les commandes <code>php artisan newsletter:brevo-sync</code> et <code>php artisan newsletter:brevo-send</code>.</p>
            <button type="submit" style="background: #0a7a3f; color: white; padding: 12px 26px; border: none; border-radius: 8px; cursor: pointer; font-weight: 700;">
                Envoyer à {{ $subscribersCount }} abonné(s)
            </button>
        </form>
    </section>

    <section style="background: white; border: 1px solid #e4e8e5; border-radius: 14px; padding: 24px;">
        <h2 style="margin: 0 0 16px; font-size: 17px;">Derniers abonnés</h2>
        <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
            <tbody>
                @forelse($recentSubscribers as $subscriber)
                <tr>
                    <td style="padding: 9px 0; border-bottom: 1px solid #eef1ef;">{{ $subscriber->email }}</td>
                    <td style="padding: 9px 0; border-bottom: 1px solid #eef1ef; text-align: right; color: {{ $subscriber->status === 'active' ? '#0a7a3f' : '#6b756f' }}; font-weight: 600;">
                        @if($subscriber->status === 'active')
                            {{ $subscriber->confirmed_at ? 'Actif' : 'En attente' }}
                        @else
                            {{ ucfirst($subscriber->status) }}
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td style="padding: 16px 0; color: #6b756f; text-align: center;">Aucun abonné pour le moment</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>

<script>
document.getElementById('ai-draft-btn').addEventListener('click', async function () {
    const topic = document.getElementById('ai-topic').value.trim();
    const status = document.getElementById('ai-status');
    const btn = this;
    if (!topic) { status.textContent = 'Décrivez d’abord le sujet de la newsletter.'; status.style.display = 'block'; status.style.color = '#a21826'; return; }
    btn.disabled = true;
    status.style.display = 'block';
    status.style.color = '#6b756f';
    status.textContent = 'Génération en cours… (peut prendre ~20 s)';
    try {
        const res = await fetch(@json(route('admin.newsletter.ai-draft')), {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()) },
            body: JSON.stringify({ topic })
        });
        const data = await res.json();
        if (!res.ok) {
            status.style.color = '#a21826';
            status.textContent = data.error || 'Erreur lors de la génération.';
        } else {
            document.getElementById('subject').value = data.subject || '';
            document.getElementById('body').value = data.body || '';
            status.style.color = '#1d6b3a';
            status.textContent = 'Brouillon généré — relisez et ajustez avant d’envoyer.';
        }
    } catch (e) {
        status.style.color = '#a21826';
        status.textContent = 'Erreur réseau.';
    }
    btn.disabled = false;
});
</script>
@endsection
