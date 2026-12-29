<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre') — Ahma Showroom</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="stylesheet" href="{{ asset('css/ahma.css') }}">
</head>
<body>
<header class="entete"><div class="wrap"><a class="logo" href="{{ url('/') }}"><img src="{{ asset('img/logo.png') }}" alt="Ahma" width="134" height="34"></a></div></header>
<main class="erreur-page">
    <div>
        <div class="code">@yield('code')</div>
        <h1 style="font-size:clamp(26px,4vw,40px)">@yield('titre')</h1>
        <p>@yield('message')</p>
        <a class="btn" href="{{ url('/') }}">Retour à l'accueil</a>
    </div>
</main>
</body>
</html>
