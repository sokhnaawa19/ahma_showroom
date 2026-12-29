@extends('layouts.admin')

@section('titre', 'Notes vocales')

@section('contenu')
<h1>Notes vocales</h1>
<p class="chapo" style="margin-bottom:24px">Le site affiche un lecteur partout où une note est enregistrée, avec le choix Wolof / Français si les deux existent. Enregistrez-vous avec votre téléphone (dictaphone ou note WhatsApp), d'une voix calme, dans un endroit sans bruit. 30 à 45 secondes suffisent.</p>

<div class="blocs">
    @foreach($placements as $cle => $emplacement)
        <div class="bloc">
            <h2>{{ $emplacement['label'] }}</h2>
            <div class="deux">
                @foreach(\App\Models\VoiceNote::LANGUES as $lang => $langue)
                    @php $note = ($notes[$cle] ?? collect())->firstWhere('lang', $lang); @endphp
                    <div class="voix-admin">
                        <h3>{{ $langue }}</h3>
                        @if($note)
                            <audio controls preload="none" src="{{ $note->url() }}" style="width:100%;margin:8px 0"></audio>
                            <form action="{{ route('admin.voice.destroy', $note) }}" method="post" onsubmit="return confirm('Supprimer cette note vocale ?')">
                                @csrf
                                @method('DELETE')
                                <button class="lien-bouton" type="submit">Supprimer</button>
                            </form>
                        @else
                            <p class="petit" style="margin:6px 0 10px">Pas encore de note en {{ strtolower($langue) }}.</p>
                        @endif
                        <form action="{{ route('admin.voice.store') }}" method="post" enctype="multipart/form-data" style="margin-top:10px">
                            @csrf
                            <input type="hidden" name="placement" value="{{ $cle }}">
                            <input type="hidden" name="lang" value="{{ $lang }}">
                            <label class="petit" for="audio-{{ $cle }}-{{ $lang }}">{{ $note ? 'Remplacer par' : 'Fichier audio' }}</label>
                            <input class="champ" id="audio-{{ $cle }}-{{ $lang }}" name="audio" type="file" accept="audio/*,.opus,.m4a" required>
                            <label class="petit" for="t-{{ $cle }}-{{ $lang }}" style="display:block;margin-top:8px">Texte de la note (affiché sous « Lire le texte »)</label>
                            <textarea class="champ" id="t-{{ $cle }}-{{ $lang }}" name="transcript" rows="3" style="min-height:0">{{ $note?->transcript ?? ($lang === 'fr' ? ($textes[$cle] ?? '') : '') }}</textarea>
                            <button class="btn btn-petit" type="submit" style="margin-top:8px">Envoyer</button>
                        </form>
                    </div>
                @endforeach
            </div>
            @if(isset($textes[$cle]))
                <details style="margin-top:12px"><summary class="petit" style="cursor:pointer">Texte proposé à lire</summary><p class="petit" style="margin-top:8px">{{ $textes[$cle] }}</p></details>
            @endif
        </div>
    @endforeach
</div>
@endsection
