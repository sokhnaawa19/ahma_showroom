@extends('layouts.app')

@section('titre', 'Ma commande — Ahma Showroom')

@section('robots', 'noindex, nofollow')

@section('contenu')
<div class="wrap page">
    <span class="pill">Ma commande</span>
    <h1>Votre commande, étape par étape.</h1>

    @if($errors->any())
        <div class="flash flash-erreur" role="alert" style="margin:24px 0 0">
            {!! icone('fermer') !!}
            <span>
                @if($errors->has('panier'))
                    {{ $errors->first('panier') }}
                @else
                    Certaines informations sont à corriger. Regardez les champs en rouge ci-dessous.
                @endif
            </span>
        </div>
    @endif

    <form class="deux-colonnes" action="{{ route('checkout.store') }}" method="post" novalidate
          data-achat data-une-fois data-prix="{{ $base }}"
          data-config="{{ json_encode(\App\Support\Pricing::pourJs()) }}"
          data-seuil="{{ config('ahma.epargne.seuil_livraison') }}"
          data-premier="{{ config('ahma.epargne.premier_versement') }}">
        @csrf

        <div class="blocs">
            <section class="bloc">
                <h2 class="etape-titre"><i>1</i> Vos coordonnées</h2>
                <div class="deux">
                    <div class="champ-groupe">
                        <label for="customer_name">Prénom et nom</label>
                        <input class="champ @error('customer_name') invalide @enderror" id="customer_name" name="customer_name" value="{{ old('customer_name', $user?->name) }}" autocomplete="name" required>
                        @error('customer_name')<span class="erreur">{{ $message }}</span>@enderror
                    </div>
                    <div class="champ-groupe">
                        <label for="phone">Téléphone (WhatsApp de préférence)</label>
                        <input class="champ @error('phone') invalide @enderror" id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone', $user?->phone) }}" placeholder="77 000 00 00" autocomplete="tel" required>
                        @error('phone')<span class="erreur">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="champ-groupe">
                    <label for="email">E-mail <span class="petit">(facultatif, pour recevoir le détail de votre commande)</span></label>
                    <input class="champ @error('email') invalide @enderror" id="email" name="email" type="email" inputmode="email" value="{{ old('email') }}" placeholder="vous@exemple.com" autocomplete="email">
                    @error('email')<span class="erreur">{{ $message }}</span>@enderror
                </div>
                <div class="champ-groupe">
                    <label for="zone">Zone de livraison</label>
                    <select class="champ @error('zone') invalide @enderror" id="zone" name="zone" required>
                        @foreach(config('ahma.zones') as $cle => $zone)
                            <option value="{{ $cle }}" data-frais="{{ $zone['frais'] }}" @selected(old('zone', 'dakar') === $cle)>
                                {{ $zone['label'] }} — {{ $zone['frais'] > 0 ? fcfa($zone['frais']) : 'gratuit' }}
                            </option>
                        @endforeach
                    </select>
                    @error('zone')<span class="erreur">{{ $message }}</span>@enderror
                </div>
                <div class="champ-groupe" data-adresse>
                    <label for="address">Adresse de livraison</label>
                    <textarea class="champ @error('address') invalide @enderror" id="address" name="address" rows="2" placeholder="Quartier, rue, repère connu près de chez vous" autocomplete="street-address">{{ old('address') }}</textarea>
                    @error('address')<span class="erreur">{{ $message }}</span>@enderror
                </div>
            </section>

            <section class="bloc">
                <h2 class="etape-titre"><i>2</i> Comment voulez-vous acheter ?</h2>
                @include('partials.modes', ['prix' => $base, 'creditPossible' => $creditPossible, 'plan' => $plan, 'epargne' => $epargne, 'mode' => $mode])
            </section>

            <section class="bloc">
                <h2 class="etape-titre"><i>3</i> Avec quoi payez-vous ?</h2>
                <div class="modes">
                    @foreach(config('ahma.paiements') as $cle => $libelle)
                        <label class="mode">
                            <input type="radio" name="payment_method" value="{{ $cle }}" @checked(old('payment_method', 'wave') === $cle)>
                            <b>{{ $libelle }}</b>
                            <span></span>
                            @if($cle === 'livraison')<span class="detail">Pour un achat comptant uniquement. Vous payez quand le produit arrive.</span>@endif
                        </label>
                    @endforeach
                </div>
                @error('payment_method')<p class="erreur">{{ $message }}</p>@enderror
                @if(\App\Support\PaymentGateway::enLigne())
                    <p class="petit" style="margin-top:12px">Après la confirmation, vous êtes dirigé vers la page de paiement sécurisée pour régler le montant de départ.</p>
                @else
                    <p class="petit" style="margin-top:12px">Aucun paiement n'est demandé sur le site. Après votre commande, un conseiller vous contacte pour confirmer et vous indiquer comment régler.</p>
                @endif

                <div class="champ-groupe" style="margin-top:20px">
                    <label for="note">Un message pour nous ? <span class="petit">(facultatif)</span></label>
                    <textarea class="champ" id="note" name="note" rows="2" placeholder="Horaire qui vous arrange, question, précision…">{{ old('note') }}</textarea>
                </div>
            </section>
        </div>

        <aside class="resume">
            <h2>Résumé de la commande</h2>
            <ul class="articles">
                @foreach($lines as $line)
                    <li><span>{{ $line->quantity }} × {{ $line->product->name }}</span><span class="chiffres">{{ fcfa($line->total) }}</span></li>
                @endforeach
            </ul>
            <dl>
                <dt>Sous-total, prix comptant</dt><dd class="chiffres">{{ fcfa($subtotal) }}</dd>
                @if($discount > 0)<dt>Code promo</dt><dd class="chiffres">− {{ fcfa($discount) }}</dd>@endif
                <dt data-si-mode="credit" @if($mode !== 'credit') hidden @endif>Frais de paiement progressif</dt>
                <dd class="chiffres" data-si-mode="credit" data-sortie="credit-frais" @if($mode !== 'credit') hidden @endif>{{ fcfa($plan['frais']) }}</dd>
                <dt>Livraison</dt><dd class="chiffres" data-sortie="livraison">{{ fcfa(config('ahma.zones.dakar.frais')) }}</dd>
                <hr>
                <dt>Coût total</dt><dd class="chiffres total" data-sortie="total">{{ fcfa($base + config('ahma.zones.dakar.frais')) }}</dd>
                <dt><b>À régler pour démarrer</b></dt><dd class="chiffres total" data-sortie="du">{{ fcfa($base + config('ahma.zones.dakar.frais')) }}</dd>
            </dl>

            <label class="case" style="margin-top:18px">
                <input type="checkbox" name="conditions" value="1" @checked(old('conditions')) required>
                <span>J'ai vérifié ma commande et j'accepte les <a class="lien" href="{{ route('cgv') }}" target="_blank">conditions de vente</a>.</span>
            </label>
            @error('conditions')<p class="erreur">{{ $message }}</p>@enderror

            <button class="btn btn-large" type="submit">Confirmer ma commande</button>
            <a class="btn btn-clair btn-large" href="{{ route('cart.index') }}" style="margin-top:8px">Modifier mon panier</a>
        </aside>
    </form>
</div>
@endsection
