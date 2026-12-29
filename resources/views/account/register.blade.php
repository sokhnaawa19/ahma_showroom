@extends('layouts.app')

@section('titre', 'Créer mon compte — Ahma Showroom')
@section('robots', 'noindex, follow')

@section('contenu')
<div class="wrap page">
    <form class="connexion" action="{{ route('register.submit') }}" method="post" style="margin-block:0">
        @csrf
        <span class="pill">Mon compte</span>
        <h1 style="margin-top:14px">Créer mon compte</h1>
        <p class="petit" style="margin-bottom:18px">Pour retrouver vos commandes, payer vos échéances et donner votre avis.</p>
        <div class="champ-groupe">
            <label for="name">Prénom et nom</label>
            <input class="champ @error('name') invalide @enderror" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>
            @error('name')<span class="erreur">{{ $message }}</span>@enderror
        </div>
        <div class="champ-groupe">
            <label for="phone">Téléphone</label>
            <input class="champ @error('phone') invalide @enderror" id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone') }}" placeholder="77 000 00 00" autocomplete="tel" required>
            @error('phone')<span class="erreur">{{ $message }}</span>@enderror
        </div>
        <div class="champ-groupe">
            <label for="password">Mot de passe</label>
            <input class="champ @error('password') invalide @enderror" id="password" name="password" type="password" autocomplete="new-password" required>
            <span class="aide">8 caractères minimum.</span>
            @error('password')<span class="erreur">{{ $message }}</span>@enderror
        </div>
        <div class="champ-groupe">
            <label for="password_confirmation">Répétez le mot de passe</label>
            <input class="champ" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        </div>
        <button class="btn btn-large" type="submit">Créer mon compte</button>
        <p class="petit" style="margin-top:16px">Déjà un compte ? <a class="lien" href="{{ route('login') }}">Me connecter</a></p>
        <p class="petit" style="margin-top:8px">En créant un compte, vous acceptez notre <a href="{{ route('confidentialite') }}">politique de confidentialité</a>.</p>
    </form>
</div>
@endsection
