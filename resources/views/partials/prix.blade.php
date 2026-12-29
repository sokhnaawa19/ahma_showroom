{{-- Prix comptant d'un produit, avec le prix barré pendant une promotion. Variable : $product. --}}
@if($product->enPromo())
    <span class="prix-promo chiffres">{{ fcfa($product->prix()) }}</span>
    <s class="prix-barre chiffres">{{ fcfa($product->price_cash) }}</s>
@else
    <span class="chiffres">{{ fcfa($product->price_cash) }}</span>
@endif
