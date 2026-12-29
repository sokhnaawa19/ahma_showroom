@extends('layouts.admin')

@section('titre', 'Textes')

@section('contenu')
<h1>Textes et coordonnées</h1>
<p class="chapo" style="margin-bottom:24px">Modifiez ici les textes principaux du site. Videz un champ pour revenir au texte d'origine. Dans un titre, entourez un mot d'étoiles pour le mettre en couleur : <b>*équiper*</b>.</p>

<form class="blocs etroit" action="{{ route('admin.settings.update') }}" method="post">
    @csrf
    @method('PUT')

    <div class="bloc">
        <h2>Coordonnées</h2>
        @foreach($contact as $cle => $champ)
            <div class="champ-groupe">
                <label for="{{ $cle }}">{{ $champ['label'] }}</label>
                <input class="champ" id="{{ $cle }}" name="textes[{{ $cle }}]" value="{{ old('textes.'.$cle, $valeurs[$cle] ?? config('ahma.contact.'.substr($cle, 8))) }}">
                @if($champ['aide'])<span class="aide">{{ $champ['aide'] }}</span>@endif
            </div>
        @endforeach
    </div>

    @foreach($groupes as $nom => $textes)
        <div class="bloc">
            <h2>{{ $nom }}</h2>
            @foreach($textes as $cle => $texte)
                <div class="champ-groupe">
                    <label for="{{ $cle }}">{{ $texte['label'] }}</label>
                    <textarea class="champ" id="{{ $cle }}" name="textes[{{ $cle }}]" rows="2" style="min-height:0" placeholder="{{ $texte['defaut'] }}">{{ old('textes.'.$cle, $valeurs[$cle] ?? $texte['defaut']) }}</textarea>
                </div>
            @endforeach
        </div>
    @endforeach

    <div><button class="btn" type="submit">Enregistrer les textes</button></div>
</form>
@endsection
