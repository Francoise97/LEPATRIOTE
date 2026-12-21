@extends('admin.layout')

@section('content')
<h1>Modération</h1>
<p style="color: #6b756f; margin-top: -12px;">Commentaires, offres et messages en attente de validation</p>

<nav style="display:flex;gap:8px;flex-wrap:wrap;margin:18px 0 8px;" aria-label="Filtrer la modération">
    @foreach(['all' => 'Tout', 'comments' => 'Commentaires', 'offers' => 'Offres', 'messages' => 'Messages'] as $key => $label)
        <a href="{{ route('admin.moderation.index', ['type' => $key]) }}"
           style="padding:8px 16px;border-radius:999px;text-decoration:none;font-size:13px;font-weight:600;{{ ($type ?? 'all') === $key ? 'background:#16201a;color:#fff;' : 'background:#fff;color:#16201a;border:1px solid #e4e8e5;' }}">{{ $label }}</a>
    @endforeach
</nav>

@if(($type ?? 'all') === 'all' || ($type ?? 'all') === 'comments')
<h2 style="margin: 28px 0 12px; font-size: 18px;">Commentaires en attente ({{ $pendingComments->count() }})</h2>
<form id="bulk-comments" method="POST" action="{{ route('admin.moderation.comments.bulk') }}" style="display:flex;gap:10px;align-items:center;margin-bottom:10px;">
    @csrf
    <label style="display:flex;align-items:center;gap:6px;font-size:13px;font-weight:600;">
        <input type="checkbox" onclick="document.querySelectorAll('input[data-bulk=comments]').forEach(c=>c.checked=this.checked)"> Tout sélectionner
    </label>
    <select name="action" style="padding:7px 10px;border:1px solid #d4d0c8;border-radius:6px;">
        <option value="approve">Approuver la sélection</option>
        <option value="reject">Refuser la sélection</option>
    </select>
    <button type="submit" style="background:#16201a;color:#fff;border:0;padding:8px 16px;border-radius:6px;font-weight:700;cursor:pointer;">Appliquer</button>
</form>
<table style="width: 100%; border-collapse: collapse; background: white;">
    <thead>
        <tr style="background: #f6f8f6;">
            <th style="padding: 12px; width: 30px;"></th>
            <th style="padding: 12px; text-align: left;">Auteur</th>
            <th style="padding: 12px; text-align: left;">Article</th>
            <th style="padding: 12px; text-align: left;">Commentaire</th>
            <th style="padding: 12px; text-align: left;">Date</th>
            <th style="padding: 12px; text-align: left;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pendingComments as $comment)
        <tr>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;"><input type="checkbox" form="bulk-comments" data-bulk="comments" name="ids[]" value="{{ $comment->id }}"></td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5; font-weight: 600;">{{ $comment->author_name }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ $comment->article?->title ?? '—' }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5; max-width: 380px;">{{ \Illuminate\Support\Str::limit($comment->content, 140) }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ $comment->created_at->format('d/m/Y H:i') }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5; white-space: nowrap;">
                <form method="POST" action="{{ route('admin.moderation.comments.approve', $comment) }}" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: #0a7a3f; color: white; border: none; padding: 7px 14px; border-radius: 6px; cursor: pointer; margin-right: 8px;">Approuver</button>
                </form>
                <form method="POST" action="{{ route('admin.moderation.comments.reject', $comment) }}" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: #c8202f; color: white; border: none; padding: 7px 14px; border-radius: 6px; cursor: pointer;">Refuser</button>
                </form>
            </td>
        </tr>
        <tr>
            <td colspan="6" style="padding: 0 12px 12px; border-bottom: 1px solid #e4e8e5;">
                <details>
                    <summary style="cursor: pointer; color: #0a7a3f; font-size: 13px; font-weight: 600;">Répondre en tant que rédaction (publie aussi le commentaire)</summary>
                    <form method="POST" action="{{ route('admin.moderation.comments.reply', $comment) }}" style="margin-top: 8px; display: flex; gap: 8px;">
                        @csrf
                        <textarea name="content" rows="2" required minlength="2" maxlength="2000" placeholder="Votre réponse…" style="flex: 1; padding: 8px 10px; border: 1px solid #cfd8d2; border-radius: 8px; font: inherit;"></textarea>
                        <button type="submit" style="background: #0a7a3f; color: white; border: none; padding: 8px 16px; border-radius: 8px; cursor: pointer; align-self: flex-start;">Publier</button>
                    </form>
                    @error('content')<p style="color:#c8202f;font-size:12px;margin:6px 0 0;">{{ $message }}</p>@enderror
                </details>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" style="padding: 24px; text-align: center; color: #6b756f;">Aucun commentaire en attente</td></tr>
        @endforelse
    </tbody>
</table>
@endif

@if(($type ?? 'all') === 'all' || ($type ?? 'all') === 'offers')
<h2 style="margin: 28px 0 12px; font-size: 18px;">Offres en attente ({{ $pendingOffers->count() }})</h2>
<form id="bulk-offers" method="POST" action="{{ route('admin.moderation.offers.bulk') }}" style="display:flex;gap:10px;align-items:center;margin-bottom:10px;">
    @csrf
    <label style="display:flex;align-items:center;gap:6px;font-size:13px;font-weight:600;">
        <input type="checkbox" onclick="document.querySelectorAll('input[data-bulk=offers]').forEach(c=>c.checked=this.checked)"> Tout sélectionner
    </label>
    <button type="submit" name="action" value="publish" style="background:#0a7a3f;color:#fff;border:0;padding:8px 16px;border-radius:6px;font-weight:700;cursor:pointer;">Publier la sélection</button>
</form>
<table style="width: 100%; border-collapse: collapse; background: white;">
    <thead>
        <tr style="background: #f6f8f6;">
            <th style="padding: 12px; width: 30px;"></th>
            <th style="padding: 12px; text-align: left;">Titre</th>
            <th style="padding: 12px; text-align: left;">Organisation</th>
            <th style="padding: 12px; text-align: left;">Type</th>
            <th style="padding: 12px; text-align: left;">Reçue le</th>
            <th style="padding: 12px; text-align: left;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pendingOffers as $offer)
        <tr>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;"><input type="checkbox" form="bulk-offers" data-bulk="offers" name="ids[]" value="{{ $offer->id }}"></td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5; font-weight: 600;">{{ $offer->title }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ $offer->company }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ $offer->typeLabel() }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ $offer->created_at->format('d/m/Y') }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5; white-space: nowrap;">
                <form method="POST" action="{{ route('admin.jobs.publish', $offer) }}" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: #0a7a3f; color: white; border: none; padding: 7px 14px; border-radius: 6px; cursor: pointer; margin-right: 8px;">Publier</button>
                </form>
                <a href="{{ route('admin.jobs.edit', $offer) }}" style="color: #16201a; font-size: 13px; margin-right: 10px;">Modifier</a>
                <details style="display:inline-block;">
                    <summary style="cursor:pointer;color:#0a7a3f;font-size:13px;font-weight:600;list-style:none;">Répondre</summary>
                    <form method="POST" action="{{ route('admin.moderation.offers.message', $offer) }}" style="position:absolute;z-index:20;margin-top:8px;padding:14px;background:#fff;border:1px solid #d5ddd8;border-radius:10px;box-shadow:0 10px 30px rgba(0,0,0,.15);width:340px;">
                        @csrf
                        <p style="margin:0 0 8px;font-size:12px;color:#6b756f;">Envoyé à {{ $offer->contact_email }}</p>
                        <textarea name="message" rows="5" required maxlength="5000" placeholder="Votre message au recruteur…" style="width:100%;padding:10px;border:1px solid #d5ddd8;border-radius:6px;font-family:inherit;"></textarea>
                        <button type="submit" style="margin-top:8px;background:#16201a;color:#fff;border:0;padding:8px 16px;border-radius:6px;font-weight:700;cursor:pointer;">Envoyer</button>
                    </form>
                </details>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" style="padding: 24px; text-align: center; color: #6b756f;">Aucune offre en attente</td></tr>
        @endforelse
    </tbody>
</table>
@endif

@if(($type ?? 'all') === 'all' || ($type ?? 'all') === 'messages')
<div style="display:flex;justify-content:space-between;align-items:center;margin:28px 0 12px;">
    <h2 style="margin:0;font-size:18px;">Messages de contact ({{ $unreadMessages->count() }})</h2>
    <nav style="display:flex;gap:8px;" aria-label="Filtrer les messages">
        <a href="{{ route('admin.moderation.index', ['type' => 'messages', 'message_filter' => 'unread']) }}"
           style="padding:6px 12px;border-radius:999px;text-decoration:none;font-size:12px;font-weight:600;{{ ($messageFilter ?? 'unread') === 'unread' ? 'background:#16201a;color:#fff;' : 'background:#fff;color:#16201a;border:1px solid #e4e8e5;' }}">Non lus</a>
        <a href="{{ route('admin.moderation.index', ['type' => 'messages', 'message_filter' => 'all']) }}"
           style="padding:6px 12px;border-radius:999px;text-decoration:none;font-size:12px;font-weight:600;{{ ($messageFilter ?? 'unread') === 'all' ? 'background:#16201a;color:#fff;' : 'background:#fff;color:#16201a;border:1px solid #e4e8e5;' }}">Tous</a>
    </nav>
</div>
<table style="width: 100%; border-collapse: collapse; background: white;">
    <thead>
        <tr style="background: #f6f8f6;">
            <th style="padding: 12px; text-align: left;">Type</th>
            <th style="padding: 12px; text-align: left;">Expéditeur</th>
            <th style="padding: 12px; text-align: left;">Sujet</th>
            <th style="padding: 12px; text-align: left;">Message</th>
            <th style="padding: 12px; text-align: left;">Date</th>
            <th style="padding: 12px; text-align: left;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($unreadMessages as $message)
        <tr style="{{ $message->is_read ? 'opacity:0.6;' : '' }}">
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">
                @if($message->type === 'bug_report')
                    <span style="display:inline-block;padding:3px 8px;border-radius:999px;background:#fdecee;color:#c8202f;font-size:11px;font-weight:700;">🐛 Bug/Problème</span>
                @else
                    <span style="display:inline-block;padding:3px 8px;border-radius:999px;background:#eaf4ee;color:#0a7a3f;font-size:11px;font-weight:700;">Message</span>
                @endif
            </td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5; font-weight: 600;">{{ $message->name }}<br><span style="font-weight: 400; color: #6b756f; font-size: 12px;">{{ $message->email }}</span></td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ $message->subject }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5; max-width: 380px;">{{ \Illuminate\Support\Str::limit($message->message, 140) }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5;">{{ $message->created_at->format('d/m/Y H:i') }}</td>
            <td style="padding: 12px; border-bottom: 1px solid #e4e8e5; white-space: nowrap;">
                @if(! $message->is_read)
                <form method="POST" action="{{ route('admin.moderation.messages.read', $message) }}" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: #16201a; color: white; border: none; padding: 7px 14px; border-radius: 6px; cursor: pointer; margin-right: 8px;">Marquer lu</button>
                </form>
                @else
                <form method="POST" action="{{ route('admin.moderation.messages.unread', $message) }}" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: #2f3a33; color: white; border: none; padding: 7px 14px; border-radius: 6px; cursor: pointer; margin-right: 8px;">Marquer non lu</button>
                </form>
                @endif
                <form method="POST" action="{{ route('admin.moderation.messages.destroy', $message) }}" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: none; border: none; color: #c8202f; cursor: pointer; font-size: 13px;">Supprimer</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" style="padding: 24px; text-align: center; color: #6b756f;">Aucun message</td></tr>
        @endforelse
    </tbody>
</table>
@endif
@endsection
