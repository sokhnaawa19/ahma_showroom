@extends('layouts.app')

@section('titre', 'Vérifier mon vendeur — Ahma Showroom')

@section('robots', 'noindex, nofollow')

@section('contenu')
<div class="wrap page etroit">
    <span class="pill">Sécurité</span>
    <h1>Vérifier mon vendeur.</h1>
    <p class="chapo">Chaque conseiller et chaque livreur Ahma possède un code personnel. Demandez-le avant de remettre de l'argent, et vérifiez-le ici.</p>

    <form class="bloc" action="{{ route('vendeur') }}" method="get" style="margin-top:30px">
        <div class="champ-groupe">
            <label for="code">Code du vendeur ou du livreur</label>
            <input class="champ" id="code" name="code" value="{{ $code }}" placeholder="AH-1024" autocapitalize="characters" autocomplete="off" required>
        </div>
        <button class="btn" type="submit">Vérifier</button>
    </form>

    @if($code !== '')
        @if($seller)
            <div class="flash flash-succes" role="status" style="margin:16px 0 0">
                {!! icone('coche') !!}
                <span><b>{{ $seller->name }}</b> ({{ $seller->role }}) travaille bien pour Ahma Showroom. Code vérifié : {{ $seller->code }}.</span>
            </div>
        @else
            <div class="flash flash-erreur" role="alert" style="margin:16px 0 0">
                {!! icone('fermer') !!}
                <span>Le code « {{ $code }} » ne correspond à aucun vendeur ou livreur actif. Ne remettez pas d'argent et <a href="{{ wa_lien('Bonjour Ahma, une personne se présente avec le code '.$code.' que je ne retrouve pas sur votre site.') }}" target="_blank" rel="noopener">prévenez-nous sur WhatsApp</a>.</span>
            </div>
        @endif
    @endif
</div>
@endsection
