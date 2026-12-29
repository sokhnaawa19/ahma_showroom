@extends('layouts.app')

@section('titre', 'Suivre ma commande — Ahma Showroom')

@section('robots', 'noindex, nofollow')

@section('contenu')
<div class="wrap page">
    <span class="pill">Mes commandes</span>
    <h1>Suivez votre commande.</h1>
    <p class="chapo">Entrez le numéro reçu à la commande et le téléphone utilisé. Vous voyez où en sont la livraison et vos paiements.</p>

    <div class="deux-colonnes">
        <div class="blocs">
            <form class="bloc" action="{{ route('tracking.find') }}" method="post">
                @csrf
                <div class="deux">
                    <div class="champ-groupe">
                        <label for="reference">Numéro de commande</label>
                        <input class="champ @error('reference') invalide @enderror" id="reference" name="reference" value="{{ old('reference', $order->reference ?? '') }}" placeholder="AH-XXXXXX" autocapitalize="characters" required>
                        @error('reference')<span class="erreur">{{ $message }}</span>@enderror
                    </div>
                    <div class="champ-groupe">
                        <label for="phone">Téléphone</label>
                        <input class="champ @error('phone') invalide @enderror" id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone') }}" placeholder="77 000 00 00" required>
                        @error('phone')<span class="erreur">{{ $message }}</span>@enderror
                    </div>
                </div>
                <button class="btn" type="submit">Voir ma commande</button>
            </form>

            @if($searched && ! $order)
                <div class="vide">
                    <b>Nous ne trouvons pas cette commande.</b>
                    Vérifiez le numéro et le téléphone. Si le problème continue, écrivez-nous.
                    <div><a class="btn" href="{{ wa_lien('Bonjour Ahma, je n\'arrive pas à retrouver ma commande.') }}" target="_blank" rel="noopener">Demander sur WhatsApp</a></div>
                </div>
            @endif

            @if($order)
                <div class="bloc">
                    <div class="tete" style="margin-bottom:18px">
                        <div><p class="petit">Commande du {{ $order->created_at->format('d/m/Y') }}</p><p class="reference" style="font-size:30px">{{ $order->reference }}</p></div>
                        <span class="statut statut-{{ $order->status }}">{{ $order->statusLabel() }}</span>
                    </div>

                    @if($order->status === 'annulee')
                        <p>Cette commande a été annulée. Une question ? <a class="lien" href="{{ wa_lien('Bonjour Ahma, question sur la commande '.$order->reference) }}" target="_blank" rel="noopener">Écrivez-nous</a></p>
                    @else
                        @php
                            $ordre = ['nouvelle', 'confirmee', 'preparation', 'livraison', 'livree'];
                            $position = array_search($order->status, $ordre, true);
                        @endphp
                        <ol class="suivi-etapes">
                            @foreach($ordre as $rang => $etape)
                                <li class="{{ $rang <= $position ? 'fait' : '' }} {{ $rang === $position ? 'actuel' : '' }}">{{ config('ahma.statuts')[$etape] }}</li>
                            @endforeach
                        </ol>
                    @endif
                </div>

                @if($order->status !== 'annulee')
                    <div class="bloc">
                        <h2>Vos paiements</h2>
                        <div class="jauge" role="img" aria-label="{{ $order->paidPercent() }} % payés"><i style="width:{{ $order->paidPercent() }}%"></i></div>
                        @if($order->mode === 'epargne')
                            @php $pourcentSeuil = (int) round(config('ahma.epargne.seuil_livraison') * 100); @endphp
                            <div class="jauge-repere"><span style="left:{{ $pourcentSeuil }}%">▲ livraison à {{ $pourcentSeuil }} %</span></div>
                        @endif
                        <table class="tableau" style="margin-top:8px">
                            <tbody>
                                <tr><th>Déjà payé</th><td class="droite chiffres">{{ fcfa($order->amount_paid) }}</td></tr>
                                <tr><th>Reste à payer</th><td class="droite chiffres">{{ fcfa($order->remaining()) }}</td></tr>
                                <tr><th>Coût total</th><td class="droite chiffres">{{ fcfa($order->total) }}</td></tr>
                            </tbody>
                        </table>
                        @include('partials.payer', ['order' => $order, 'montant' => $order->installment ? min($order->installment, $order->remaining()) : $order->remaining()])
                    </div>
                @endif
            @endif
        </div>

        @if($order)
            <aside class="resume">
                <h2>Détail</h2>
                @include('partials.commande', ['order' => $order])
            </aside>
        @else
            <aside class="bloc">
                {!! icone('bulle', 30, 'ico-titre') !!}
                <h3>Numéro perdu ?</h3>
                <p>Écrivez-nous sur WhatsApp avec le téléphone utilisé pour commander : nous retrouvons votre commande.</p>
                <a class="lien" href="{{ wa_lien('Bonjour Ahma, j\'ai perdu mon numéro de commande.') }}" target="_blank" rel="noopener" style="margin-top:12px">Ouvrir WhatsApp {!! icone('fleche') !!}</a>
            </aside>
        @endif
    </div>
</div>
@endsection
