{{-- MODÈLE à compléter et à faire valider par un juriste avant la mise en ligne. --}}
@extends('layouts.app')

@section('titre', 'Mentions légales — Ahma Showroom')

@php $s = config('ahma.societe'); @endphp

@section('contenu')
<div class="wrap page etroit legal">
    @include('partials.legal', ['titre' => 'Mentions légales'])

    <h2>Éditeur du site</h2>
    <p>Le site ahmashowroom.com est édité par {{ $s['raison_sociale'] }}, {{ $s['forme'] }}.</p>
    <table class="tableau">
        <tbody>
            <tr><th>NINEA</th><td>{{ $s['ninea'] }}</td></tr>
            <tr><th>Registre du commerce (RCCM)</th><td>{{ $s['rccm'] }}</td></tr>
            <tr><th>Adresse</th><td>{{ config('ahma.contact.adresse') }}</td></tr>
            <tr><th>Téléphone</th><td>{{ config('ahma.contact.telephone') }}</td></tr>
            <tr><th>E-mail</th><td>{{ config('ahma.contact.email') }}</td></tr>
            <tr><th>Responsable de la publication</th><td>{{ $s['responsable'] }}</td></tr>
        </tbody>
    </table>

    <h2>Hébergement</h2>
    <p>{{ $s['hebergeur'] }}</p>

    <h2>Activité</h2>
    <p>Ahma Showroom vend en ligne des téléphones et de l'électroménager, livrés au Sénégal. La boutique n'a pas de magasin ouvert au public.</p>

    <h2>Propriété intellectuelle</h2>
    <p>Le nom Ahma, le logo, les textes et la présentation du site appartiennent à {{ $s['raison_sociale'] }}. Les marques et photos des produits appartiennent à leurs fabricants. Toute reproduction sans accord écrit est interdite.</p>

    <h2>Données personnelles</h2>
    <p>Le traitement de vos données est décrit dans notre <a class="lien" href="{{ route('confidentialite') }}">politique de confidentialité</a>.</p>
</div>
@endsection
