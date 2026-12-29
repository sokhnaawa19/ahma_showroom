{{-- MODÈLE à compléter et à faire valider par un juriste avant la mise en ligne (en particulier les articles sur le paiement progressif). --}}
@extends('layouts.app')

@section('titre', 'Conditions générales de vente — Ahma Showroom')
@section('description', 'Conditions de vente d\'Ahma Showroom : commande, prix, paiement comptant, épargne-achat, paiement progressif, livraison, garantie et réclamations.')

@php
    $s = config('ahma.societe');
    $credit = config('ahma.credit');
    $seuil = (int) round(config('ahma.epargne.seuil_livraison') * 100);
@endphp

@section('contenu')
<div class="wrap page etroit legal">
    @include('partials.legal', ['titre' => 'Conditions générales de vente'])

    <h2>1. Objet</h2>
    <p>Ces conditions s'appliquent à toutes les commandes passées sur ahmashowroom.com auprès de {{ $s['raison_sociale'] }} (« Ahma »). Passer commande vaut acceptation de ces conditions.</p>

    <h2>2. Produits et prix</h2>
    <p>Les prix sont affichés en francs CFA, toutes taxes comprises, hors frais de livraison. Le prix comptant est toujours affiché. Le prix applicable est celui affiché au moment de la commande.</p>

    <h2>3. Commande</h2>
    <p>La commande est enregistrée quand vous cliquez sur « Confirmer ma commande ». Elle devient définitive après sa confirmation par un conseiller Ahma ou après réception de votre premier paiement. Ahma peut refuser une commande en cas d'indisponibilité du produit ou d'informations inexactes.</p>

    <h2>4. Achat comptant</h2>
    <p>Le prix est réglé en une fois, par Wave ou Orange Money, ou en espèces à la livraison quand cette option est proposée.</p>

    <h2>5. Épargne-achat</h2>
    <p>Vous versez le prix comptant en plusieurs fois, à votre rythme et sans frais. Le produit est livré lorsque {{ $seuil }} % du prix ont été versés ; le solde est réglé ensuite selon l'échéancier convenu.</p>
    <p>[À compléter : délai maximum pour atteindre le seuil, conditions de remboursement des versements en cas d'abandon, sort du prix si le produit n'est plus disponible.]</p>

    <h2>6. Paiement progressif</h2>
    <p>Le paiement progressif est proposé à partir de {{ fcfa($credit['montant_minimum']) }} d'achat, après étude de votre dossier et sur présentation d'une pièce d'identité. Vous réglez un apport, puis des échéances par jour, par semaine ou par mois, sur {{ implode(', ', array_keys($credit['majorations'])) }} mois.</p>
    <p>Des frais s'ajoutent au prix comptant selon la durée choisie. L'apport, le montant et le nombre des échéances, les frais et le coût total vous sont indiqués avant la confirmation de la commande et figurent dans votre suivi de commande.</p>
    <p>[À compléter avec votre juriste : conditions d'acceptation, conséquences d'un retard de paiement, réserve de propriété, remboursement anticipé, conformité à la réglementation applicable au crédit.]</p>

    <h2>7. Livraison</h2>
    <p>Ahma livre au Sénégal, à l'adresse indiquée à la commande. Les frais dépendent de la zone :</p>
    <table class="tableau">
        <tbody>
            @foreach(config('ahma.zones') as $zone)
                <tr><th>{{ $zone['label'] }}</th><td class="droite chiffres">{{ fcfa($zone['frais']) }}</td></tr>
            @endforeach
        </tbody>
    </table>
    <p>Le colis est ouvert en votre présence. Vérifiez le produit avant de signer le bon de livraison et signalez immédiatement tout défaut au livreur.</p>
    <p>[À compléter : délais de livraison par zone.]</p>

    <h2>8. Garantie et service après-vente</h2>
    <p>Chaque produit est garanti pour la durée indiquée sur sa fiche et sur votre facture. La garantie couvre les pannes dans des conditions normales d'utilisation. En cas de panne, contactez le service après-vente sur WhatsApp avec votre numéro de commande.</p>
    <p>[À compléter : exclusions de garantie, prise en charge des surtensions, délais de réparation ou de remplacement.]</p>

    <h2>9. Retours et annulation</h2>
    <p>[À compléter : conditions et délai dans lesquels une commande peut être annulée ou un produit retourné, et modalités de remboursement.]</p>

    <h2>10. Réclamations et litiges</h2>
    <p>Pour toute réclamation, écrivez-nous sur WhatsApp au {{ config('ahma.contact.telephone') }} ou à {{ config('ahma.contact.email') }}. Nous cherchons d'abord une solution amiable. Ces conditions sont soumises au droit sénégalais.</p>
</div>
@endsection
