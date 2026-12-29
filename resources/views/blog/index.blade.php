@extends('layouts.app')

@section('titre', 'Conseils et guides d\'achat : électroménager et téléphones au Sénégal — Ahma Showroom')
@section('description', 'Guides pour bien choisir son frigo, sa TV, sa clim ou son téléphone au Sénégal, comprendre sa consommation Woyofal et payer à son rythme.')
@section('robots', $posts->isEmpty() ? 'noindex, follow' : 'index, follow, max-image-preview:large')

@section('contenu')
<div class="wrap page">
    <span class="pill">Conseils</span>
    <h1>Bien choisir, bien utiliser.</h1>
    <p class="chapo">Des guides simples pour choisir votre équipement, comprendre ce qu'il consomme et le faire durer.</p>

    @if($posts->isEmpty())
        <div class="vide" style="margin-top:30px">
            <b>Les premiers articles arrivent bientôt.</b>
            En attendant, posez-nous vos questions sur WhatsApp.
            <div><a class="btn" href="{{ wa_lien('Bonjour Ahma, j\'ai une question.') }}" target="_blank" rel="noopener">Poser ma question</a></div>
        </div>
    @else
        <div class="articles-grille" style="margin-top:34px">
            @foreach($posts as $post)
                @include('partials.article', ['post' => $post])
            @endforeach
        </div>
        {{ $posts->links('partials.pagination') }}
    @endif
</div>
@endsection
