{{--
    Lecteur de note vocale, avec choix de la langue (Wolof / Français).
    N'apparaît que si au moins une note est enregistrée pour cet emplacement (Administration → Notes vocales).
    Variables : $cle (emplacement), $sombre (true sur un fond foncé).
--}}
@php $notes = \App\Models\VoiceNote::pour($cle); @endphp
@if($notes->isNotEmpty())
    <div class="voix voix-neuve {{ ! empty($sombre) ? 'voix-sombre' : '' }}" data-voix data-voix-cle="{{ $cle }}">
        <button class="voix-lecture" type="button" data-voix-bouton aria-label="Écouter la note vocale">
            <svg class="voix-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg>
            <svg class="voix-pause" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z" fill="currentColor"/></svg>
        </button>
        <div class="voix-corps">
            <div class="voix-haut">
                <b>{{ config('ahma.voix')[$cle]['titre'] ?? 'Écouter' }}</b>
                <span class="voix-temps chiffres" data-voix-temps>Appuyez pour écouter</span>
            </div>
            <div class="voix-onde" data-voix-onde aria-hidden="true">
                @foreach([4,7,11,6,14,9,16,12,7,10,15,8,5,12,17,10,6,13,9,15,11,7,14,8,5,10,13,6,9,4] as $h)<i style="height:{{ $h }}px"></i>@endforeach
            </div>
            @if($notes->count() > 1)
                <div class="voix-langues" role="group" aria-label="Langue de la note vocale">
                    @foreach($notes as $rang => $note)
                        <button type="button" data-voix-langue="{{ $note->url() }}" data-langue="{{ $note->lang }}" aria-pressed="{{ $rang === 0 ? 'true' : 'false' }}">{{ $note->langLabel() }}</button>
                    @endforeach
                </div>
            @else
                <span class="voix-langue-seule">{{ $notes->first()->langLabel() }}</span>
            @endif
        </div>
        <audio preload="metadata" src="{{ $notes->first()->url() }}" data-voix-audio></audio>
        @if($notes->first()->transcript)
            <details class="voix-texte">
                <summary>Lire le texte</summary>
                @foreach($notes as $rang => $note)
                    @if($note->transcript)<p data-voix-transcription="{{ $note->url() }}" data-langue="{{ $note->lang }}" @if($rang > 0) hidden @endif>{{ $note->transcript }}</p>@endif
                @endforeach
            </details>
        @endif
    </div>
@endif
