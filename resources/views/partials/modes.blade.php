{{--
    Choix de la façon d'acheter : comptant, épargne-achat ou paiement progressif.
    Utilisé sur la fiche produit et sur la page de commande.
    Variables : $prix (prix comptant), $creditPossible, $plan (ou null), $epargne, $mode.
--}}
@php
    $plan = $plan ?? \App\Support\Pricing::plan($prix);
    $reglages = config('ahma.credit');
    $modeChoisi = old('mode', $mode ?? 'comptant');
    $apportChoisi = (int) old('deposit_pct', $plan['apport_pct']);
    $dureeChoisie = (int) old('duration', $plan['duree']);
    $rythmeChoisi = old('rhythm', $plan['rythme']);
@endphp

<div class="modes">
    <label class="mode">
        <input type="radio" name="mode" value="comptant" @checked($modeChoisi === 'comptant')>
        <b>Comptant</b>
        <span class="montant chiffres">{{ fcfa($prix) }}</span>
        <span class="detail">Vous payez en une fois. C'est le prix le plus bas.</span>
    </label>

    <label class="mode">
        <input type="radio" name="mode" value="epargne" @checked($modeChoisi === 'epargne')>
        <b>Épargne-achat</b>
        <span class="montant chiffres">{{ fcfa($prix) }}</span>
        <span class="detail">Même prix que le comptant. Vous versez petit à petit et vous êtes livré dès <span class="chiffres">{{ fcfa($epargne['seuil']) }}</span> versés.</span>
    </label>

    @if($creditPossible)
        <label class="mode">
            <input type="radio" name="mode" value="credit" @checked($modeChoisi === 'credit')>
            <b>Paiement progressif</b>
            <span class="montant chiffres" data-sortie="credit-total">{{ fcfa($plan['total']) }}</span>
            <span class="detail">Un apport aujourd'hui, le reste par jour, par semaine ou par mois. Livré dès l'apport payé.</span>
        </label>
    @else
        <div class="mode indisponible">
            <span></span>
            <b>Paiement progressif</b>
            <span class="montant">Non proposé</span>
            <span class="detail">Disponible à partir de {{ fcfa($reglages['montant_minimum']) }} d'achat. L'épargne-achat reste possible.</span>
        </div>
    @endif
</div>
@error('mode')<p class="erreur">{{ $message }}</p>@enderror

<div class="panneau" data-panneau="epargne">
    <p class="groupe-titre">Comment se passe l'épargne-achat</p>
    <div class="recap recap-clair">
        <dl>
            <dt>Premier versement, dès</dt><dd class="chiffres">{{ fcfa($epargne['premier_versement']) }}</dd>
            <dt>Produit livré quand vous avez versé</dt><dd class="fort chiffres" data-sortie="epargne-seuil">{{ fcfa($epargne['seuil']) }}</dd>
            <dt>Reste à payer après la livraison</dt><dd class="chiffres" data-sortie="epargne-solde">{{ fcfa($epargne['solde']) }}</dd>
            <hr>
            <dt>Coût total</dt><dd class="chiffres">{{ fcfa($prix) }}</dd>
        </dl>
        <p class="petit">Vous versez quand vous voulez, sans frais et sans dossier.</p>
    </div>
</div>

@if($creditPossible)
    <div class="panneau" data-panneau="credit">
        <p class="groupe-titre">Apport de départ</p>
        <div class="choix">
            @foreach($reglages['apports'] as $apport)
                <label><input type="radio" name="deposit_pct" value="{{ $apport }}" @checked($apportChoisi === $apport)><span>{{ $apport }} %</span></label>
            @endforeach
        </div>

        <p class="groupe-titre">Durée</p>
        <div class="choix">
            @foreach($reglages['majorations'] as $duree => $taux)
                <label><input type="radio" name="duration" value="{{ $duree }}" @checked($dureeChoisie === $duree)><span>{{ $duree }} mois</span></label>
            @endforeach
        </div>

        <p class="groupe-titre">Je paie</p>
        <div class="choix">
            @foreach($reglages['rythmes'] as $cle => $rythmeOption)
                <label><input type="radio" name="rhythm" value="{{ $cle }}" @checked($rythmeChoisi === $cle)><span>{{ $rythmeOption['label'] }}</span></label>
            @endforeach
        </div>

        <div class="recap" aria-live="polite">
            <dl>
                <dt>Apport à payer aujourd'hui</dt><dd class="chiffres" data-sortie="credit-apport">{{ fcfa($plan['apport']) }}</dd>
                <dt>Ensuite, chaque <span data-sortie="credit-mot">{{ $reglages['rythmes'][$plan['rythme']]['mot'] }}</span></dt><dd class="fort chiffres" data-sortie="credit-echeance">{{ fcfa($plan['echeance']) }}</dd>
                <dt>Pendant</dt><dd class="chiffres" data-sortie="credit-nombre">{{ $plan['nombre'] }} paiement{{ $plan['nombre'] > 1 ? 's' : '' }}</dd>
                <hr>
                <dt>Prix comptant</dt><dd class="chiffres">{{ fcfa($prix) }}</dd>
                <dt>Frais de paiement progressif</dt><dd class="chiffres" data-sortie="credit-frais">{{ fcfa($plan['frais']) }}</dd>
                <dt>Coût total</dt><dd class="chiffres" data-sortie="credit-total">{{ fcfa($plan['total']) }}</dd>
            </dl>
            <p class="petit">Le dernier paiement est ajusté pour arriver exactement au coût total. Sous réserve d'acceptation de votre dossier.</p>
        </div>
    </div>
@endif
