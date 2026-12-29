{{-- Carte produit. Variable facultative : $rythme (jour, semaine ou mois) pour l'échéance affichée. --}}
@php
    $rythmeCarte = $rythme ?? config('ahma.credit.rythme_defaut');
    $motCarte = config('ahma.credit.rythmes')[$rythmeCarte]['mot'];
@endphp
<article class="carte">
    @if($product->stock < 1)<span class="badge">Rupture</span>@elseif($product->enPromo())<span class="badge badge-promo">-{{ $product->remise() }} %</span>@endif
    @include('partials.visuel', ['product' => $product])
    <div class="corps">
        <span class="categorie">{{ $product->category->name }}</span>
        <h3><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
        <div class="prix">@include('partials.prix', ['product' => $product]) <small>comptant</small></div>
        <div class="etiquettes">
            @if($product->creditPossible())
                <span class="etiquette chiffres">ou dès {{ fcfa(\App\Support\Pricing::aPartirDe($product->prix(), $rythmeCarte)) }} / {{ $motCarte }}</span>
            @endif
            @if($product->woyofal_month)
                <span class="etiquette woyofal chiffres">{!! icone('eclair') !!} ≈ {{ fcfa($product->woyofal_month) }} / mois</span>
            @endif
        </div>
    </div>
</article>
