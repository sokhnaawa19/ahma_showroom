@extends('layouts.app')

@section('titre', 'Mon panier — Ahma Showroom')

@section('robots', 'noindex, nofollow')

@section('contenu')
<div class="wrap page">
    <span class="pill">Mon panier</span>
    <h1>Votre sélection.</h1>

    @if($lines->isEmpty())
        <div class="vide" style="margin-top:30px">
            <b>Votre panier est vide.</b>
            Parcourez le catalogue ou cherchez selon votre budget.
            <div><a class="btn" href="{{ route('products.index') }}">Voir les produits</a></div>
        </div>
    @else
        <div class="deux-colonnes">
            <div class="lignes">
                @foreach($lines as $line)
                    <div class="ligne">
                        @include('partials.visuel', ['product' => $line->product])
                        <div>
                            <h3><a href="{{ route('products.show', $line->product) }}">{{ $line->product->name }}</a></h3>
                            <p class="petit chiffres">{{ fcfa($line->product->prix()) }} l'unité, prix comptant</p>
                            <div class="bas">
                                <form class="quantite" action="{{ route('cart.update', $line->product) }}" method="post">
                                    @csrf
                                    @method('PATCH')
                                    <label class="petit" for="qte-{{ $line->product->id }}">Quantité</label>
                                    <select id="qte-{{ $line->product->id }}" name="quantity" data-envoi-auto>
                                        @foreach(range(1, max(1, min(\App\Support\Cart::MAX_PAR_PRODUIT, $line->product->stock))) as $n)
                                            <option value="{{ $n }}" @selected($line->quantity === $n)>{{ $n }}</option>
                                        @endforeach
                                    </select>
                                    <noscript><button class="btn btn-clair btn-petit" type="submit">OK</button></noscript>
                                </form>
                                <b class="chiffres">{{ fcfa($line->total) }}</b>
                            </div>
                            <form action="{{ route('cart.remove', $line->product) }}" method="post" style="margin-top:6px">
                                @csrf
                                @method('DELETE')
                                <button class="lien-bouton" type="submit">Retirer du panier</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <aside class="resume">
                <h2>Résumé</h2>
                <dl>
                    <dt>Sous-total, prix comptant</dt><dd class="chiffres @if($discount === 0) total @endif">{{ fcfa($subtotal) }}</dd>
                    @if($discount > 0)
                        <dt>Code promo {{ $coupon->code }}</dt><dd class="chiffres">− {{ fcfa($discount) }}</dd>
                        <dt>À payer au comptant</dt><dd class="chiffres total">{{ fcfa($base) }}</dd>
                    @endif
                    <dt>Livraison</dt><dd>Calculée à l'étape suivante</dd>
                </dl>
                @if($creditPossible)
                    <div class="encart chiffres">
                        <b>Ou à votre rythme</b>
                        dès {{ fcfa(\App\Support\Pricing::aPartirDe($base)) }} par jour, après un apport. Vous choisissez à l'étape suivante.
                    </div>
                @endif
                <form class="code-promo" action="{{ route('cart.coupon') }}" method="post">
                    @csrf
                    @if($coupon)
                        <input type="hidden" name="retirer" value="1">
                        <button class="lien-bouton" type="submit">Retirer le code {{ $coupon->code }}</button>
                    @else
                        <label class="petit" for="code">Vous avez un code promo ?</label>
                        <div class="code-promo-ligne">
                            <input class="champ @error('code') invalide @enderror" id="code" name="code" value="{{ old('code') }}" placeholder="TABASKI10" autocapitalize="characters" autocomplete="off">
                            <button class="btn btn-clair" type="submit">Appliquer</button>
                        </div>
                        @error('code')<span class="erreur">{{ $message }}</span>@enderror
                    @endif
                </form>
                <a class="btn btn-large" href="{{ route('checkout.show') }}">Passer la commande {!! icone('fleche', 18) !!}</a>
                <a class="btn btn-clair btn-large" href="{{ route('products.index') }}" style="margin-top:8px">Continuer mes achats</a>
            </aside>
        </div>
    @endif

    @include('partials.affiches', ['emplacement' => 'panier', 'serre' => true])
</div>
@endsection
