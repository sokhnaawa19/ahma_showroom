{{--
    E-mail de confirmation de commande, aux couleurs du site.
    Mise en page en tableaux et styles écrits sur chaque élément : c'est ce que demandent Gmail, Outlook et Yahoo.
--}}
@php
    $f = fn ($n) => number_format((float) $n, 0, ',', ' ').' FCFA';
    $prenom = explode(' ', trim($order->customer_name))[0];
    $vert = '#075c4b'; $encre = '#12221d'; $gris = '#66716c'; $ligne = '#e1e4dd';
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Votre commande {{ $order->reference }}</title>
</head>
<body style="margin:0;padding:0;background:#f6f7f3;font-family:Arial,Helvetica,sans-serif;color:{{ $encre }};">
<div style="display:none;max-height:0;overflow:hidden;">Commande {{ $order->reference }} bien reçue. À régler pour démarrer : {{ $f($order->due_now) }}.</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f6f7f3;">
<tr><td align="center" style="padding:24px 12px;">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid {{ $ligne }};">

    <tr><td style="background:{{ $vert }};padding:26px 32px;">
        <img src="{{ asset('img/logo-blanc.png') }}" alt="Ahma" height="30" style="display:block;height:30px;border:0;">
    </td></tr>

    <tr><td style="padding:34px 32px 8px;">
        <span style="display:inline-block;background:#e0eee9;color:{{ $vert }};border-radius:99px;padding:6px 12px;font-size:11px;font-weight:bold;letter-spacing:1px;text-transform:uppercase;">Commande enregistrée</span>
        <h1 style="margin:16px 0 10px;font-size:30px;line-height:1.1;letter-spacing:-1px;color:{{ $encre }};">Merci {{ $prenom }}, c'est noté.</h1>
        <p style="margin:0;font-size:16px;line-height:1.6;color:{{ $gris }};">Un conseiller Ahma vous contacte au {{ $order->phone }} pour confirmer votre commande. Gardez bien votre numéro : il vous permet de la suivre.</p>
    </td></tr>

    <tr><td style="padding:22px 32px 0;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#e0eee9;border-radius:12px;">
            <tr>
                <td style="padding:18px 20px;">
                    <div style="font-size:12px;color:{{ $gris }};">Numéro de commande</div>
                    <div style="font-size:26px;font-weight:bold;color:{{ $vert }};letter-spacing:1px;">{{ $order->reference }}</div>
                </td>
                <td align="right" style="padding:18px 20px;">
                    <div style="font-size:12px;color:{{ $gris }};">
                        @if($order->mode === 'credit') Apport et livraison @elseif($order->mode === 'epargne') Premier versement, dès @else À régler @endif
                    </div>
                    <div style="font-size:22px;font-weight:bold;color:{{ $encre }};">{{ $f($order->due_now) }}</div>
                </td>
            </tr>
        </table>
    </td></tr>

    <tr><td style="padding:26px 32px 0;">
        <h2 style="margin:0 0 10px;font-size:18px;color:{{ $encre }};">Votre commande</h2>
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;">
            @foreach($order->items as $item)
                <tr>
                    <td style="padding:10px 0;border-bottom:1px solid {{ $ligne }};">{{ $item->quantity }} × {{ $item->name }}</td>
                    <td align="right" style="padding:10px 0;border-bottom:1px solid {{ $ligne }};font-weight:bold;white-space:nowrap;">{{ $f($item->unit_price * $item->quantity) }}</td>
                </tr>
            @endforeach
            <tr><td style="padding:10px 0 4px;color:{{ $gris }};">Sous-total, prix comptant</td><td align="right" style="padding:10px 0 4px;">{{ $f($order->subtotal) }}</td></tr>
            @if($order->discount > 0)
                <tr><td style="padding:4px 0;color:{{ $gris }};">Code promo {{ $order->coupon_code }}</td><td align="right" style="padding:4px 0;">- {{ $f($order->discount) }}</td></tr>
            @endif
            @if($order->credit_fee > 0)
                <tr><td style="padding:4px 0;color:{{ $gris }};">Frais de paiement progressif</td><td align="right" style="padding:4px 0;">{{ $f($order->credit_fee) }}</td></tr>
            @endif
            <tr><td style="padding:4px 0;color:{{ $gris }};">Livraison ({{ config('ahma.zones')[$order->zone]['label'] ?? $order->zone }})</td><td align="right" style="padding:4px 0;">{{ $f($order->delivery_fee) }}</td></tr>
            <tr><td style="padding:12px 0 0;font-size:17px;font-weight:bold;border-top:2px solid {{ $vert }};">Coût total</td><td align="right" style="padding:12px 0 0;font-size:17px;font-weight:bold;border-top:2px solid {{ $vert }};">{{ $f($order->total) }}</td></tr>
        </table>
    </td></tr>

    <tr><td style="padding:22px 32px 0;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:{{ $encre }};border-radius:12px;color:#ffffff;font-size:14px;">
            <tr><td style="padding:18px 20px;line-height:1.7;">
                <b style="font-size:15px;">{{ $order->modeLabel() }}</b><br>
                @if($order->mode === 'credit')
                    Apport de {{ $order->deposit_pct }} %, puis <b style="color:#f5a623;">{{ $f($order->installment) }}</b> chaque {{ config('ahma.credit.rythmes')[$order->rhythm]['mot'] ?? '' }}, pendant {{ $order->installments_count }} paiements ({{ $order->duration }} mois).
                @elseif($order->mode === 'epargne')
                    Vous versez à votre rythme, sans frais. Livraison dès <b style="color:#f5a623;">{{ $f(\App\Support\Pricing::epargne($order->subtotal - $order->discount)['seuil']) }}</b> versés.
                @else
                    Vous réglez en une fois, par {{ config('ahma.paiements')[$order->payment_method] ?? 'le moyen choisi' }}.
                @endif
                <br><span style="color:#b4c1bb;">Livraison : {{ $order->address }}</span>
            </td></tr>
        </table>
    </td></tr>

    <tr><td align="center" style="padding:28px 32px 6px;">
        <a href="{{ route('tracking') }}" style="display:inline-block;background:{{ $vert }};color:#ffffff;text-decoration:none;font-weight:bold;font-size:15px;padding:15px 26px;border-radius:9px;">Suivre ma commande</a>
        <div style="margin-top:14px;font-size:14px;"><a href="{{ $facture }}" style="color:{{ $vert }};font-weight:bold;">Télécharger le bon de commande (PDF)</a></div>
    </td></tr>

    <tr><td style="padding:22px 32px 30px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f5a623;border-radius:12px;">
            <tr><td style="padding:16px 20px;font-size:14px;line-height:1.6;color:{{ $encre }};">
                <b>Une question ?</b> Écrivez-nous sur WhatsApp, en français ou en wolof :
                <a href="{{ wa_lien('Bonjour Ahma, question sur ma commande '.$order->reference) }}" style="color:{{ $encre }};font-weight:bold;">{{ config('ahma.contact.telephone') }}</a>.
                <br>Ne payez jamais une personne dont le code n'est pas vérifié sur notre site.
            </td></tr>
        </table>
    </td></tr>

    <tr><td style="padding:20px 32px;border-top:1px solid {{ $ligne }};font-size:12px;line-height:1.6;color:{{ $gris }};">
        <b style="color:{{ $encre }};">Ahma Showroom</b> — {{ texte('slogan') }}<br>
        {{ config('ahma.contact.adresse') }} · {{ config('ahma.contact.horaires') }}<br>
        <a href="{{ route('home') }}" style="color:{{ $gris }};">ahmashowroom.com</a> ·
        <a href="{{ route('cgv') }}" style="color:{{ $gris }};">Conditions de vente</a>
    </td></tr>
</table>
</td></tr>
</table>
</body>
</html>
