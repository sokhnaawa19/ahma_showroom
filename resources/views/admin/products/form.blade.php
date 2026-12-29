@extends('layouts.admin')

@section('titre', $product->exists ? 'Modifier un produit' : 'Ajouter un produit')

@php
    $specsTexte = old('specs_text', collect($product->specs ?? [])->map(fn ($valeur, $nom) => $nom.' : '.$valeur)->implode("\n"));
@endphp

@section('contenu')
<p class="petit"><a href="{{ route('admin.products.index') }}">← Tous les produits</a></p>
<h1 style="margin:10px 0 24px">{{ $product->exists ? $product->name : 'Ajouter un produit' }}</h1>

<form class="bloc etroit" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    @if($product->exists) @method('PUT') @endif

    <div class="champ-groupe">
        <label for="name">Nom du produit</label>
        <input class="champ" id="name" name="name" value="{{ old('name', $product->name) }}" required>
    </div>
    <div class="deux">
        <div class="champ-groupe">
            <label for="category_id">Catégorie</label>
            <select class="champ" id="category_id" name="category_id" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="champ-groupe">
            <label for="brand">Marque</label>
            <input class="champ" id="brand" name="brand" value="{{ old('brand', $product->brand) }}">
        </div>
    </div>
    <div class="champ-groupe">
        <label for="summary">Description courte</label>
        <textarea class="champ" id="summary" name="summary" rows="2">{{ old('summary', $product->summary) }}</textarea>
    </div>
    <div class="champ-groupe">
        <label for="specs_text">Caractéristiques</label>
        <textarea class="champ" id="specs_text" name="specs_text" rows="5" placeholder="Écran : 6,5 pouces&#10;Mémoire : 128 Go">{{ $specsTexte }}</textarea>
        <span class="aide">Une par ligne, au format « Nom : valeur ».</span>
    </div>

    <div class="deux">
        <div class="champ-groupe">
            <label for="price_cash">Prix comptant (FCFA)</label>
            <input class="champ" id="price_cash" name="price_cash" type="number" inputmode="numeric" min="500" step="1" value="{{ old('price_cash', $product->price_cash) }}" required>
            <span class="aide">Les prix à crédit sont calculés automatiquement à partir de ce prix (réglages dans config/ahma.php).</span>
        </div>
        <div class="champ-groupe">
            <label for="promo_price">Prix en promotion (FCFA)</label>
            <input class="champ" id="promo_price" name="promo_price" type="number" inputmode="numeric" min="500" step="1" value="{{ old('promo_price', $product->promo_price) }}">
            <span class="aide">Laissez vide s'il n'y a pas de promotion. Le prix comptant est alors affiché barré.</span>
        </div>
        <div class="champ-groupe">
            <label for="promo_ends_at">Fin de la promotion</label>
            <input class="champ" id="promo_ends_at" name="promo_ends_at" type="date" value="{{ old('promo_ends_at', $product->promo_ends_at?->format('Y-m-d')) }}">
            <span class="aide">Le prix normal revient tout seul après cette date. Vide : sans date de fin.</span>
        </div>
        <div class="champ-groupe">
            <label for="woyofal_month">Consommation Woyofal par mois (FCFA)</label>
            <input class="champ" id="woyofal_month" name="woyofal_month" type="number" inputmode="numeric" min="0" step="1" value="{{ old('woyofal_month', $product->woyofal_month) }}">
            <span class="aide">Laissez vide si le produit ne consomme pas d'électricité.</span>
        </div>
        <div class="champ-groupe">
            <label for="stock">Stock</label>
            <input class="champ" id="stock" name="stock" type="number" inputmode="numeric" min="0" step="1" value="{{ old('stock', $product->stock) }}" required>
        </div>
        <div class="champ-groupe">
            <label for="warranty_months">Garantie (mois)</label>
            <input class="champ" id="warranty_months" name="warranty_months" type="number" inputmode="numeric" min="0" step="1" value="{{ old('warranty_months', $product->warranty_months) }}" required>
        </div>
    </div>

    <div class="champ-groupe">
        <label for="photo">Photo principale</label>
        @if($product->imageUrl())
            <img src="{{ $product->imageUrl() }}" alt="" style="width:140px;border-radius:10px;border:1px solid var(--ligne)">
        @endif
        <input class="champ" id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp">
        <span class="aide">JPG, PNG ou WebP, 2 Mo maximum. Une photo carrée ou 4:3 sur fond clair rend le mieux.</span>
    </div>

    <div class="champ-groupe">
        <label for="photos">Photos supplémentaires</label>
        <input class="champ" id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple>
        <span class="aide">Vous pouvez en choisir plusieurs à la fois (8 maximum par envoi) : autres angles, intérieur, détails.</span>
    </div>

    <div class="champ-groupe">
        <label class="case"><input type="checkbox" name="active" value="1" @checked(old('active', $product->active))> <span>Visible sur le site</span></label>
        <label class="case"><input type="checkbox" name="credit_available" value="1" @checked(old('credit_available', $product->credit_available))> <span>Paiement progressif autorisé sur ce produit</span></label>
        <label class="case"><input type="checkbox" name="featured" value="1" @checked(old('featured', $product->featured))> <span>Afficher dans « Les plus demandés » sur l'accueil</span></label>
    </div>

    <button class="btn" type="submit">Enregistrer</button>
</form>

@if($product->exists && $product->images->isNotEmpty())
    <div class="bloc etroit" style="margin-top:14px">
        <h2>Photos supplémentaires</h2>
        <div class="photos-admin">
            @foreach($product->images as $image)
                <form action="{{ route('admin.products.images.destroy', [$product, $image]) }}" method="post" onsubmit="return confirm('Supprimer cette photo ?')">
                    @csrf
                    @method('DELETE')
                    <img src="{{ $image->url() }}" alt="">
                    <button class="btn btn-danger btn-petit" type="submit">Supprimer</button>
                </form>
            @endforeach
        </div>
    </div>
@endif
@endsection
