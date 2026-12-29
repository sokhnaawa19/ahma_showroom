{{--
    Bulle de bienvenue, à la première visite seulement : elle invite à écouter la note vocale de la page.
    Elle disparaît dès qu'on l'écoute ou qu'on la ferme, et ne revient pas (mémorisé dans le navigateur).
    Variable : $cle (emplacement de la note à lancer).
--}}
@if(\App\Models\VoiceNote::pour($cle)->isNotEmpty())
    <div class="voix-bulle" data-voix-bulle="{{ $cle }}" role="dialog" aria-label="Note vocale de bienvenue" hidden>
        <button class="voix-bulle-fermer" type="button" data-voix-bulle-fermer aria-label="Fermer">{!! icone('fermer', 16) !!}</button>
        <button class="voix-bulle-jouer" type="button" data-voix-bulle-jouer>
            <span class="voix-bulle-rond"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span>
            <span><b>Bienvenue chez Ahma !</b><br>Écoutez-nous en moins d'une minute</span>
        </button>
    </div>
@endif
