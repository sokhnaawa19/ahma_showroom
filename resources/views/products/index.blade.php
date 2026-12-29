@extends('layouts.app')

@section('titre', ($current ? $current->name.' au Sénégal : prix comptant et à crédit' : 'Électroménager et téléphones au Sénégal : tous les produits').' — Ahma Showroom')
@section('description', ($current ? $current->name.' : '.$current->tagline.'. ' : '').'Prix comptant affiché, épargne-achat ou paiement par jour, semaine ou mois. Livraison partout au Sénégal.')
@section('robots', $search !== '' || $filtersCount > 0 ? 'noindex, follow' : 'index, follow, max-image-preview:large')
@section('canonique', $products->currentPage() > 1 ? $products->url($products->currentPage()) : ($current ? route('products.index', ['categorie' => $current->slug]) : route('products.index')))

@section('contenu')
<div class="wrap page">
    <span class="pill">Je cherche un produit</span>
    <h1>{{ $current ? $current->name : 'Choisissez ce qui vous convient vraiment.' }}</h1>
    @if($current && $current->tagline)<p class="chapo">{{ $current->tagline }}</p>@endif

    <nav class="filtres" aria-label="Catégories">
        <a href="{{ route('products.index', array_filter(['q' => $search, 'tri' => $sort])) }}" @if(! $current) aria-current="true" @endif>Tous</a>
        @foreach($categories as $category)
            <a href="{{ route('products.index', array_filter(['categorie' => $category->slug, 'q' => $search, 'tri' => $sort])) }}"
               @if($current && $current->id === $category->id) aria-current="true" @endif>{{ $category->name }}</a>
        @endforeach
    </nav>

    <form class="outils-form" action="{{ route('products.index') }}" method="get" role="search">
        @if($current)<input type="hidden" name="categorie" value="{{ $current->slug }}">@endif
        <div class="outils">
            <div class="recherche">
                <label class="cache-visuel" for="q">Rechercher</label>
                <input id="q" type="search" name="q" value="{{ $search }}" placeholder="Rechercher un produit ou une marque…">
                <button class="btn" type="submit">{!! icone('recherche', 18) !!}<span class="cache-visuel">Rechercher</span></button>
            </div>
            <label class="cache-visuel" for="tri">Trier</label>
            <select class="champ" id="tri" name="tri" style="width:auto" data-envoi-auto>
                <option value="">Trier : par catégorie</option>
                <option value="prix-croissant" @selected($sort === 'prix-croissant')>Prix croissant</option>
                <option value="prix-decroissant" @selected($sort === 'prix-decroissant')>Prix décroissant</option>
            </select>
        </div>

        <details class="filtres-plus" @if($filtersCount > 0) open @endif>
            <summary>{!! icone('filtre', 18) !!} Filtrer @if($filtersCount > 0)<span class="pastille-ligne">{{ $filtersCount }}</span>@endif</summary>
            <div class="filtres-grille">
                <div class="champ-groupe">
                    <label for="prix_min">Prix minimum (FCFA)</label>
                    <input class="champ" id="prix_min" name="prix_min" type="number" inputmode="numeric" min="0" step="1000" value="{{ $filters['prix_min'] }}" placeholder="0">
                </div>
                <div class="champ-groupe">
                    <label for="prix_max">Prix maximum (FCFA)</label>
                    <input class="champ" id="prix_max" name="prix_max" type="number" inputmode="numeric" min="0" step="1000" value="{{ $filters['prix_max'] }}" placeholder="Sans limite">
                </div>
                @if($brands->count() > 1)
                    <div class="champ-groupe">
                        <label for="marque">Marque</label>
                        <select class="champ" id="marque" name="marque">
                            <option value="">Toutes</option>
                            @foreach($brands as $marque)
                                <option value="{{ $marque }}" @selected($filters['marque'] === $marque)>{{ $marque }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                @foreach($facets as $label => $valeurs)
                    <div class="champ-groupe">
                        <label for="c-{{ md5($label) }}">{{ $label }}</label>
                        <select class="champ" id="c-{{ md5($label) }}" name="c[{{ $label }}]">
                            <option value="">Indifférent</option>
                            @foreach($valeurs as $valeur)
                                <option value="{{ $valeur }}" @selected(($filters['c'][$label] ?? '') === $valeur)>{{ $valeur }}</option>
                            @endforeach
                        </select>
                    </div>
                @endforeach
            </div>
            <label class="case"><input type="checkbox" name="promo" value="1" @checked($filters['promo'])> <span>Seulement les promotions</span></label>
            <div class="filtres-actions">
                <button class="btn btn-petit" type="submit">Appliquer les filtres</button>
                @if($filtersCount > 0)
                    <a class="lien" href="{{ route('products.index', array_filter(['categorie' => $current?->slug, 'q' => $search])) }}">Tout effacer</a>
                @endif
            </div>
        </details>
    </form>

    @include('partials.affiches', ['emplacement' => 'catalogue', 'serre' => true])

    <p class="compte">{{ $products->total() }} produit{{ $products->total() > 1 ? 's' : '' }}@if($search !== '') pour « {{ $search }} »@endif</p>

    @if($products->isEmpty())
        <div class="vide">
            <b>Aucun produit ne correspond.</b>
            Essayez un autre mot, ou demandez-nous directement : nous pouvons vous trouver d'autres modèles.
            <div><a class="btn" href="{{ wa_lien('Bonjour Ahma, je cherche : '.$search) }}" target="_blank" rel="noopener">Demander sur WhatsApp</a></div>
        </div>
    @else
        <div class="cartes">
            @foreach($products as $product)
                @include('partials.carte', ['product' => $product])
            @endforeach
        </div>
        {{ $products->links('partials.pagination') }}
    @endif
</div>
@endsection
