@extends('layouts.admin')

@section('titre', 'Commande '.$order->reference)

@section('contenu')
<p class="petit"><a href="{{ route('admin.orders.index') }}">← Toutes les commandes</a></p>
<div class="tete" style="margin-top:10px">
    <h1>Commande {{ $order->reference }}</h1>
    <span class="statut statut-{{ $order->status }}">{{ $order->statusLabel() }}</span>
</div>

<div class="deux-colonnes" style="margin-top:0">
    <div class="blocs">
        <div class="bloc">
            <h2>Client</h2>
            <table class="tableau">
                <tbody>
                    <tr><th>Nom</th><td>{{ $order->customer_name }}</td></tr>
                    <tr><th>Téléphone</th><td><a class="lien" href="https://wa.me/{{ strlen($order->phone) === 9 ? '221'.$order->phone : $order->phone }}" target="_blank" rel="noopener">{{ $order->phone }} (WhatsApp)</a></td></tr>
                    <tr><th>Adresse</th><td>{{ $order->address ?: '—' }}</td></tr>
                    <tr><th>Message du client</th><td>{{ $order->note ?: '—' }}</td></tr>
                    <tr><th>Commandé le</th><td>{{ $order->created_at->format('d/m/Y à H:i') }}</td></tr>
                </tbody>
            </table>
        </div>

        <form class="bloc" action="{{ route('admin.orders.update', $order) }}" method="post">
            @csrf
            @method('PATCH')
            <h2>Mettre à jour</h2>
            <div class="deux">
                <div class="champ-groupe">
                    <label for="status">Statut</label>
                    <select class="champ" id="status" name="status">
                        @foreach($statuses as $cle => $libelle)
                            <option value="{{ $cle }}" @selected(old('status', $order->status) === $cle)>{{ $libelle }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="champ-groupe">
                    <label for="amount_paid">Montant déjà encaissé (FCFA)</label>
                    <input class="champ" id="amount_paid" name="amount_paid" type="number" inputmode="numeric" min="0" max="{{ $order->total }}" step="1" value="{{ old('amount_paid', $order->amount_paid) }}">
                    <span class="aide">Total de tous les versements reçus. Le client le voit dans « Mes commandes ».</span>
                </div>
            </div>
            <div class="jauge"><i style="width:{{ $order->paidPercent() }}%"></i></div>
            <p class="petit chiffres">{{ fcfa($order->amount_paid) }} encaissés sur {{ fcfa($order->total) }} — reste {{ fcfa($order->remaining()) }}</p>
            <button class="btn" type="submit" style="margin-top:16px">Enregistrer</button>
            <p class="petit" style="margin-top:10px">Un SMS prévient le client à chaque changement de statut (si les SMS sont activés).</p>
        </form>

        <div class="bloc">
            <h2>Prévenir le client</h2>
            <a class="btn btn-clair" href="{{ route('invoice', $order) }}" target="_blank" rel="noopener" style="margin:0 8px 8px 0">Facture (PDF)</a>
            <a class="btn btn-clair" href="https://wa.me/{{ strlen($order->phone) === 9 ? '221'.$order->phone : $order->phone }}?text={{ rawurlencode(\App\Support\Notifier::messageWhatsApp($order)) }}" target="_blank" rel="noopener">{!! icone('bulle', 18) !!} Envoyer le statut sur WhatsApp</a>
        </div>

        @if($order->payments->isNotEmpty())
            <div class="bloc">
                <h2>Paiements en ligne</h2>
                <table class="tableau">
                    <tbody>
                        @foreach($order->payments as $payment)
                            <tr>
                                <th>{{ $payment->created_at->format('d/m/Y H:i') }} — {{ ucfirst($payment->provider) }}</th>
                                <td class="droite chiffres">{{ fcfa($payment->amount) }} · {{ ['paye' => 'payé', 'echoue' => 'échoué', 'en_attente' => 'en attente'][$payment->status] ?? $payment->status }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <aside class="resume">
        <h2>Détail</h2>
        @include('partials.commande', ['order' => $order])
    </aside>
</div>
@endsection
