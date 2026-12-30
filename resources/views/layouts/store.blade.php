<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fffaf5">
    <title>@yield('title', 'Accueil') · Restaurant RS</title>
    @if (file_exists(public_path('build/manifest.json')))
        @vite('resources/css/app.css')
    @else
        <link rel="stylesheet" href="{{ asset('store.css') }}">
    @endif
</head>
<body>
<a class="skip-link" href="#main">Aller au contenu</a>
<header class="site-header">
    <div class="shell header-inner">
        <a class="brand" href="{{ route('home') }}" aria-label="Restaurant RS, accueil">RS<span>food.</span></a>
        <form class="header-search" action="{{ route('menu.index', ['category' => request()->route('category')]) }}" method="get" role="search">
            <label class="sr-only" for="site-search">Rechercher un plat</label>
            <input id="site-search" name="q" type="search" maxlength="100" placeholder="Un plat, une envie…" value="{{ $search ?? '' }}">
            <button type="submit" aria-label="Rechercher"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg></button>
        </form>
        <nav class="site-nav" aria-label="Navigation principale"><a href="{{ route('menu.index') }}" @if(request()->routeIs('menu.index')) aria-current="page" @endif>La carte</a><a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact</a></nav>
        <a class="cart-link" href="{{ route('cart.index') }}">Panier <span class="cart-count">{{ array_sum(session('cart', [])) }}</span></a>
    </div>
</header>
<main id="main">@yield('content')</main>
<footer class="site-footer"><div class="shell footer-inner"><div><a class="brand" href="{{ route('home') }}">RS<span>food.</span></a><p>Le plaisir de bien manger, tout simplement.</p></div><div class="footer-links"><a href="{{ route('menu.index') }}">Notre carte</a><a href="{{ route('contact') }}">Nous contacter</a></div><p>© {{ date('Y') }} Restaurant RS</p></div></footer>
</body>
</html>
