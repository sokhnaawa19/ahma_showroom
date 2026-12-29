{{-- Détail chiffré d'une commande (confirmation et suivi). Variable : $order. --}}
<ul class="articles">
    @foreach($order->items as $item)
        <li><span>{{ $item->quantity }} × {{ $item->name }}</span><span class="chiffres">{{ fcfa($item->unit_price * $item->quantity) }}</span></li>
    @endforeach
</ul>
<dl>
    <dt>Façon d'acheter</dt><dd>{{ $order->modeLabel() }}</dd>
    <dt>Moyen de paiement</dt><dd>{{ config('ahma.paiements')[$order->payment_method] ?? $order->payment_method }}</dd>
    <dt>Livraison</dt><dd>{{ config('ahma.zones')[$order->zone]['label'] ?? $order->zone }}</dd>
    <hr>
    <dt>Sous-total, prix comptant</dt><dd class="chiffres">{{ fcfa($order->subtotal) }}</dd>
    @if($order->discount > 0)
        <dt>Code promo {{ $order->coupon_code }}</dt><dd class="chiffres">− {{ fcfa($order->discount) }}</dd>
    @endif
    @if($order->credit_fee > 0)
        <dt>Frais de paiement progressif</dt><dd class="chiffres">{{ fcfa($order->credit_fee) }}</dd>
    @endif
    <dt>Livraison</dt><dd class="chiffres">{{ $order->delivery_fee > 0 ? fcfa($order->delivery_fee) : 'Gratuit' }}</dd>
    <dt>Coût total</dt><dd class="chiffres total">{{ fcfa($order->total) }}</dd>
    @if($order->mode === 'credit')
        <hr>
        <dt>Apport ({{ $order->deposit_pct }} %) et livraison</dt><dd class="chiffres">{{ fcfa($order->due_now) }}</dd>
        <dt>Puis chaque {{ config('ahma.credit.rythmes')[$order->rhythm]['mot'] ?? $order->rhythm }}</dt><dd class="chiffres">{{ fcfa($order->installment) }}</dd>
        <dt>Nombre de paiements</dt><dd class="chiffres">{{ $order->installments_count }}, sur {{ $order->duration }} mois</dd>
    @endif
</dl>
