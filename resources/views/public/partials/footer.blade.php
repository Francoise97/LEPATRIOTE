@php
    $footerCategories = \App\Models\Category::active()->orderBy('order')->orderBy('name')->limit(6)->get();
@endphp
<footer class="site-footer">
    <div class="w cols">
        <div class="fcol-brand">
            <a class="flogo" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="">
                <span class="flogo-text">LE <b>PATRIOTE</b></span>
            </a>
            <p class="fslogan">L’actualité, au cœur de l’essentiel</p>
        </div>
        <div>
            <h5>Rubriques</h5>
            @foreach($footerCategories as $footerCategory)
                <a href="{{ route('category.show', $footerCategory->slug) }}">{{ $footerCategory->name }}</a>
            @endforeach
        </div>
        <div>
            <h5>Le site</h5>
            <a href="{{ route('home') }}">Accueil</a>
            <a href="{{ route('jobs.index') }}">Emplois &amp; Stages</a>
            <a href="{{ route('home') }}#newsletter">Newsletter</a>
        </div>
        <div>
            <h5>Contact</h5>
            <a href="mailto:contact@lepatriote.local">contact@lepatriote.local</a>
            <a href="{{ route('jobs.index') }}">Publier une offre</a>
        </div>
    </div>
    <div class="w c">© {{ now()->year }} Le Patriote — Tous droits réservés.</div>
</footer>
