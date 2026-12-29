{{-- En-tête commun aux pages légales. Variables : $titre. --}}
<span class="pill">Informations légales</span>
<h1>{{ $titre }}</h1>
<p class="petit" style="margin-top:14px">
    <a href="{{ route('cgv') }}">Conditions de vente</a> ·
    <a href="{{ route('mentions') }}">Mentions légales</a> ·
    <a href="{{ route('confidentialite') }}">Confidentialité</a>
</p>
