@extends('layouts.admin')

@section('titre', 'Avis')

@section('contenu')
<h1>Avis des clients</h1>
<p class="chapo" style="margin-bottom:24px">Seuls les clients qui ont commandé un produit peuvent le noter. Un avis n'apparaît sur le site qu'après votre validation.</p>

@if($reviews->isEmpty())
    <div class="vide"><b>Aucun avis pour le moment.</b></div>
@else
    <div class="table-scroll">
        <table class="table-admin">
            <thead><tr><th>Date</th><th>Produit</th><th>Client</th><th>Avis</th><th>État</th><th></th></tr></thead>
            <tbody>
                @foreach($reviews as $review)
                    <tr>
                        <td>{{ $review->created_at->format('d/m/Y') }}</td>
                        <td>{{ $review->product?->name }}</td>
                        <td>{{ $review->user?->name }}<br><span class="petit">{{ $review->user?->phone }}</span></td>
                        <td style="max-width:380px">{!! etoiles($review->rating) !!}<br>{{ $review->comment }}</td>
                        <td>
                            <form action="{{ route('admin.reviews.toggle', $review) }}" method="post">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-petit {{ $review->approved ? 'btn-clair' : '' }}" type="submit">{{ $review->approved ? 'Publié ✓' : 'Publier' }}</button>
                            </form>
                        </td>
                        <td>
                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="post" onsubmit="return confirm('Supprimer cet avis ?')">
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
    {{ $reviews->links('partials.pagination') }}
@endif
@endsection
