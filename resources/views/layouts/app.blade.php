<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre', 'Ahma Showroom — Électroménager et téléphones au Sénégal, payez à votre rythme')</title>
    <meta name="description" content="@yield('description', 'Téléphones, TV, frigos, clims et électroménager au Sénégal. Payez comptant, en épargne-achat ou à votre rythme avec Wave et Orange Money.')">
    <meta name="theme-color" content="#075c4b">
    <meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large')">
    <link rel="canonical" href="@yield('canonique', url()->current())">
    @if(config('ahma.seo.google_verification'))<meta name="google-site-verification" content="{{ config('ahma.seo.google_verification') }}">@endif

    <meta property="og:site_name" content="Ahma Showroom">
    <meta property="og:locale" content="fr_SN">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="@yield('canonique', url()->current())">
    <meta property="og:title" content="@yield('titre', 'Ahma Showroom — Achetez en confiance')">
    <meta property="og:description" content="@yield('description', 'Téléphones, TV, frigos, clims et électroménager au Sénégal. Payez comptant, en épargne-achat ou à votre rythme avec Wave et Orange Money.')">
    <meta property="og:image" content="@yield('image', asset('img/partage.png'))">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/icone-180.png') }}">
    <link rel="stylesheet" href="{{ fichier('css/ahma.css') }}">
    @yield('donnees')
    @if(config('ahma.analytics'))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('ahma.analytics') }}"></script>
        <script>window.dataLayer = window.dataLayer || []; function gtag(){ dataLayer.push(arguments); } gtag('js', new Date()); gtag('config', '{{ config('ahma.analytics') }}');</script>
    @endif
</head>
<body>
<a class="saut" href="#contenu">Aller au contenu</a>

<div class="bandeau">
    <div class="wrap">
        <span>{!! icone('camion') !!} {{ texte('bandeau_1') }}</span>
        <span>{!! icone('colis') !!} {{ texte('bandeau_2') }}</span>
    </div>
</div>

<header class="entete">
    <div class="wrap">
        <a class="logo" href="{{ route('home') }}" aria-label="Ahma Showroom, accueil">
            <img src="{{ asset('img/logo.png') }}" alt="Ahma" width="134" height="34">
        </a>
        <nav class="nav" aria-label="Navigation principale">
            <a href="{{ route('products.index') }}" @if(request()->routeIs('products.*')) aria-current="page" @endif>Produits</a>
            <a href="{{ route('budget') }}" @if(request()->routeIs('budget')) aria-current="page" @endif>Mon budget</a>
            <a href="{{ route('epargne') }}" @if(request()->routeIs('epargne')) aria-current="page" @endif>Épargne-achat</a>
            <a href="{{ route('tracking') }}" @if(request()->routeIs('tracking*')) aria-current="page" @endif>Mes commandes</a>
            <a href="{{ route('aide') }}" @if(request()->routeIs('aide')) aria-current="page" @endif>Aide</a>
        </nav>
        <div class="entete-actions">
            @php $nombrePanier = \App\Support\Cart::count(); @endphp
            <a class="icone-bouton" href="{{ auth()->check() ? route('account') : route('login') }}" aria-label="Mon compte">{!! icone('compte') !!}</a>
            <a class="icone-bouton" href="{{ route('cart.index') }}" aria-label="Mon panier ({{ $nombrePanier }} article{{ $nombrePanier > 1 ? 's' : '' }})">
                {!! icone('panier') !!}
                @if($nombrePanier > 0)<span class="pastille">{{ $nombrePanier }}</span>@endif
            </a>
            <a class="aide-bouton" href="{{ wa_lien('Bonjour Ahma, j\'ai une question.') }}" target="_blank" rel="noopener">Besoin d'aide ?</a>
            <button class="icone-bouton menu-bouton" type="button" data-menu-bouton aria-expanded="false" aria-controls="menu-mobile" aria-label="Ouvrir le menu">
                {!! icone('menu') !!}
            </button>
        </div>
    </div>
    <nav class="menu-mobile" id="menu-mobile" data-menu aria-label="Menu">
        <a href="{{ route('products.index') }}">Produits</a>
        <a href="{{ route('budget') }}">Mon budget</a>
        <a href="{{ route('epargne') }}">Épargne-achat</a>
        <a href="{{ route('tracking') }}">Mes commandes</a>
        <a href="{{ route('aide') }}">Aide</a>
        <a href="{{ route('blog.index') }}">Conseils</a>
        <a href="{{ auth()->check() ? route('account') : route('login') }}">Mon compte</a>
        <a href="{{ route('contact') }}">Contact</a>
    </nav>
</header>

@if(session('succes'))
    <div class="flash flash-succes" role="status">{!! icone('coche') !!} <span>{{ session('succes') }}</span></div>
@endif
@if(session('erreur'))
    <div class="flash flash-erreur" role="alert">{!! icone('fermer') !!} <span>{{ session('erreur') }}</span></div>
@endif

<main id="contenu">
    @yield('contenu')
</main>

<footer class="pied">
    <div class="wrap">
        <div class="pied-grille">
            <div>
                <img src="{{ asset('img/logo.png') }}" alt="Ahma" width="118" height="30" loading="lazy">
                <p class="devise">{{ texte('slogan') }}</p>
                <p>{{ config('ahma.contact.adresse') }}<br>{{ config('ahma.contact.horaires') }}</p>
            </div>
            <div>
                <h3>Acheter</h3>
                <ul>
                    <li><a href="{{ route('products.index') }}">Tous les produits</a></li>
                    <li><a href="{{ route('budget') }}">Chercher selon mon budget</a></li>
                    <li><a href="{{ route('epargne') }}">Épargne-achat</a></li>
                    <li><a href="{{ route('cart.index') }}">Mon panier</a></li>
                    <li><a href="{{ auth()->check() ? route('account') : route('login') }}">Mon compte</a></li>
                </ul>
            </div>
            <div>
                <h3>Aide</h3>
                <ul>
                    <li><a href="{{ route('aide') }}">Questions fréquentes</a></li>
                    <li><a href="{{ route('blog.index') }}">Conseils et guides d'achat</a></li>
                    <li><a href="{{ route('tracking') }}">Suivre ma commande</a></li>
                    <li><a href="{{ route('vendeur') }}">Vérifier mon vendeur</a></li>
                    <li><a href="{{ route('contact') }}">Nous contacter</a></li>
                </ul>
            </div>
            <div>
                <h3>Nous joindre</h3>
                <ul>
                    <li><a href="{{ wa_lien() }}" target="_blank" rel="noopener">WhatsApp : {{ config('ahma.contact.telephone') }}</a></li>
                    <li><a href="mailto:{{ config('ahma.contact.email') }}">{{ config('ahma.contact.email') }}</a></li>
                    <li>Wave · Orange Money · Espèces à la livraison</li>
                </ul>
            </div>
        </div>
        <div class="pied-bas">
            <span>© {{ date('Y') }} Ahma Showroom — ahmashowroom.com</span>
            <span><a href="{{ route('cgv') }}">Conditions de vente</a> · <a href="{{ route('mentions') }}">Mentions légales</a> · <a href="{{ route('confidentialite') }}">Confidentialité</a></span>
        </div>
    </div>
</footer>

<a class="wa-flottant" href="{{ wa_lien('Bonjour Ahma, j\'ai une question.') }}" target="_blank" rel="noopener" aria-label="Nous écrire sur WhatsApp">
    {!! icone('bulle', 20) !!} WhatsApp
</a>

<script src="{{ fichier('js/app.js') }}" defer></script>
</body>
</html>
