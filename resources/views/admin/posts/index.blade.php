@extends('layouts.admin')

@section('titre', 'Blog')

@section('contenu')
<div class="tete">
    <h1>Blog</h1>
    <a class="btn" href="{{ route('admin.posts.create') }}">+ Écrire un article</a>
</div>

@if($posts->isEmpty())
    <div class="vide"><b>Aucun article pour le moment.</b>Un article utile par mois vaut mieux que dix articles vides.</div>
@else
    <div class="table-scroll">
        <table class="table-admin">
            <thead><tr><th>Article</th><th>État</th><th>Date</th><th></th></tr></thead>
            <tbody>
                @foreach($posts as $post)
                    <tr>
                        <td><a href="{{ route('admin.posts.edit', $post) }}">{{ $post->title }}</a></td>
                        <td><span class="statut {{ $post->isPublished() ? '' : 'statut-nouvelle' }}">{{ $post->isPublished() ? 'En ligne' : 'Brouillon' }}</span></td>
                        <td>{{ ($post->published_at ?? $post->created_at)->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('blog.show', $post) }}" target="_blank" rel="noopener">Voir ↗</a>
                            <form action="{{ route('admin.posts.destroy', $post) }}" method="post" onsubmit="return confirm('Supprimer définitivement cet article ?')" style="margin-left:12px">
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
    {{ $posts->links('partials.pagination') }}
@endif
@endsection
