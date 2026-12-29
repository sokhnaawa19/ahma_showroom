@extends('layouts.admin')

@section('titre', 'Tableau de bord')

@section('contenu')
<h1>Tableau de bord</h1>

<div class="stats">
    <div class="stat"><b>{{ $stats['commandes_30j'] }}</b><span>commandes sur 30 jours</span></div>
    <div class="stat"><b class="chiffres">{{ fcfa($stats['montant_30j'], false) }}</b><span>FCFA commandés sur 30 jours</span></div>
    <div class="stat"><b class="chiffres">{{ fcfa($stats['panier_moyen'], false) }}</b><span>FCFA de panier moyen</span></div>
    <div class="stat"><b class="chiffres">{{ fcfa($stats['encaisse'], false) }}</b><span>FCFA encaissés au total</span></div>
    <div class="stat"><b class="chiffres">{{ fcfa($stats['reste'], false) }}</b><span>FCFA restant à encaisser</span></div>
    <div class="stat {{ $stats['retard'] > 0 ? 'stat-alerte' : '' }}"><b class="chiffres">{{ fcfa($stats['retard'], false) }}</b><span>FCFA en retard de paiement</span></div>
    <div class="stat {{ $stats['taux_retard'] >= 10 ? 'stat-alerte' : '' }}"><b>{{ str_replace('.', ',', (string) $stats['taux_retard']) }} %</b><span>des échéances attendues sont en retard</span></div>
    <div class="stat"><b>{{ $stats['a_confirmer'] }}</b><span><a href="{{ route('admin.orders.index', ['statut' => 'nouvelle']) }}">commandes à confirmer</a></span></div>
</div>

<div class="blocs blocs-2">
    <div class="bloc">
        <h2>Commandes des 14 derniers jours</h2>
        <table class="barres">
            <caption class="cache-visuel">Montant commandé par jour, en FCFA</caption>
            <tbody>
                @foreach($jours as $jour)
                    <tr>
                        <th scope="row">{{ $jour['label'] }}</th>
                        <td><span class="barre" style="width:{{ max($jour['montant'] > 0 ? 1 : 0, round($jour['montant'] * 100 / $maximum)) }}%"></span></td>
                        <td class="chiffres">{{ $jour['montant'] > 0 ? fcfa($jour['montant'], false) : '—' }}</td>
                        <td class="petit">{{ $jour['nombre'] ?: '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p class="petit" style="margin-top:10px">Montant en FCFA, puis nombre de commandes.</p>
    </div>

    <div class="blocs">
        <div class="bloc">
            <h2>Façons d'acheter, sur 30 jours</h2>
            <table class="tableau">
                <tbody>
                    @foreach($modes as $mode)
                        <tr><th>{{ $mode['label'] }}</th><td class="droite">{{ $mode['nombre'] }} commande{{ $mode['nombre'] > 1 ? 's' : '' }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="bloc">
            <h2>Les plus vendus, sur 30 jours</h2>
            @if($meilleurs->isEmpty())
                <p>Aucune vente sur la période.</p>
            @else
                <table class="tableau">
                    <tbody>
                        @foreach($meilleurs as $ligne)
                            <tr><th>{{ $ligne->name }}</th><td class="droite chiffres">{{ $ligne->quantite }} × · {{ fcfa($ligne->montant) }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>

<div class="blocs blocs-2" style="margin-top:14px">
    <div class="bloc">
        <h2>Paiements en retard</h2>
        @if($retards->isEmpty())
            <p>Aucun retard : tous les paiements progressifs sont à jour.</p>
        @else
            <table class="tableau">
                <tbody>
                    @foreach($retards as $order)
                        <tr>
                            <th><a class="lien" href="{{ route('admin.orders.show', $order) }}">{{ $order->reference }}</a><br>{{ $order->customer_name }} · {{ $order->phone }}</th>
                            <td class="droite chiffres">
                                {{ fcfa($order->lateAmount()) }}<br>
                                <a class="lien" href="https://wa.me/{{ strlen($order->phone) === 9 ? '221'.$order->phone : $order->phone }}?text={{ rawurlencode('Bonjour '.$order->customer_name.', ici Ahma Showroom. Il reste '.fcfa($order->lateAmount()).' à régler sur votre commande '.$order->reference.'. Un souci ? Dites-nous, on trouve une solution.') }}" target="_blank" rel="noopener">Relancer sur WhatsApp</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        <p class="petit" style="margin-top:10px">Retard calculé : apport + une échéance par période écoulée depuis la commande, moins ce qui est encaissé.</p>
    </div>

    <div class="blocs">
        <div class="bloc">
            <h2>Stock bas</h2>
            @if($stockBas->isEmpty())
                <p>Tous les produits ont plus de 2 unités en stock.</p>
            @else
                <table class="tableau">
                    <tbody>
                        @foreach($stockBas as $product)
                            <tr><th><a class="lien" href="{{ route('admin.products.edit', $product) }}">{{ $product->name }}</a></th><td class="droite">{{ $product->stock > 0 ? $product->stock.' restant'.($product->stock > 1 ? 's' : '') : 'Rupture' }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
        <div class="bloc">
            <h2>À traiter</h2>
            <table class="tableau">
                <tbody>
                    <tr><th><a class="lien" href="{{ route('admin.messages') }}">Messages</a></th><td class="droite">{{ $stats['messages'] }}</td></tr>
                    <tr><th><a class="lien" href="{{ route('admin.reviews') }}">Avis à valider</a></th><td class="droite">{{ $stats['avis'] }}</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
