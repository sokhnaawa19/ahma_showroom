@extends('layouts.app')

@section('titre', 'Commande '.$order->reference.' enregistrée — Ahma Showroom')

@section('robots', 'noindex, nofollow')

@section('contenu')
<div class="wrap page">
    <span class="pill">Commande enregistrée</span>
    <h1>Merci {{ explode(' ', $order->customer_name)[0] }}, c'est noté.</h1>
    @include('partials.voix', ['cle' => 'commande'])
    <p class="chapo">Gardez bien votre numéro de commande : avec votre téléphone, il vous permet de suivre votre achat.</p>

    <div class="deux-colonnes">
        <div class="blocs">
            <div class="bloc">
                <p class="petit">Votre numéro de commande</p>
                <p class="reference">{{ $order->reference }}</p>
                <div class="recap recap-clair" style="margin-top:18px">
                    <dl>
                        <dt>
                            @if($order->mode === 'credit') Apport et livraison à régler pour démarrer
                            @elseif($order->mode === 'epargne') Premier versement, à partir de
                            @else Montant à régler
                            @endif
                        </dt>
                        <dd class="fort chiffres">{{ fcfa($order->due_now) }}</dd>
                    </dl>
                    <p class="petit">Rien n'a été débité. Le paiement se fait avec un conseiller Ahma, jamais avec un inconnu.</p>
                </div>
            </div>

            <div class="bloc">
                <h2>La suite</h2>
                <ol class="suivi-etapes">
                    <li class="fait">Votre commande est enregistrée.</li>
                    <li>Un conseiller vous appelle ou vous écrit sur WhatsApp au {{ $order->phone }} pour la confirmer.</li>
                    @if($order->mode === 'comptant')
                        <li>Vous réglez par {{ config('ahma.paiements')[$order->payment_method] ?? 'le moyen choisi' }}.</li>
                        <li>Nous livrons, et le colis est ouvert devant vous.</li>
                    @elseif($order->mode === 'epargne')
                        <li>Vous faites votre premier versement, puis vous versez à votre rythme.</li>
                        <li>Dès {{ fcfa(\App\Support\Pricing::epargne($order->subtotal - $order->discount)['seuil']) }} versés, nous livrons votre produit.</li>
                    @else
                        <li>Vous présentez votre pièce d'identité et vous réglez l'apport.</li>
                        <li>Nous livrons, puis vous payez {{ fcfa($order->installment) }} chaque {{ config('ahma.credit.rythmes')[$order->rhythm]['mot'] ?? '' }}.</li>
                    @endif
                </ol>
                @include('partials.payer', ['order' => $order, 'montant' => max(0, min($order->remaining(), $order->due_now - $order->amount_paid))])
                <div class="actions">
                    <a class="btn" href="{{ wa_lien('Bonjour Ahma, je confirme ma commande '.$order->reference.'.') }}" target="_blank" rel="noopener">{!! icone('bulle', 18) !!} Confirmer sur WhatsApp</a>
                    <a class="btn btn-clair" href="{{ route('tracking') }}">Suivre ma commande</a>
                    <a class="btn btn-clair" href="{{ route('invoice', $order) }}" target="_blank" rel="noopener">Bon de commande (PDF)</a>
                </div>
            </div>
        </div>

        <aside class="resume">
            <h2>Votre commande</h2>
            @include('partials.commande', ['order' => $order])
        </aside>
    </div>
</div>
@endsection
