@extends('layouts.admin')

@section('titre', 'Commandes')

@section('contenu')
<h1>Commandes</h1>

<div class="stats">
    <div class="stat"><b>{{ $stats['nouvelles'] }}</b><span>à confirmer</span></div>
    <div class="stat"><b>{{ $stats['en_cours'] }}</b><span>en cours</span></div>
    <div class="stat"><b class="chiffres">{{ fcfa($stats['a_encaisser'], false) }}</b><span>FCFA restant à encaisser</span></div>
    <div class="stat"><b>{{ $stats['messages'] }}</b><span>message{{ $stats['messages'] > 1 ? 's' : '' }} à traiter</span></div>
</div>

<nav class="filtres" aria-label="Filtrer par statut" style="margin-top:0">
    <a href="{{ route('admin.orders.index') }}" @if($status === '') aria-current="true" @endif>Toutes</a>
    @foreach($statuses as $cle => $libelle)
        <a href="{{ route('admin.orders.index', ['statut' => $cle]) }}" @if($status === $cle) aria-current="true" @endif>{{ $libelle }}</a>
    @endforeach
</nav>

@if($orders->isEmpty())
    <div class="vide"><b>Aucune commande ici pour le moment.</b></div>
@else
    <div class="table-scroll">
        <table class="table-admin">
            <thead><tr><th>Commande</th><th>Date</th><th>Client</th><th>Façon d'acheter</th><th>Total</th><th>Payé</th><th>Statut</th></tr></thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->reference }}</a></td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $order->customer_name }}<br><span class="petit">{{ $order->phone }}</span></td>
                        <td>{{ $order->modeLabel() }}</td>
                        <td class="chiffres">{{ fcfa($order->total) }}</td>
                        <td class="chiffres">{{ $order->paidPercent() }} %</td>
                        <td><span class="statut statut-{{ $order->status }}">{{ $order->statusLabel() }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $orders->links('partials.pagination') }}
@endif
@endsection
