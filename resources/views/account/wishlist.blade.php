@extends('layouts.app')

@section('titre', 'Mes envies — Ahma Showroom')
@section('robots', 'noindex, nofollow')

@section('contenu')
<div class="wrap page">
    <nav class="fil"><a href="{{ route('account') }}">Mon compte</a> › Mes envies</nav>
    <span class="pill">Mes envies</span>
    <h1>Ce que vous avez mis de côté.</h1>

    @if($products->isEmpty())
        <div class="vide" style="margin-top:30px">
            <b>Aucun produit pour le moment.</b>
            Sur la fiche d'un produit, touchez « Ajouter à mes envies » pour le retrouver ici.
            <div><a class="btn" href="{{ route('products.index') }}">Voir les produits</a></div>
        </div>
    @else
        <p class="chapo">Avec l'épargne-achat, vous pouvez commencer à verser dès aujourd'hui pour l'un d'eux.</p>
        <div class="cartes" style="margin-top:30px">
            @foreach($products as $product)
                @include('partials.carte', ['product' => $product])
            @endforeach
        </div>
        {{ $products->links('partials.pagination') }}
    @endif
</div>
@endsection
