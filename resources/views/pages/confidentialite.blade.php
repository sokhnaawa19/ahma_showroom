{{-- MODÈLE à compléter et à faire valider par un juriste avant la mise en ligne (déclaration auprès de la CDP). --}}
@extends('layouts.app')

@section('titre', 'Politique de confidentialité — Ahma Showroom')

@php $s = config('ahma.societe'); @endphp

@section('contenu')
<div class="wrap page etroit legal">
    @include('partials.legal', ['titre' => 'Politique de confidentialité'])

    <h2>Qui traite vos données</h2>
    <p>{{ $s['raison_sociale'] }}, éditeur du site ahmashowroom.com, est responsable du traitement de vos données personnelles.</p>

    <h2>Quelles données, et pourquoi</h2>
    <table class="tableau">
        <tbody>
            <tr><th>Nom, téléphone, adresse de livraison</th><td>Préparer, livrer et suivre votre commande</td></tr>
            <tr><th>Détail de vos commandes et de vos paiements</th><td>Tenir votre échéancier, la garantie et la comptabilité</td></tr>
            <tr><th>Pièce d'identité (paiement progressif uniquement)</th><td>Étudier votre dossier</td></tr>
            <tr><th>Mot de passe de votre compte</th><td>Protéger l'accès à votre compte ; il est enregistré chiffré</td></tr>
            <tr><th>Messages et avis</th><td>Vous répondre et publier les avis validés</td></tr>
        </tbody>
    </table>
    <p>Nous ne vendons pas vos données. Elles sont transmises uniquement à nos livreurs et à nos prestataires de paiement et d'envoi de SMS, pour l'exécution de votre commande.</p>

    <h2>Cookies et mesure d'audience</h2>
    <p>Le site utilise un cookie nécessaire à son fonctionnement (panier, connexion).@if(config('ahma.analytics')) Il utilise aussi Google Analytics pour mesurer sa fréquentation.@endif</p>

    <h2>Durée de conservation</h2>
    <p>[À compléter : durées de conservation des commandes, des dossiers de paiement progressif et des comptes inactifs.]</p>

    <h2>Vos droits</h2>
    <p>Conformément à la loi sénégalaise sur la protection des données à caractère personnel, vous pouvez demander l'accès à vos données, leur rectification ou leur suppression, et vous opposer à leur traitement. Écrivez-nous à {{ config('ahma.contact.email') }} ou sur WhatsApp au {{ config('ahma.contact.telephone') }}. Vous pouvez aussi saisir la Commission de Protection des Données Personnelles (CDP).</p>
    <p>[À compléter : référence de votre déclaration auprès de la CDP.]</p>
</div>
@endsection
