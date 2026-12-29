{{-- Bouton « payer en ligne » : n'apparaît que si une passerelle de paiement est réglée. Variables : $order, $montant. --}}
@if(\App\Support\PaymentGateway::enLigne() && $order->status !== 'annulee' && $order->remaining() > 0 && $montant > 0)
    <form class="encart" action="{{ route('payment.start', $order) }}" method="post" style="margin:16px 0">
        @csrf
        <div class="champ-groupe" style="margin-bottom:10px">
            <label for="amount-{{ $order->reference }}">Payer en ligne (FCFA)</label>
            <input class="champ" id="amount-{{ $order->reference }}" name="amount" type="number" inputmode="numeric" min="100" max="{{ $order->remaining() }}" step="1" value="{{ $montant }}" required>
            <span class="aide">Vous pouvez payer plus pour avancer. Reste à payer : {{ fcfa($order->remaining()) }}.</span>
        </div>
        <button class="btn btn-large" type="submit">Payer maintenant</button>
    </form>
@endif
