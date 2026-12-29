{{-- Visuel d'un produit : sa photo si elle existe, sinon une vignette de couleur avec l'icône de la catégorie. --}}
<div class="visuel {{ $product->category->tint }}">
    @if($product->imageUrl())
        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy">
    @else
        {!! icone($product->category->icon, 96) !!}
        @if($product->brand)<span class="marque">{{ $product->brand }}</span>@endif
    @endif
</div>
