@extends('layouts.app')

@section('titre', 'Acheter selon mon budget, par jour, semaine ou mois — Ahma Showroom')
@section('description', 'Indiquez ce que vous pouvez payer par jour, par semaine ou par mois : Ahma vous montre les téléphones, TV, frigos et clims accessibles au Sénégal.')
@section('canonique', route('budget'))

@php $mot = config('ahma.credit.rythmes')[$rhythm]['mot']; @endphp

@section('contenu')
<div class="wrap page">
    <span class="pill">Mon budget</span>
    <h1>Je peux payer <span class="chiffres">{{ fcfa($amount) }}</span> par {{ $mot }}.</h1>
    <p class="chapo">Ce filtre vous montre les produits accessibles en paiement progressif avec ce budget. Il ne vous oblige à rien : chaque produit reste disponible au comptant et en épargne-achat.</p>

    <div class="deux-colonnes" style="grid-template-columns:minmax(0,1fr)">
        <form class="budget-boite" action="{{ route('budget') }}" method="get" data-budget data-bornes="{{ json_encode($ranges) }}" style="max-width:720px">
            <div class="budget-reglages deux">
                <div>
                    <label for="rythme">Je paie</label>
                    <select id="rythme" name="rythme" data-budget-rythme>
                        @foreach(config('ahma.credit.rythmes') as $cle => $option)
                            <option value="{{ $cle }}" @selected($rhythm === $cle)>{{ $option['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="categorie">Je cherche</label>
                    <select id="categorie" name="categorie">
                        <option value="">Tous les produits</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}" @selected($current && $current->id === $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="valeur chiffres"><span data-budget-valeur>{{ fcfa($amount, false) }}</span></div>
            <div class="unite">FCFA par <span data-budget-mot>{{ $mot }}</span></div>
            <label class="cache-visuel" for="montant">Mon budget</label>
            <input id="montant" type="range" name="montant" min="{{ $ranges[$rhythm]['min'] }}" max="{{ $ranges[$rhythm]['max'] }}" step="{{ $ranges[$rhythm]['pas'] }}" value="{{ $amount }}">
            <button class="btn btn-orange" type="submit">Voir ce que je peux avoir</button>
        </form>
    </div>

    <div class="tete" style="margin-top:44px">
        <h2>{{ $products->total() }} produit{{ $products->total() > 1 ? 's' : '' }} dans ce budget</h2>
        <p class="petit">Calcul avec {{ config('ahma.credit.vitrine.apport') }} % d'apport, sur {{ config('ahma.credit.vitrine.duree') }} mois.</p>
    </div>

    @if($products->isEmpty())
        <div class="vide">
            <b>Rien en paiement progressif avec ce budget pour le moment.</b>
            Avec l'épargne-achat, vous versez ce que vous pouvez, quand vous pouvez, au prix comptant.
            <div><a class="btn" href="{{ route('epargne') }}">Découvrir l'épargne-achat</a></div>
        </div>
    @else
        <div class="cartes">
            @foreach($products as $product)
                @include('partials.carte', ['product' => $product, 'rythme' => $rhythm])
            @endforeach
        </div>
        {{ $products->links('partials.pagination') }}
    @endif
</div>
@endsection
