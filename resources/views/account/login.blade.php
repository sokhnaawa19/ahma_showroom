@extends('layouts.app')

@section('titre', 'Me connecter — Ahma Showroom')
@section('robots', 'noindex, follow')

@section('contenu')
<div class="wrap page">
    <form class="connexion" action="{{ route('login.submit') }}" method="post" style="margin-block:0">
        @csrf
        <span class="pill">Mon compte</span>
        <h1 style="margin-top:14px">Me connecter</h1>
        <div class="champ-groupe">
            <label for="phone">Téléphone</label>
            <input class="champ @error('phone') invalide @enderror" id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone') }}" placeholder="77 000 00 00" autocomplete="username" required>
            @error('phone')<span class="erreur">{{ $message }}</span>@enderror
        </div>
        <div class="champ-groupe">
            <label for="password">Mot de passe</label>
            <input class="champ" id="password" name="password" type="password" autocomplete="current-password" required>
        </div>
        <label class="case" style="margin-bottom:18px"><input type="checkbox" name="remember" value="1"> <span>Rester connecté sur ce téléphone</span></label>
        <button class="btn btn-large" type="submit">Me connecter</button>
        <p class="petit" style="margin-top:16px">Pas encore de compte ? <a class="lien" href="{{ route('register') }}">Créer mon compte</a></p>
        <p class="petit" style="margin-top:8px">Mot de passe oublié ? <a href="{{ wa_lien('Bonjour Ahma, j\'ai oublié le mot de passe de mon compte.') }}" target="_blank" rel="noopener">Écrivez-nous sur WhatsApp</a>. Vous pouvez aussi <a href="{{ route('tracking') }}">suivre une commande sans compte</a>.</p>
    </form>
</div>
@endsection
