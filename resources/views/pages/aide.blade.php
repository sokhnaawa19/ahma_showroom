@extends('layouts.app')

@section('titre', 'Aide : paiement, livraison, garantie — Ahma Showroom')
@section('description', 'Comment payer comptant, en épargne-achat ou à votre rythme, frais de livraison au Sénégal, garantie et service après-vente Ahma.')

@section('contenu')
<div class="wrap page etroit">
    <span class="pill">Aide</span>
    <h1>Avant, pendant ou après l'achat.</h1>
    <p class="chapo">Les réponses aux questions les plus fréquentes. Pour le reste, écrivez-nous sur WhatsApp : une personne vous répond.</p>
    <p style="margin-top:20px"><a class="btn" href="{{ wa_lien('Bonjour Ahma, j\'ai une question.') }}" target="_blank" rel="noopener">{!! icone('bulle', 18) !!} Poser ma question</a></p>

    <h2 class="faq-titre">Acheter et payer</h2>
    <div class="faq">
        <details>
            <summary>Quelles sont les façons de payer ?</summary>
            <p>Comptant, en épargne-achat ou en paiement progressif. Ahma est une boutique 100 % en ligne : les règlements se font par Wave ou Orange Money. Pour un achat comptant, vous pouvez aussi payer en espèces à la livraison.</p>
        </details>
        <details>
            <summary>Le prix est-il le même au comptant et en paiement progressif ?</summary>
            <p>Non. Le prix comptant est le plus bas. En paiement progressif, des frais s'ajoutent selon la durée choisie. Le coût total est toujours affiché sur la fiche du produit et avant la confirmation de la commande.</p>
        </details>
        <details>
            <summary>Dois-je payer sur le site ?</summary>
            <p>Non. Vous passez commande sur le site, puis un conseiller Ahma vous contacte pour confirmer et vous indiquer comment régler. Ne payez jamais une personne qui ne figure pas dans notre page « Vérifier mon vendeur ».</p>
        </details>
    </div>

    <h2 class="faq-titre">Paiement progressif</h2>
    <div class="faq">
        <details>
            <summary>Comment fonctionne le paiement progressif ?</summary>
            <p>Vous réglez un apport au départ ({{ implode(', ', config('ahma.credit.apports')) }} % au choix), puis le reste par jour, par semaine ou par mois, sur {{ implode(', ', array_keys(config('ahma.credit.majorations'))) }} mois. Il est proposé à partir de {{ fcfa(config('ahma.credit.montant_minimum')) }} d'achat, après étude de votre dossier.</p>
        </details>
        <details>
            <summary>Que se passe-t-il si j'ai un retard ?</summary>
            <p>Prévenez-nous le plus tôt possible. Nous commençons toujours par un rappel et un délai pour trouver une solution avec vous.</p>
        </details>
        <details>
            <summary>Qu'est-ce que l'épargne-achat ?</summary>
            <p>Vous versez petit à petit au prix comptant, sans frais. Dès {{ (int) round(config('ahma.epargne.seuil_livraison') * 100) }} % versés, nous livrons le produit et vous finissez de payer. <a class="lien" href="{{ route('epargne') }}">En savoir plus</a></p>
        </details>
    </div>

    <h2 class="faq-titre">Livraison, garantie et SAV</h2>
    <div class="faq">
        <details>
            <summary>Combien coûte la livraison ?</summary>
            <p>
                @foreach(config('ahma.zones') as $zone)
                    {{ $zone['label'] }} : {{ $zone['frais'] > 0 ? fcfa($zone['frais']) : 'gratuit' }}.
                @endforeach
            </p>
        </details>
        <details>
            <summary>Puis-je vérifier le produit à la livraison ?</summary>
            <p>Oui. Le colis est ouvert devant vous, et vous vérifiez le produit avec le livreur avant de signer.</p>
        </details>
        <details>
            <summary>Comment marche la garantie ?</summary>
            <p>La durée de garantie est indiquée sur la fiche de chaque produit et sur votre facture. En cas de panne, contactez le SAV sur WhatsApp avec votre numéro de commande.</p>
        </details>
        <details>
            <summary>Comment savoir si un vendeur ou un livreur travaille pour Ahma ?</summary>
            <p>Demandez-lui son code et saisissez-le dans <a class="lien" href="{{ route('vendeur') }}">Vérifier mon vendeur</a>.</p>
        </details>
    </div>

    <p style="margin-top:30px"><a class="lien" href="{{ route('cgv') }}">Lire les conditions générales de vente {!! icone('fleche') !!}</a></p>
</div>
@endsection
