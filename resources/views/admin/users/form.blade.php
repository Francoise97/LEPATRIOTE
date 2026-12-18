@extends('admin.layout')

@section('content')
<h1>{{ $user->exists ? 'Modifier l’utilisateur' : 'Créer un utilisateur' }}</h1>

<form method="POST" action="{{ $user->exists ? url(config('app.admin_path').'/users/'.$user->id) : url(config('app.admin_path').'/users') }}" style="max-width: 560px; background: white; padding: 24px; border-radius: 8px;">
    @csrf
    @if($user->exists) @method('PUT') @endif

    <div style="margin-bottom: 16px;">
        <label for="name" style="display: block; margin-bottom: 6px; font-weight: 600;">Nom</label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
               style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
        @error('name')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
    </div>

    <div style="margin-bottom: 16px;">
        <label for="email" style="display: block; margin-bottom: 6px; font-weight: 600;">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
               style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
        @error('email')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
    </div>

    <div style="margin-bottom: 16px;">
        <label for="password" style="display: block; margin-bottom: 6px; font-weight: 600;">Mot de passe {{ $user->exists ? '(laisser vide pour ne pas changer)' : '' }}</label>
        <input type="password" id="password" name="password" {{ $user->exists ? '' : 'required' }} minlength="8"
               style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
        @error('password')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
    </div>

    <div style="margin-bottom: 16px;">
        <label for="role" style="display: block; margin-bottom: 6px; font-weight: 600;">Rôle</label>
        <select id="role" name="role" required style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">
            @foreach($roles as $value => $label)
            <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('role')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
    </div>

    <div style="margin-bottom: 16px;">
        <label for="bio" style="display: block; margin-bottom: 6px; font-weight: 600;">Bio</label>
        <textarea id="bio" name="bio" rows="3" style="width: 100%; padding: 10px; border: 1px solid #d4d0c8; border-radius: 6px;">{{ old('bio', $user->bio) }}</textarea>
        @error('bio')<p style="color: #c8202f; font-size: 13px; margin-top: 4px;">{{ $message }}</p>@enderror
    </div>

    <div style="margin-bottom: 20px;">
        <label style="display: flex; align-items: center; gap: 8px; font-weight: 600;">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->exists ? $user->is_active : true))>
            Compte actif
        </label>
    </div>

    <button type="submit" style="background: #16201a; color: white; padding: 12px 24px; border: none; border-radius: 6px; cursor: pointer;">
        {{ $user->exists ? 'Enregistrer' : 'Créer' }}
    </button>
    <a href="{{ url(config('app.admin_path').'/users') }}" style="margin-left: 12px; color: #16201a;">Annuler</a>
</form>
@endsection
