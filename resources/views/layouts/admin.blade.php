<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('titre', 'Administration') — Ahma Showroom</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="stylesheet" href="{{ fichier('css/ahma.css') }}">
</head>
<body class="admin">
<header class="admin-nav">
    <div class="wrap">
        <a href="{{ route('admin.dashboard') }}"><img src="{{ asset('img/logo-blanc.png') }}" alt="Ahma" width="95" height="24"></a>
        <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>Tableau de bord</a>
        <a href="{{ route('admin.orders.index') }}" @if(request()->routeIs('admin.orders.*')) aria-current="page" @endif>Commandes</a>
        <a href="{{ route('admin.products.index') }}" @if(request()->routeIs('admin.products.*')) aria-current="page" @endif>Produits</a>
        <a href="{{ route('admin.banners') }}" @if(request()->routeIs('admin.banners')) aria-current="page" @endif>Affiches</a>
        <a href="{{ route('admin.coupons') }}" @if(request()->routeIs('admin.coupons')) aria-current="page" @endif>Codes promo</a>
        <a href="{{ route('admin.posts.index') }}" @if(request()->routeIs('admin.posts.*')) aria-current="page" @endif>Blog</a>
        <a href="{{ route('admin.voice') }}" @if(request()->routeIs('admin.voice')) aria-current="page" @endif>Notes vocales</a>
        <a href="{{ route('admin.settings') }}" @if(request()->routeIs('admin.settings')) aria-current="page" @endif>Textes</a>
        <a href="{{ route('admin.reviews') }}" @if(request()->routeIs('admin.reviews')) aria-current="page" @endif>Avis</a>
        <a href="{{ route('admin.messages') }}" @if(request()->routeIs('admin.messages')) aria-current="page" @endif>Messages</a>
        <a href="{{ route('admin.sellers') }}" @if(request()->routeIs('admin.sellers')) aria-current="page" @endif>Vendeurs</a>
        <a href="{{ route('home') }}" target="_blank" rel="noopener">Voir le site ↗</a>
        <form action="{{ route('admin.logout') }}" method="post">@csrf<button type="submit">Se déconnecter</button></form>
    </div>
</header>

@if(session('succes'))
    <div class="flash flash-succes" role="status">{!! icone('coche') !!} <span>{{ session('succes') }}</span></div>
@endif
@if($errors->any())
    <div class="flash flash-erreur" role="alert">{!! icone('fermer') !!} <span>{{ $errors->first() }}</span></div>
@endif

<main class="wrap page">
    @yield('contenu')
</main>
<script src="{{ fichier('js/app.js') }}" defer></script>
</body>
</html>
