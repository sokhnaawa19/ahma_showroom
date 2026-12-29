@extends('layouts.app')

@section('titre', 'Contact et WhatsApp — Ahma Showroom')
@section('description', 'Contactez Ahma Showroom sur WhatsApp, en français ou en wolof, pour une question sur un produit ou une commande.')

@section('contenu')
<div class="wrap page">
    <span class="pill">Contact</span>
    <h1>Besoin d'aide ?</h1>
    <p class="chapo">Nous n'avons pas de magasin : tout se passe en ligne et par téléphone. WhatsApp est le plus rapide pour une question sur un produit ou une commande. Vous pouvez aussi nous laisser un message : nous vous rappelons.</p>

    <div class="deux-colonnes">
        <form class="bloc" action="{{ route('contact.send') }}" method="post">
            @csrf
            <h2>Laisser un message</h2>
            <div class="deux">
                <div class="champ-groupe">
                    <label for="name">Votre nom</label>
                    <input class="champ @error('name') invalide @enderror" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>
                    @error('name')<span class="erreur">{{ $message }}</span>@enderror
                </div>
                <div class="champ-groupe">
                    <label for="phone">Votre téléphone</label>
                    <input class="champ @error('phone') invalide @enderror" id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone') }}" placeholder="77 000 00 00" autocomplete="tel" required>
                    @error('phone')<span class="erreur">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="champ-groupe">
                <label for="message">Votre message</label>
                <textarea class="champ @error('message') invalide @enderror" id="message" name="message" rows="4" required>{{ old('message') }}</textarea>
                @error('message')<span class="erreur">{{ $message }}</span>@enderror
            </div>
            <div class="piege" aria-hidden="true">
                <label for="site_web">Ne pas remplir</label>
                <input id="site_web" name="site_web" tabindex="-1" autocomplete="off">
            </div>
            <button class="btn" type="submit">Envoyer</button>
        </form>

        <aside class="blocs">
            <div class="bloc">
                {!! icone('bulle', 30, 'ico-titre') !!}
                <h3>WhatsApp</h3>
                <p>{{ config('ahma.contact.telephone') }}<br>Notes vocales en wolof ou en français bienvenues.</p>
                <a class="btn btn-large" href="{{ wa_lien('Bonjour Ahma, j\'ai une question.') }}" target="_blank" rel="noopener" style="margin-top:14px">Ouvrir WhatsApp</a>
            </div>
            <div class="bloc">
                {!! icone('boutique', 30, 'ico-titre') !!}
                <h3>Boutique 100 % en ligne</h3>
                <p>{{ config('ahma.contact.adresse') }}<br>{{ config('ahma.contact.horaires') }}</p>
                <p><a class="lien" href="mailto:{{ config('ahma.contact.email') }}">{{ config('ahma.contact.email') }}</a></p>
            </div>
        </aside>
    </div>
</div>
@endsection
