@extends('layouts.app')

@section('titre', 'Mon compte — Ahma Showroom')
@section('robots', 'noindex, nofollow')

@section('contenu')
<div class="wrap page">
    <div class="tete">
        <div><span class="pill">Mon compte</span><h1>Bonjour {{ $user->firstName() }}.</h1></div>
        <form action="{{ route('logout') }}" method="post">@csrf<button class="btn btn-clair btn-petit" type="submit">Me déconnecter</button></form>
    </div>

    <div class="deux-colonnes">
        <div class="blocs">
            @if($orders->isEmpty())
                <div class="vide">
                    <b>Aucune commande sur ce compte pour le moment.</b>
                    Vos prochaines commandes apparaîtront ici.
                    <div><a class="btn" href="{{ route('products.index') }}">Voir les produits</a></div>
                </div>
            @endif
            @foreach($orders as $order)
                <div class="bloc">
                    <div class="tete" style="margin-bottom:12px">
                        <div>
                            <p class="petit">Commande du {{ $order->created_at->format('d/m/Y') }} · {{ $order->modeLabel() }}</p>
                            <h3 style="font-size:20px">{{ $order->reference }}</h3>
                        </div>
                        <span class="statut statut-{{ $order->status }}">{{ $order->statusLabel() }}</span>
                    </div>
                    <p class="petit">
                        {{ $order->items->map(fn ($item) => $item->quantity.' × '.$item->name)->implode(', ') }}
                    </p>
                    <div class="jauge" role="img" aria-label="{{ $order->paidPercent() }} % payés"><i style="width:{{ $order->paidPercent() }}%"></i></div>
                    <p class="petit chiffres">{{ fcfa($order->amount_paid) }} payés sur {{ fcfa($order->total) }}</p>
                    <a class="lien" href="{{ route('account.order', $order) }}" style="margin-top:12px">Voir le détail et payer {!! icone('fleche') !!}</a>
                    <a class="lien" href="{{ route('invoice', $order) }}" target="_blank" rel="noopener" style="margin:12px 0 0 18px">Facture (PDF)</a>
                </div>
            @endforeach
            {{ $orders->links('partials.pagination') }}
        </div>

        <aside class="blocs">
            <a class="bloc" href="{{ route('wishlist') }}" style="text-decoration:none">
                <h3>{!! icone('coeur', 20) !!} Mes envies</h3>
                <p>Les produits que vous avez mis de côté.</p>
            </a>
            <div class="bloc">
                <h3>Mes informations</h3>
                <p>{{ $user->name }}<br>{{ $user->phone }}</p>
            </div>
            <form class="bloc" action="{{ route('account.attach') }}" method="post">
                @csrf
                <h3>Ajouter une commande passée sans compte</h3>
                <div class="champ-groupe" style="margin-top:12px">
                    <label for="reference">Numéro de commande</label>
                    <input class="champ @error('reference') invalide @enderror" id="reference" name="reference" placeholder="AH-XXXXXX" required>
                    @error('reference')<span class="erreur">{{ $message }}</span>@enderror
                </div>
                <div class="champ-groupe">
                    <label for="phone">Téléphone utilisé pour la commande</label>
                    <input class="champ" id="phone" name="phone" type="tel" inputmode="tel" value="{{ $user->phone }}" required>
                </div>
                <button class="btn btn-clair btn-large" type="submit">Ajouter</button>
            </form>
        </aside>
    </div>
</div>
@endsection
