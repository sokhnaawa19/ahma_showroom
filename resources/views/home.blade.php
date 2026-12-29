@extends('layouts.app')

@section('donnees')
    <script type="application/ld+json">{!! json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endsection

@section('contenu')
{{--
    Haut de page plein écran. L'image vient de Administration → Affiches → « Accueil : grande image de fond ».
    Sans image, le fond vert de la marque est affiché.
--}}
<section class="hero-plein {{ $photo ? 'avec-image' : '' }}">
    @if($photo)
        <img class="hero-fond" src="{{ $photo->imageUrl() }}" alt="{{ $photo->title }}" fetchpriority="high">
    @else
        <img class="hero-motif" src="{{ asset('img/a-hero.png') }}" alt="" width="369" height="298" aria-hidden="true">
    @endif

    <div class="wrap hero-contenu">
        <span class="pill">{{ texte('hero_etiquette') }}</span>
        <h1>{!! texte_titre('hero_titre') !!}</h1>
        <p class="chapo">{{ texte('hero_texte') }}</p>

        <form class="recherche" action="{{ route('products.index') }}" method="get" role="search">
            <label class="cache-visuel" for="recherche-accueil">Rechercher un produit</label>
            <input id="recherche-accueil" type="search" name="q" placeholder="Ex. TV, frigo, téléphone…" autocomplete="off">
            <button class="btn btn-orange" type="submit">{!! icone('recherche', 18) !!} Rechercher</button>
        </form>

        @include('partials.voix', ['cle' => 'accueil', 'sombre' => true])

        <div class="rapides">
            @foreach($categories as $category)
                <a href="{{ route('products.index', ['categorie' => $category->slug]) }}">{!! icone($category->icon) !!} {{ $category->name }}</a>
            @endforeach
        </div>
    </div>

    <div class="wrap hero-bas">
        <span>{!! icone('billet') !!} {{ texte('hero_argument_1') }}</span>
        <span>{!! icone('calendrier') !!} {{ texte('hero_argument_2') }}</span>
        <span>{!! icone('colis') !!} {{ texte('hero_argument_3') }}</span>
    </div>
</section>

<section class="section section-blanc">
    <div class="wrap">
        <span class="pill">Comment Ahma vous guide</span>
        <h2>{!! texte_titre('guide_titre') !!}</h2>
        <p class="chapo">{{ texte('guide_texte') }}</p>
        <ol class="etapes">
            <li><b>Je cherche</b><p>Par catégorie, par nom ou selon mon budget.</p></li>
            <li><b>Je compare</b><p>Prix comptant, prix à crédit et consommation.</p></li>
            <li><b>Je choisis</b><p>Comptant, épargne-achat ou paiement progressif.</p></li>
            <li><b>Je reçois</b><p>Colis ouvert devant moi, commande suivie.</p></li>
        </ol>
    </div>
</section>

<section class="section section-sable">
    <div class="wrap budget">
        <div>
            <span class="pill">Mon budget</span>
            <h2>{!! texte_titre('budget_titre') !!}</h2>
            <p class="chapo">{{ texte('budget_texte') }}</p>
        </div>
        <form class="budget-boite" action="{{ route('budget') }}" method="get" data-budget>
            <input type="hidden" name="rythme" value="mois">
            <div class="valeur chiffres"><span data-budget-valeur>{{ fcfa($budget['defaut'], false) }}</span></div>
            <div class="unite">FCFA par mois</div>
            <label class="cache-visuel" for="budget-accueil">Mon budget par mois</label>
            <input id="budget-accueil" type="range" name="montant" min="{{ $budget['min'] }}" max="{{ $budget['max'] }}" step="{{ $budget['pas'] }}" value="{{ $budget['defaut'] }}">
            <button class="btn btn-orange" type="submit">Voir les produits compatibles {!! icone('fleche', 18) !!}</button>
        </form>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <div class="tete">
            <div><span class="pill">Catégories</span><h2>Tout pour la maison</h2></div>
            <a class="lien" href="{{ route('products.index') }}">Tout voir {!! icone('fleche') !!}</a>
        </div>
        <div class="categories">
            @foreach($categories as $category)
                <a href="{{ route('products.index', ['categorie' => $category->slug]) }}">
                    {!! icone($category->icon, 34) !!}
                    <b>{{ $category->name }}</b>
                    <span>{{ $category->products_count }} produit{{ $category->products_count > 1 ? 's' : '' }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

@include('partials.affiches', ['emplacement' => 'accueil-milieu'])

@if($featured->isNotEmpty())
<section class="section" style="padding-top:0">
    <div class="wrap">
        <div class="tete">
            <div><span class="pill">Populaires</span><h2>Les plus demandés</h2></div>
            <a class="lien" href="{{ route('products.index') }}">Catalogue {!! icone('fleche') !!}</a>
        </div>
        <div class="cartes">
            @foreach($featured as $product)
                @include('partials.carte', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="section section-blanc">
    <div class="wrap">
        <span class="pill">4 façons d'acheter</span>
        <h2>{!! texte_titre('facons_titre') !!}</h2>
        <p class="chapo" style="margin-bottom:30px">{{ texte('facons_texte') }}</p>
        <div class="facons">
            <div class="facon">
                {!! icone('billet', 30) !!}
                <h3>Comptant</h3>
                <p>Vous payez, on livre. Par Wave, Orange Money ou en espèces à la livraison. C'est le prix le plus bas.</p>
            </div>
            <div class="facon">
                {!! icone('tirelire', 30) !!}
                <h3>Épargne-achat</h3>
                <p>Vous versez petit à petit, au prix comptant. À {{ (int) round(config('ahma.epargne.seuil_livraison') * 100) }} % versés, on vous livre.</p>
                <a class="lien" href="{{ route('epargne') }}">Comprendre {!! icone('fleche') !!}</a>
            </div>
            <div class="facon">
                {!! icone('calendrier', 30) !!}
                <h3>Paiement progressif</h3>
                <p>Un apport au départ, puis un petit montant chaque jour, chaque semaine ou chaque mois.</p>
                <a class="lien" href="{{ route('budget') }}">Selon mon budget {!! icone('fleche') !!}</a>
            </div>
            <div class="facon">
                {!! icone('groupe', 30) !!}
                <h3>Tontine Ahma</h3>
                <p>Entre collègues, famille ou voisins : le groupe cotise, chacun reçoit son produit à son tour.</p>
                <a class="lien" href="{{ wa_lien('Bonjour Ahma, je voudrais des informations sur la Tontine Ahma.') }}" target="_blank" rel="noopener">En parler sur WhatsApp {!! icone('fleche') !!}</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <div class="blocs blocs-2">
            <div class="bloc">
                {!! icone('eclair', 30, 'ico-titre') !!}
                <h2>Combien ça consomme en Woyofal ?</h2>
                <p>Sur chaque frigo, clim et téléviseur, nous affichons une estimation de la consommation en FCFA par mois. Vous savez ce que l'appareil coûte après l'achat.</p>
            </div>
            <div class="bloc">
                {!! icone('bouclier', 30, 'ico-titre') !!}
                <h2>Protégé contre les coupures</h2>
                <p>Un régulateur de tension est proposé avec chaque gros appareil, pour le protéger des surtensions au retour du courant.</p>
            </div>
        </div>
        <div style="margin-top:40px">
            <span class="pill">Nos offres suivent votre année</span>
            <ul class="calendrier">
                <li>Tabaski</li><li>Korité</li><li>Magal</li><li>Gamou</li><li>Rentrée scolaire</li>
            </ul>
        </div>
    </div>
</section>

@if($posts->isNotEmpty())
<section class="section section-blanc">
    <div class="wrap">
        <div class="tete">
            <div><span class="pill">Conseils</span><h2>Bien choisir, bien utiliser</h2></div>
            <a class="lien" href="{{ route('blog.index') }}">Tous les articles {!! icone('fleche') !!}</a>
        </div>
        <div class="articles-grille">
            @foreach($posts as $post)
                @include('partials.article', ['post' => $post])
            @endforeach
        </div>
    </div>
</section>
@endif

@include('partials.affiches', ['emplacement' => 'accueil-bas'])

<section class="section section-encre">
    <div class="wrap confiance">
        <div class="rond">{!! icone('coche', 44) !!}</div>
        <div>
            <span class="pill">Acheter en confiance</span>
            <h2>{!! texte_titre('confiance_titre') !!}</h2>
            <ul class="engagements">
                <li><b>Payez à la réception</b><span>Au comptant, vous pouvez régler quand le produit arrive.</span></li>
                <li><b>Colis ouvert devant vous</b><span>Vous vérifiez le produit avant de signer.</span></li>
                <li><b>Produits d'origine</b><span>Garantie écrite sur votre facture.</span></li>
                <li><b>Coût total affiché</b><span>Apport, échéances et frais connus avant de vous engager.</span></li>
                <li><b>Commande suivie</b><span>Vous savez toujours où en est votre achat.</span></li>
                <li><b>SAV sur WhatsApp</b><span>Une personne vous répond, en français ou en wolof.</span></li>
            </ul>
            <form class="verif" action="{{ route('vendeur') }}" method="get">
                <label class="cache-visuel" for="code-vendeur">Code du vendeur ou du livreur</label>
                <input class="champ" id="code-vendeur" name="code" placeholder="Code du vendeur ou livreur (ex. AH-1024)" style="color:var(--encre)">
                <button class="btn btn-orange" type="submit">Vérifier mon vendeur</button>
            </form>
        </div>
    </div>
</section>

<section class="bande-wa">
    <div class="wrap">
        <div>
            <h2>{!! texte_titre('wa_titre') !!}</h2>
            <p>{{ texte('wa_texte') }}</p>
        </div>
        <a class="btn" href="{{ wa_lien('Bonjour Ahma, je voudrais commander.') }}" target="_blank" rel="noopener">{!! icone('bulle', 20) !!} Commander sur WhatsApp</a>
    </div>
</section>
@include('partials.voix-bulle', ['cle' => 'accueil'])
@endsection
