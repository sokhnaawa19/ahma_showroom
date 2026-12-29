@extends('layouts.app')

@section('titre', $post->title.' — Ahma Showroom')
@section('description', $post->excerpt)
@section('og_type', 'article')
@section('image', $post->imageUrl() ?? asset('img/partage.png'))
@section('robots', $post->isPublished() ? 'index, follow, max-image-preview:large' : 'noindex, nofollow')

@section('donnees')
    <script type="application/ld+json">{!! json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endsection

@section('contenu')
<article class="wrap page etroit">
    <nav class="fil" aria-label="Fil d'Ariane">
        <a href="{{ route('home') }}">Accueil</a> › <a href="{{ route('blog.index') }}">Conseils</a>
    </nav>

    @if(! $post->isPublished())
        <div class="flash flash-erreur" style="margin:0 0 20px">{!! icone('fermer') !!} <span>Brouillon : cet article n'est visible que par vous.</span></div>
    @endif

    <span class="pill">Conseils</span>
    <h1>{{ $post->title }}</h1>
    <p class="petit" style="margin-top:14px">
        @if($post->published_at)Publié le {{ $post->published_at->format('d/m/Y') }} · @endif{{ $minutes }} min de lecture
    </p>
    <p class="chapo">{{ $post->excerpt }}</p>

    @if($post->imageUrl())
        <img class="article-image" src="{{ $post->imageUrl() }}" alt="{{ $post->title }}">
    @endif

    <div class="article-corps">{!! $html !!}</div>

    <div class="encart" style="margin-top:34px">
        <b>Une question sur cet article ?</b>
        Écrivez-nous sur WhatsApp, en français ou en wolof.
        <a class="lien" href="{{ wa_lien('Bonjour Ahma, j\'ai lu votre article « '.$post->title.' » et j\'ai une question.') }}" target="_blank" rel="noopener">Ouvrir WhatsApp {!! icone('fleche') !!}</a>
    </div>
</article>

@if($products->isNotEmpty())
<section class="section section-blanc">
    <div class="wrap">
        <div class="tete">
            <h2>Les produits dont on parle</h2>
            <a class="lien" href="{{ route('products.index', ['categorie' => $post->category->slug]) }}">Tout voir {!! icone('fleche') !!}</a>
        </div>
        <div class="cartes">
            @foreach($products as $product)
                @include('partials.carte', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

@if($others->isNotEmpty())
<section class="section">
    <div class="wrap">
        <div class="tete"><h2>À lire aussi</h2></div>
        <div class="articles-grille">
            @foreach($others as $autre)
                @include('partials.article', ['post' => $autre])
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
