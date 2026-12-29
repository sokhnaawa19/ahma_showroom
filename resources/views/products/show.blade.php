@extends('layouts.app')

@section('titre', $product->name.' : prix '.fcfa($product->prix()).' au Sénégal — Ahma Showroom')
@section('description', trim(($product->summary ?? '').' '.fcfa($product->prix()).' comptant'.($credit ? ', ou dès '.fcfa(\App\Support\Pricing::aPartirDe($product->prix())).' par jour' : '').'. Livraison au Sénégal, garantie '.$product->warranty_months.' mois.'))
@section('og_type', 'product')
@section('image', $product->imageUrl() ?? asset('img/partage.png'))

@section('donnees')
    <script type="application/ld+json">{!! json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endsection

@section('contenu')
<div class="wrap page">
    <nav class="fil" aria-label="Fil d'Ariane">
        <a href="{{ route('home') }}">Accueil</a> ›
        <a href="{{ route('products.index') }}">Produits</a> ›
        <a href="{{ route('products.index', ['categorie' => $product->category->slug]) }}">{{ $product->category->name }}</a>
    </nav>

    <div class="fiche">
        <div class="galerie" data-galerie>
            @if(count($galerie) > 0)
                <button class="visuel galerie-grande {{ $product->category->tint }}" type="button" data-galerie-ouvrir aria-label="Agrandir la photo">
                    <img src="{{ $galerie[0] }}" alt="{{ $product->name }}" data-galerie-image>
                    @if($product->enPromo())<span class="badge badge-promo">-{{ $product->remise() }} %</span>@endif
                </button>
                @if(count($galerie) > 1)
                    <div class="galerie-vignettes">
                        @foreach($galerie as $numero => $photo)
                            <button type="button" data-galerie-vignette="{{ $photo }}" @if($numero === 0) aria-current="true" @endif aria-label="Photo {{ $numero + 1 }}">
                                <img src="{{ $photo }}" alt="" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
                <dialog class="zoom" data-galerie-zoom>
                    <form method="dialog"><button class="icone-bouton" aria-label="Fermer">{!! icone('fermer') !!}</button></form>
                    <img src="{{ $galerie[0] }}" alt="{{ $product->name }}">
                </dialog>
            @else
                @include('partials.visuel', ['product' => $product])
            @endif
        </div>

        <div>
            <span class="pill">{{ $product->category->name }}@if($product->brand) • {{ $product->brand }}@endif</span>
            <h1>{{ $product->name }}</h1>
            @if($product->summary)<p class="chapo">{{ $product->summary }}</p>@endif

            <div class="prix-principal">
                <strong class="chiffres">{{ fcfa($product->prix()) }}</strong>
                @if($product->enPromo())
                    <s class="prix-barre chiffres">{{ fcfa($product->price_cash) }}</s>
                    <span class="etiquette">-{{ $product->remise() }} %@if($product->promo_ends_at) jusqu'au {{ $product->promo_ends_at->format('d/m') }}@endif</span>
                @endif
                <span class="petit">prix comptant</span>
            </div>
            @if($product->stock > 0)
                <span class="stock">{!! icone('coche') !!} En stock, prêt à être livré</span>
            @else
                <span class="stock rupture">{!! icone('fermer') !!} En rupture pour le moment</span>
            @endif

            <form action="{{ route('cart.add') }}" method="post"
                  data-achat data-prix="{{ $product->prix() }}"
                  data-config="{{ json_encode(\App\Support\Pricing::pourJs()) }}"
                  data-seuil="{{ config('ahma.epargne.seuil_livraison') }}"
                  data-premier="{{ config('ahma.epargne.premier_versement') }}">
                @csrf
                <input type="hidden" name="product" value="{{ $product->id }}">

                <p class="question">Maintenant, comment voulez-vous l'acheter ?</p>
                @include('partials.voix', ['cle' => 'paiement'])
                @include('partials.modes', ['prix' => $product->prix(), 'creditPossible' => $credit, 'plan' => $plan, 'epargne' => $epargne, 'mode' => 'comptant'])

                @if($product->stock > 0)
                    <div class="actions">
                        <button class="btn" type="submit" name="suite" value="commande">Commander maintenant {!! icone('fleche', 18) !!}</button>
                        <button class="btn btn-clair" type="submit" name="suite" value="panier">{!! icone('panier', 18) !!} Ajouter au panier</button>
                    </div>
                @else
                @endif
                <p class="petit" style="margin-top:10px">Le total et les conditions sont affichés avant la confirmation. Rien n'est débité sur cette page.</p>
            </form>

            @if($product->stock < 1)
                <form class="encart" action="{{ route('stock.alert', $product) }}" method="post">
                    @csrf
                    <b>Prévenez-moi quand il revient</b>
                    <div class="champ-groupe" style="margin:8px 0 10px">
                        <label class="cache-visuel" for="alerte-phone">Mon téléphone</label>
                        <input class="champ @error('phone') invalide @enderror" id="alerte-phone" name="phone" type="tel" inputmode="tel" placeholder="77 000 00 00" value="{{ old('phone', auth()->user()?->phone) }}" required>
                        @error('phone')<span class="erreur">{{ $message }}</span>@enderror
                    </div>
                    <button class="btn btn-large" type="submit">Recevoir un SMS au retour en stock</button>
                </form>
            @endif

            <form action="{{ route('wishlist.toggle', $product) }}" method="post" style="margin-top:14px">
                @csrf
                <button class="lien" type="submit" style="background:none;border:0;padding:0;cursor:pointer;font-size:15px">
                    {!! icone('coeur', 20) !!} {{ $enEnvie ? 'Dans mes envies (retirer)' : 'Ajouter à mes envies' }}
                </button>
            </form>

            <ul class="rassure">
                <li>{!! icone('colis') !!} <span>Colis ouvert devant vous à la livraison : vous vérifiez avant de signer.</span></li>
                <li>{!! icone('bouclier') !!} <span>Produit d'origine, garanti {{ $product->warranty_months }} mois.</span></li>
                <li>{!! icone('bulle') !!} <span>Une question ? <a class="lien" href="{{ wa_lien('Bonjour Ahma, j\'ai une question sur : '.$product->name) }}" target="_blank" rel="noopener">Demandez-nous sur WhatsApp</a></span></li>
            </ul>
        </div>
    </div>
</div>

@include('partials.affiches', ['emplacement' => 'produit'])

<section class="section section-blanc">
    <div class="wrap">
        <div class="blocs blocs-2">
            <div class="bloc">
                <h2>Le prix selon la façon d'acheter</h2>
                <table class="tableau">
                    <thead><tr><th>Façon d'acheter</th><th class="droite">Coût total</th></tr></thead>
                    <tbody>
                        <tr><th>Comptant</th><td class="droite chiffres">{{ fcfa($product->prix()) }}</td></tr>
                        <tr><th>Épargne-achat</th><td class="droite chiffres">{{ fcfa($product->prix()) }}</td></tr>
                        @if($credit)
                            @foreach(config('ahma.credit.majorations') as $duree => $taux)
                                <tr>
                                    <th>Paiement progressif sur {{ $duree }} mois</th>
                                    <td class="droite chiffres">{{ fcfa(\App\Support\Pricing::prixCredit($product->prix(), $duree)) }}</td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
                @if(! $credit)
                    <p class="petit" style="margin-top:12px">Le paiement progressif est proposé à partir de {{ fcfa(config('ahma.credit.montant_minimum')) }} d'achat.</p>
                @endif
            </div>

            @if(! empty($product->specs))
                <div class="bloc">
                    <h2>Caractéristiques</h2>
                    <table class="tableau">
                        <tbody>
                            @foreach($product->specs as $label => $value)
                                <tr><th>{{ $label }}</th><td>{{ $value }}</td></tr>
                            @endforeach
                            <tr><th>Garantie</th><td>{{ $product->warranty_months }} mois</td></tr>
                        </tbody>
                    </table>
                </div>
            @endif

            @if($product->woyofal_month)
                <div class="bloc">
                    {!! icone('eclair', 30, 'ico-titre') !!}
                    <h2>Environ {{ fcfa($product->woyofal_month) }} de Woyofal par mois</h2>
                    <p>C'est une estimation pour un usage normal. Votre consommation réelle dépend de l'utilisation, de la chaleur et de votre tranche Woyofal.</p>
                </div>
            @endif

            <div class="bloc">
                {!! icone('camion', 30, 'ico-titre') !!}
                <h2>Livraison</h2>
                <table class="tableau">
                    <tbody>
                        @foreach(config('ahma.zones') as $zone)
                            <tr><th>{{ $zone['label'] }}</th><td class="droite chiffres">{{ $zone['frais'] > 0 ? fcfa($zone['frais']) : 'Gratuit' }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<section class="section" id="avis">
    <div class="wrap">
        <div class="tete">
            <div>
                <span class="pill">Avis clients</span>
                <h2>
                    @if($moyenne) {!! etoiles($moyenne) !!} {{ str_replace('.', ',', (string) $moyenne) }} sur 5
                    @else Pas encore d'avis
                    @endif
                </h2>
            </div>
            @if($moyenne)<p class="petit">{{ $reviews->count() }} avis, tous laissés par des clients qui ont commandé ce produit.</p>@endif
        </div>

        <div class="deux-colonnes" style="margin-top:0">
            <div class="blocs">
                @if($reviews->isEmpty())
                    <div class="vide"><b>Soyez le premier à donner votre avis.</b>Seuls les clients qui ont commandé ce produit peuvent le noter.</div>
                @endif
                @foreach($reviews as $review)
                    <div class="bloc">
                        {!! etoiles($review->rating) !!}
                        <p style="color:var(--encre);margin-top:8px">{{ $review->comment }}</p>
                        <p class="petit" style="margin-top:10px">{{ $review->user?->firstName() ?? 'Client' }} · achat vérifié · {{ $review->created_at->format('d/m/Y') }}</p>
                    </div>
                @endforeach
            </div>

            <aside class="bloc">
                <h3>Donner mon avis</h3>
                @if($peutNoter)
                    <form action="{{ route('reviews.store', $product) }}" method="post" style="margin-top:12px">
                        @csrf
                        <div class="champ-groupe">
                            <label for="rating">Ma note</label>
                            <select class="champ" id="rating" name="rating" required>
                                @foreach([5 => 'Excellent', 4 => 'Très bien', 3 => 'Correct', 2 => 'Décevant', 1 => 'Mauvais'] as $note => $libelle)
                                    <option value="{{ $note }}" @selected((int) old('rating', 5) === $note)>{{ str_repeat('★', $note) }} {{ $libelle }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="champ-groupe">
                            <label for="comment">Mon avis</label>
                            <textarea class="champ @error('comment') invalide @enderror" id="comment" name="comment" rows="4" required>{{ old('comment') }}</textarea>
                            @error('comment')<span class="erreur">{{ $message }}</span>@enderror
                        </div>
                        <button class="btn btn-large" type="submit">Envoyer mon avis</button>
                    </form>
                @elseif(auth()->check())
                    <p>Vous pourrez noter ce produit après l'avoir commandé avec votre compte.</p>
                @else
                    <p>Vous avez commandé ce produit ? Connectez-vous pour le noter.</p>
                    <a class="btn btn-clair btn-large" href="{{ route('login') }}" style="margin-top:14px">Me connecter</a>
                @endif
            </aside>
        </div>
    </div>
</section>

@if($related->isNotEmpty())
<section class="section">
    <div class="wrap">
        <div class="tete"><h2>Dans la même catégorie</h2></div>
        <div class="cartes">
            @foreach($related as $autre)
                @include('partials.carte', ['product' => $autre])
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
