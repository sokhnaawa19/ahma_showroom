<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Connexion — Ahma Showroom</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="stylesheet" href="{{ fichier('css/ahma.css') }}">
</head>
<body>
<main class="wrap">
    <form class="connexion" action="{{ route('admin.login.submit') }}" method="post">
        @csrf
        <img src="{{ asset('img/logo.png') }}" alt="Ahma" width="134" height="34">
        <h1>Espace administrateur</h1>
        <div class="champ-groupe">
            <label for="email">E-mail</label>
            <input class="champ @error('email') invalide @enderror" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            @error('email')<span class="erreur">{{ $message }}</span>@enderror
        </div>
        <div class="champ-groupe">
            <label for="password">Mot de passe</label>
            <input class="champ @error('password') invalide @enderror" id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password')<span class="erreur">{{ $message }}</span>@enderror
        </div>
        <label class="case" style="margin-bottom:18px"><input type="checkbox" name="remember" value="1"> <span>Rester connecté sur cet appareil</span></label>
        <button class="btn btn-large" type="submit">Se connecter</button>
        <p class="petit" style="margin-top:16px"><a href="{{ route('home') }}">← Retour au site</a></p>
    </form>
</main>
</body>
</html>
