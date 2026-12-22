@extends('public.layout')

@section('title', 'Publier une annonce')

@section('content')
<div class="classified-ad-create-page">
    <div class="page-header">
        <h1>Publier une annonce</h1>
        <a href="{{ route('classified-ads.index') }}" class="btn btn-secondary">← Retour aux annonces</a>
    </div>

    <form method="POST" action="{{ route('classified-ads.store') }}" enctype="multipart/form-data" class="ad-form">
        @csrf

        <div class="form-group">
            <label for="title">Titre *</label>
            <input type="text" id="title" name="title" required maxlength="200" value="{{ old('title') }}">
            @error('title') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="category">Catégorie *</label>
            <select id="category" name="category" required>
                <option value="">Sélectionner une catégorie</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" {{ old('category') === $category ? 'selected' : '' }}>{{ $category }}</option>
                @endforeach
            </select>
            @error('category') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="price">Prix (FCFA)</label>
            <input type="number" id="price" name="price" step="0.01" value="{{ old('price') }}">
            @error('price') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="location">Localisation</label>
            <input type="text" id="location" name="location" maxlength="200" value="{{ old('location') }}">
            @error('location') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="description">Description *</label>
            <textarea id="description" name="description" required maxlength="2000" rows="6">{{ old('description') }}</textarea>
            @error('description') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="contact_name">Nom du contact *</label>
            <input type="text" id="contact_name" name="contact_name" required maxlength="100" value="{{ old('contact_name') }}">
            @error('contact_name') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="contact_email">Email *</label>
            <input type="email" id="contact_email" name="contact_email" required maxlength="200" value="{{ old('contact_email') }}">
            @error('contact_email') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="contact_phone">Téléphone</label>
            <input type="tel" id="contact_phone" name="contact_phone" maxlength="20" value="{{ old('contact_phone') }}">
            @error('contact_phone') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label for="image">Image</label>
            <input type="file" id="image" name="image" accept="image/*">
            @error('image') <span class="error">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Publier l'annonce</button>
    </form>
</div>

<style>
.classified-ad-create-page { max-width: 800px; margin: 0 auto; padding: 40px 20px; }
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
.page-header h1 { margin: 0; font-size: 2.5rem; color: var(--ink); }
.btn-secondary { background: var(--muted); color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; }
.btn-primary { background: var(--green); color: white; padding: 12px 24px; border-radius: 8px; border: none; cursor: pointer; font-size: 16px; font-weight: 600; }
.btn-primary:hover { background: var(--green-dark); }
.ad-form { background: white; padding: 32px; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); }
.form-group { margin-bottom: 24px; }
.form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--ink); }
.form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px; border: 2px solid var(--line); border-radius: 8px; font-size: 16px; }
.form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: var(--green); }
.form-group textarea { resize: vertical; }
.error { display: block; color: var(--red); font-size: 14px; margin-top: 4px; }
</style>
@endsection
