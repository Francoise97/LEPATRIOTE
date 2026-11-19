@php
    $publicCategories = \App\Models\Category::active()->orderBy('order')->orderBy('name')->get();
@endphp
<header class="site-topbar">
    <div class="w topbar-inner">
        <span>{{ now()->translatedFormat('l d F Y') }}</span>
        <span class="topbar-links">
            <a href="{{ route('home') }}#newsletter">Newsletter</a>
            <a href="{{ route('jobs.index') }}">Emplois &amp; Stages</a>
            @auth
                <a href="{{ url('/admin') }}">Administration</a>
                <span aria-hidden="true"> · </span>
                <form method="POST" action="{{ url('/logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="topbar-link-btn">Déconnexion</button>
                </form>
            @else
                <a href="{{ url('/login') }}">Connexion</a>
            @endauth
        </span>
    </div>
</header>

<div class="masthead">
    <div class="w masthead-inner">
        <a class="brand" href="{{ route('home') }}" aria-label="Le Patriote, accueil">
            <img class="lg" src="{{ asset('images/logo.png') }}" alt="">
            <span class="brand-text">LE <b>PATRIOTE</b></span>
        </a>
        <p class="slo">L’actualité, au cœur de l’essentiel</p>
    </div>
</div>

<nav class="site-nav" aria-label="Rubriques">
    <div class="w">
        <ul>
            <li class="{{ request()->routeIs('home') ? 'on' : '' }}"><a href="{{ route('home') }}">Accueil</a></li>
            @foreach($publicCategories as $navCategory)
                <li class="{{ request()->routeIs('category.show') && request()->route('slug') === $navCategory->slug ? 'on' : '' }}">
                    <a href="{{ route('category.show', $navCategory->slug) }}">{{ $navCategory->name }}</a>
                </li>
            @endforeach
            <li class="{{ request()->routeIs('jobs.*') ? 'on' : '' }}"><a href="{{ route('jobs.index') }}">Emplois &amp; Stages</a></li>
        </ul>
    </div>
</nav>
