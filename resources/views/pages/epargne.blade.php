@extends('layouts.app')

@section('titre', 'Épargne-achat : payer petit à petit, sans frais — Ahma Showroom')
@section('description', 'Versez petit à petit par Wave ou Orange Money, au prix comptant et sans frais. Votre produit est livré dès 60 % versés.')

@php
    $exemple = 215000;
    $calcul = \App\Support\Pricing::epargne($exemple);
    $pourcent = (int) round(config('ahma.epargne.seuil_livraison') * 100);
@endphp

@section('contenu')
<div class="wrap page">
    <span class="pill">Épargne-achat</span>
    <h1>Préparez votre achat <span>petit à petit.</span></h1>
    <p class="chapo">Vous choisissez un produit, vous versez ce que vous pouvez quand vous pouvez, au prix comptant. À {{ $pourcent }} % versés, nous vous livrons et vous finissez de payer.</p>

    @include('partials.voix', ['cle' => 'epargne'])

    <div class="blocs blocs-3" style="margin-top:36px">
        <div class="bloc">
            {!! icone('recherche', 30, 'ico-titre') !!}
            <h3>1. Je choisis mon produit</h3>
            <p>Sur le site ou avec un conseiller sur WhatsApp. Le prix est bloqué au prix comptant du jour de la commande.</p>
        </div>
        <div class="bloc">
            {!! icone('tirelire', 30, 'ico-titre') !!}
            <h3>2. Je verse à mon rythme</h3>
            <p>Par Wave ou Orange Money, dès {{ fcfa(config('ahma.epargne.premier_versement')) }}. Sans frais et sans dossier.</p>
        </div>
        <div class="bloc">
            {!! icone('camion', 30, 'ico-titre') !!}
            <h3>3. Je suis livré à {{ $pourcent }} %</h3>
            <p>Dès que {{ $pourcent }} % du prix sont versés, nous livrons. Vous réglez le reste ensuite.</p>
        </div>
    </div>

    <div class="deux-colonnes">
        <div class="bloc">
            <h2>Un exemple</h2>
            <p>Pour un réfrigérateur à {{ fcfa($exemple) }} au comptant :</p>
            <div class="jauge" aria-hidden="true"><i style="width:{{ $pourcent }}%"></i></div>
            <div class="jauge-repere"><span style="left:{{ $pourcent }}%">▲ livraison</span></div>
            <table class="tableau" style="margin-top:10px">
                <tbody>
                    <tr><th>Vous versez petit à petit</th><td class="droite chiffres">{{ fcfa($calcul['seuil']) }}</td></tr>
                    <tr><th>Nous livrons le produit</th><td class="droite">à ce moment-là</td></tr>
                    <tr><th>Vous finissez de payer</th><td class="droite chiffres">{{ fcfa($calcul['solde']) }}</td></tr>
                    <tr><th>Coût total</th><td class="droite chiffres">{{ fcfa($calcul['total']) }}</td></tr>
                </tbody>
            </table>
        </div>
        <aside class="bloc">
            <h2>Pour qui ?</h2>
            <p>Pour ceux qui n'ont pas de salaire fixe, qui veulent éviter les frais du paiement progressif, ou qui préparent un achat pour la Tabaski ou la rentrée.</p>
            <p>Vos versements bien tenus comptent aussi pour vos prochains achats à paiement progressif.</p>
            <a class="btn btn-large" href="{{ route('products.index') }}" style="margin-top:18px">Choisir un produit {!! icone('fleche', 18) !!}</a>
        </aside>
    </div>
</div>
@endsection
