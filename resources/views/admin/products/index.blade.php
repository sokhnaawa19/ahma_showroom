@extends('layouts.admin')

@section('titre', 'Produits')

@section('contenu')
<div class="tete">
    <h1>Produits</h1>
    <a class="btn" href="{{ route('admin.products.create') }}">+ Ajouter un produit</a>
</div>

<form class="outils" action="{{ route('admin.products.index') }}" method="get" role="search">
    <div class="recherche">
        <label class="cache-visuel" for="q">Rechercher un produit</label>
        <input id="q" type="search" name="q" value="{{ $recherche }}" placeholder="Rechercher un produit ou une marque…">
        <button class="btn" type="submit">Rechercher</button>
    </div>
    <span class="petit">{{ $products->total() }} produit{{ $products->total() > 1 ? 's' : '' }}</span>
</form>

<div class="table-scroll">
    <table class="table-admin">
        <thead><tr><th>Produit</th><th>Catégorie</th><th>Prix comptant</th><th>Crédit 12 mois</th><th>Stock</th><th>État</th><th></th></tr></thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td><a href="{{ route('admin.products.edit', $product) }}">{{ $product->name }}</a><br><span class="petit">{{ $product->brand }}</span></td>
                    <td>{{ $product->category->name }}</td>
                    <td class="chiffres">@include('partials.prix', ['product' => $product])</td>
                    <td class="chiffres">{{ $product->creditPossible() ? fcfa(\App\Support\Pricing::prixCredit($product->prix(), 12)) : '—' }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <span class="statut {{ $product->active ? '' : 'statut-annulee' }}">{{ $product->active ? 'En ligne' : 'Masqué' }}</span>
                        @if($product->featured)<span class="statut statut-nouvelle">Populaire</span>@endif
                    </td>
                    <td>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="post" onsubmit="return confirm('Supprimer définitivement ce produit ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-petit" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $products->links('partials.pagination') }}
@endsection
