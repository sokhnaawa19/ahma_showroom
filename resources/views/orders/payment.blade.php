@extends('layouts.app')

@section('titre', 'Paiement — Ahma Showroom')
@section('robots', 'noindex, nofollow')

@section('contenu')
<div class="wrap page etroit">
    <span class="pill">Paiement</span>
    @if($payment->status === 'paye')
        <h1>Paiement reçu, merci.</h1>
        <p class="chapo">Nous avons bien reçu <b>{{ fcfa($payment->amount) }}</b> pour la commande {{ $payment->order->reference }}.</p>
    @elseif($payment->status === 'echoue')
        <h1>Le paiement n'a pas abouti.</h1>
        <p class="chapo">Rien n'a été débité. Vous pouvez réessayer depuis le suivi de votre commande.</p>
    @else
        <h1>Paiement en cours de confirmation.</h1>
        <p class="chapo">Si vous avez validé le paiement sur votre téléphone, il apparaîtra dans le suivi de votre commande d'ici quelques minutes. Si vous l'avez annulé, rien n'a été débité.</p>
    @endif

    <div class="bloc" style="margin-top:30px">
        <table class="tableau">
            <tbody>
                <tr><th>Commande</th><td class="droite">{{ $payment->order->reference }}</td></tr>
                <tr><th>Déjà payé</th><td class="droite chiffres">{{ fcfa($payment->order->amount_paid) }}</td></tr>
                <tr><th>Reste à payer</th><td class="droite chiffres">{{ fcfa($payment->order->remaining()) }}</td></tr>
            </tbody>
        </table>
        <div class="actions">
            <a class="btn" href="{{ route('tracking') }}">Suivre ma commande</a>
            <a class="btn btn-clair" href="{{ wa_lien('Bonjour Ahma, question sur le paiement de la commande '.$payment->order->reference) }}" target="_blank" rel="noopener">Une question ?</a>
        </div>
    </div>
</div>
@endsection
