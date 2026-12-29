@extends('layouts.admin')

@section('titre', 'Codes promo')

@section('contenu')
<h1>Codes promo</h1>
<p class="chapo" style="margin-bottom:24px">Le client saisit le code dans son panier. La remise s'applique sur le prix comptant, avant le calcul du paiement progressif.</p>

<div class="deux-colonnes" style="margin-top:0">
    <div>
        @if($coupons->isEmpty())
            <div class="vide"><b>Aucun code promo pour le moment.</b></div>
        @else
            <div class="table-scroll">
                <table class="table-admin" style="min-width:600px">
                    <thead><tr><th>Code</th><th>Remise</th><th>Conditions</th><th>Utilisé</th><th>État</th><th></th></tr></thead>
                    <tbody>
                        @foreach($coupons as $coupon)
                            <tr>
                                <td><b>{{ $coupon->code }}</b></td>
                                <td class="chiffres">{{ $coupon->libelle() }}</td>
                                <td class="petit">
                                    {{ $coupon->min_amount > 0 ? 'dès '.fcfa($coupon->min_amount) : 'sans minimum' }}<br>
                                    {{ $coupon->ends_at ? 'jusqu\'au '.$coupon->ends_at->format('d/m/Y') : 'sans date de fin' }}
                                </td>
                                <td>{{ $coupon->used }}{{ $coupon->max_uses ? ' / '.$coupon->max_uses : '' }}</td>
                                <td>
                                    <form action="{{ route('admin.coupons.toggle', $coupon) }}" method="post">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-petit {{ $coupon->active ? '' : 'btn-clair' }}" type="submit">{{ $coupon->active ? 'Actif' : 'Désactivé' }}</button>
                                    </form>
                                </td>
                                <td>
                                    <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="post" onsubmit="return confirm('Supprimer ce code ?')">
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
            {{ $coupons->links('partials.pagination') }}
        @endif
    </div>

    <form class="resume" action="{{ route('admin.coupons.store') }}" method="post">
        @csrf
        <h2>Créer un code</h2>
        <div class="champ-groupe">
            <label for="code">Code</label>
            <input class="champ" id="code" name="code" value="{{ old('code') }}" placeholder="TABASKI10" required>
            <span class="aide">Lettres, chiffres et tirets.</span>
        </div>
        <div class="deux">
            <div class="champ-groupe">
                <label for="type">Type de remise</label>
                <select class="champ" id="type" name="type">
                    <option value="pourcentage" @selected(old('type') === 'pourcentage')>En pourcentage</option>
                    <option value="montant" @selected(old('type') === 'montant')>En FCFA</option>
                </select>
            </div>
            <div class="champ-groupe">
                <label for="value">Valeur</label>
                <input class="champ" id="value" name="value" type="number" inputmode="numeric" min="1" value="{{ old('value') }}" placeholder="10" required>
            </div>
            <div class="champ-groupe">
                <label for="min_amount">Achat minimum (FCFA)</label>
                <input class="champ" id="min_amount" name="min_amount" type="number" inputmode="numeric" min="0" value="{{ old('min_amount') }}" placeholder="0">
            </div>
            <div class="champ-groupe">
                <label for="max_uses">Nombre d'utilisations</label>
                <input class="champ" id="max_uses" name="max_uses" type="number" inputmode="numeric" min="1" value="{{ old('max_uses') }}" placeholder="Illimité">
            </div>
        </div>
        <div class="champ-groupe">
            <label for="ends_at">Valable jusqu'au</label>
            <input class="champ" id="ends_at" name="ends_at" type="date" value="{{ old('ends_at') }}">
        </div>
        <button class="btn btn-large" type="submit" style="margin-top:0">Créer le code</button>
    </form>
</div>
@endsection
