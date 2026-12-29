{{-- Facture : mise en page en tableaux et styles simples, pour être convertie en PDF. --}}
@php
    $s = config('ahma.societe');
    $f = fn ($n) => number_format((float) $n, 0, ',', ' ').' FCFA';
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>{{ $payee ? 'Facture' : 'Bon de commande' }} {{ $order->reference }}</title>
<style>
    @page { margin: 28mm 18mm 22mm; }
    body { font-family: "DejaVu Sans", Arial, sans-serif; font-size: 11px; color: #12221d; line-height: 1.5; }
    table { width: 100%; border-collapse: collapse; }
    h1 { font-size: 24px; margin: 0; color: #075c4b; }
    .gris { color: #66716c; }
    .droite { text-align: right; }
    .entete td { vertical-align: top; padding-bottom: 22px; }
    .parties td { vertical-align: top; width: 50%; padding: 14px; background: #f6f7f3; }
    .lignes { margin-top: 22px; }
    .lignes th { text-align: left; background: #075c4b; color: #fff; padding: 8px 10px; font-size: 10px; text-transform: uppercase; }
    .lignes td { padding: 9px 10px; border-bottom: 1px solid #e1e4dd; }
    .totaux { margin-top: 14px; width: 55%; margin-left: 45%; }
    .totaux td { padding: 6px 10px; }
    .totaux .fort td { font-size: 14px; font-weight: bold; border-top: 2px solid #075c4b; }
    .encart { margin-top: 22px; padding: 12px 14px; background: #e0eee9; }
    .pied { margin-top: 30px; font-size: 9px; color: #66716c; border-top: 1px solid #e1e4dd; padding-top: 10px; }
</style>
</head>
<body>
<table class="entete">
    <tr>
        <td>
            @if($logo)<img src="{{ $logo }}" alt="Ahma" style="height:34px">@else<h1>Ahma</h1>@endif
            <div class="gris" style="margin-top:6px">{{ texte('slogan') }}</div>
        </td>
        <td class="droite">
            <h1>{{ $payee ? 'Facture' : 'Bon de commande' }}</h1>
            <div>N° {{ $order->reference }}</div>
            <div class="gris">du {{ $order->created_at->format('d/m/Y') }}</div>
        </td>
    </tr>
</table>

<table class="parties">
    <tr>
        <td>
            <b>{{ $s['raison_sociale'] }}</b><br>
            {{ config('ahma.contact.adresse') }}<br>
            NINEA : {{ $s['ninea'] }} — RCCM : {{ $s['rccm'] }}<br>
            {{ config('ahma.contact.telephone') }} — {{ config('ahma.contact.email') }}
        </td>
        <td>
            <b>Client</b><br>
            {{ $order->customer_name }}<br>
            {{ $order->phone }}@if($order->email) — {{ $order->email }}@endif<br>
            {{ $order->address }}
        </td>
    </tr>
</table>

<table class="lignes">
    <tr><th>Désignation</th><th class="droite">Prix unitaire</th><th class="droite">Quantité</th><th class="droite">Montant</th></tr>
    @foreach($order->items as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td class="droite">{{ $f($item->unit_price) }}</td>
            <td class="droite">{{ $item->quantity }}</td>
            <td class="droite">{{ $f($item->unit_price * $item->quantity) }}</td>
        </tr>
    @endforeach
</table>

<table class="totaux">
    <tr><td>Sous-total</td><td class="droite">{{ $f($order->subtotal) }}</td></tr>
    @if($order->discount > 0)<tr><td>Code promo {{ $order->coupon_code }}</td><td class="droite">- {{ $f($order->discount) }}</td></tr>@endif
    @if($order->credit_fee > 0)<tr><td>Frais de paiement progressif</td><td class="droite">{{ $f($order->credit_fee) }}</td></tr>@endif
    <tr><td>Livraison</td><td class="droite">{{ $f($order->delivery_fee) }}</td></tr>
    <tr class="fort"><td>Total</td><td class="droite">{{ $f($order->total) }}</td></tr>
    <tr><td>Déjà payé</td><td class="droite">{{ $f($order->amount_paid) }}</td></tr>
    <tr><td><b>Reste à payer</b></td><td class="droite"><b>{{ $f($order->remaining()) }}</b></td></tr>
</table>

<div class="encart">
    <b>Façon d'acheter : {{ $order->modeLabel() }}</b>
    @if($order->mode === 'credit')
        — apport de {{ $f($order->due_now) }} (livraison comprise), puis {{ $order->installments_count }} paiements de {{ $f($order->installment) }}
        par {{ config('ahma.credit.rythmes')[$order->rhythm]['mot'] ?? $order->rhythm }}, sur {{ $order->duration }} mois.
    @endif
    <br>Moyen de paiement : {{ config('ahma.paiements')[$order->payment_method] ?? $order->payment_method }}.
</div>

<div class="pied">
    {{ $s['raison_sociale'] }} — {{ $s['forme'] }} — NINEA {{ $s['ninea'] }} — RCCM {{ $s['rccm'] }}. Document édité le {{ now()->format('d/m/Y') }} sur ahmashowroom.com.
</div>
</body>
</html>
