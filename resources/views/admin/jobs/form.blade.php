@extends('admin.layout')

@section('content')
<h1>{{ $offer->exists ? 'Modifier l’offre' : 'Ajouter une offre' }}</h1>

<form method="POST" action="{{ $offer->exists ? url(config('app.admin_path').'/jobs/'.$offer->id) : url(config('app.admin_path').'/jobs') }}" style="max-width: 640px; background: white; padding: 24px; border-radius: 8px;">
    @csrf
    @if($offer->exists) @method('PUT') @endif

    <div style="margin-bottom: 16px;">
        <label for="title" style="display: block; margin-bottom: 6px; font-weight: 600;">Titre du poste / de l’offre</label>
        <input type="text" id="title" name="title" value="{{ old('title', $offer->title) }}" required
               style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
        @error('title')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
    </div>

    <div style="margin-bottom: 16px;">
        <label for="company" style="display: block; margin-bottom: 6px; font-weight: 600;">Entreprise / Organisme</label>
        <input type="text" id="company" name="company" value="{{ old('company', $offer->company) }}" required
               style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
        @error('company')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; margin-bottom: 16px;">
        <div>
            <label for="job_type" style="display: block; margin-bottom: 6px; font-weight: 600;">Type</label>
            <select id="job_type" name="job_type" required style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
                @foreach($types as $value => $label)
                <option value="{{ $value }}" @selected(old('job_type', $offer->job_type ?: 'emploi') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('job_type')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="contract_type" style="display: block; margin-bottom: 6px; font-weight: 600;">Contrat</label>
            <input type="text" id="contract_type" name="contract_type" value="{{ old('contract_type', $offer->contract_type) }}" placeholder="CDI, CDD, Stage…"
                   style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
            @error('contract_type')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="location" style="display: block; margin-bottom: 6px; font-weight: 600;">Lieu</label>
            <input type="text" id="location" name="location" value="{{ old('location', $offer->location) }}"
                   style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
            @error('location')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
        </div>
    </div>

    <div style="margin-bottom: 16px;">
        <label for="description" style="display: block; margin-bottom: 6px; font-weight: 600;">Description</label>
        <textarea id="description" name="description" rows="10" required
                  style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">{{ old('description', $offer->description) }}</textarea>
        <p style="color: #6b756f; font-size: 12px; margin-top: 4px;">Les sauts de ligne sont conservés sur le site public.</p>
        @error('description')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
        <div>
            <label for="contact_email" style="display: block; margin-bottom: 6px; font-weight: 600;">Email de contact</label>
            <input type="email" id="contact_email" name="contact_email" value="{{ old('contact_email', $offer->contact_email) }}"
                   style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
            @error('contact_email')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="contact_url" style="display: block; margin-bottom: 6px; font-weight: 600;">Lien de candidature</label>
            <input type="url" id="contact_url" name="contact_url" value="{{ old('contact_url', $offer->contact_url) }}"
                   style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
            @error('contact_url')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
        </div>
    </div>

    <div style="margin-bottom: 20px;">
        <label for="deadline" style="display: block; margin-bottom: 6px; font-weight: 600;">Date limite de candidature (optionnel)</label>
        <input type="date" id="deadline" name="deadline" value="{{ old('deadline', $offer->deadline?->format('Y-m-d')) }}"
               style="padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
        @error('deadline')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
    </div>

    <div style="margin-bottom: 20px;">
        <label for="status" style="display: block; margin-bottom: 6px; font-weight: 600;">Statut de publication</label>
        <select id="status" name="status" style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
            @foreach($statuses as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $offer->status ?: 'published') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
        <p style="color: #6b756f; font-size: 13px; margin-top: 4px;">Les offres soumises par les recruteurs arrivent avec le statut « En attente ».</p>
    </div>

    <div style="margin-bottom: 20px;">
        <label style="display: flex; align-items: center; gap: 8px; font-weight: 600;">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $offer->exists ? $offer->is_active : true))>
            Offre visible sur le site
        </label>
    </div>

    <button type="submit" style="background: #16201a; color: white; padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer;">
        {{ $offer->exists ? 'Enregistrer' : 'Publier' }}
    </button>
    <a href="{{ url(config('app.admin_path').'/jobs') }}" style="margin-left: 12px; color: #16201a;">Annuler</a>
</form>
@endsection
