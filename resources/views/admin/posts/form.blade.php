@extends('layouts.admin')

@section('titre', $post->exists ? 'Modifier un article' : 'Écrire un article')

@section('contenu')
<p class="petit"><a href="{{ route('admin.posts.index') }}">← Tous les articles</a></p>
<div class="tete" style="margin:10px 0 24px">
    <h1>{{ $post->exists ? 'Modifier l\'article' : 'Écrire un article' }}</h1>
    @if($post->exists)<a class="btn btn-clair btn-petit" href="{{ route('blog.show', $post) }}" target="_blank" rel="noopener">Voir l'article ↗</a>@endif
</div>

<div class="deux-colonnes" style="margin-top:0">
    <form class="bloc" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @if($post->exists) @method('PUT') @endif

        <div class="champ-groupe">
            <label for="title">Titre</label>
            <input class="champ" id="title" name="title" value="{{ old('title', $post->title) }}" maxlength="120" placeholder="Quel frigo choisir pour une famille de 6 personnes ?" required>
            <span class="aide">Écrivez-le comme la question qu'un client taperait dans Google.</span>
        </div>
        <div class="champ-groupe">
            <label for="excerpt">Résumé</label>
            <textarea class="champ" id="excerpt" name="excerpt" rows="2" maxlength="300" required>{{ old('excerpt', $post->excerpt) }}</textarea>
            <span class="aide">Une ou deux phrases. C'est le texte affiché sous le titre dans Google.</span>
        </div>
        <div class="champ-groupe">
            <label for="body">Texte de l'article</label>
            <textarea class="champ" id="body" name="body" rows="20" style="font-family:ui-monospace,Menlo,Consolas,monospace;font-size:14px" required>{{ old('body', $post->body) }}</textarea>
        </div>
        <div class="deux">
            <div class="champ-groupe">
                <label for="category_id">Produits à montrer sous l'article</label>
                <select class="champ" id="category_id" name="category_id">
                    <option value="">Aucun</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((int) old('category_id', $post->category_id) === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="champ-groupe">
                <label for="photo">Image</label>
                <input class="champ" id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp">
                <span class="aide">Horizontale, environ 1600 × 900 px, 1,5 Mo maximum.</span>
            </div>
        </div>
        <label class="case" style="margin-bottom:18px"><input type="checkbox" name="published" value="1" @checked(old('published', $post->isPublished()))> <span><b>Publier sur le site.</b> Décochez pour garder l'article en brouillon.</span></label>
        <button class="btn" type="submit">Enregistrer</button>
    </form>

    <aside class="resume">
        <h2>Mettre en forme</h2>
        <table class="tableau">
            <tbody>
                <tr><th>## Mon sous-titre</th><td>Sous-titre</td></tr>
                <tr><th>**important**</th><td>Texte en gras</td></tr>
                <tr><th>- un point</th><td>Liste à puces</td></tr>
                <tr><th>1. une étape</th><td>Liste numérotée</td></tr>
                <tr><th>[texte](/produits)</th><td>Lien</td></tr>
                <tr><th>Ligne vide</th><td>Nouveau paragraphe</td></tr>
            </tbody>
        </table>
        <h3 style="margin:22px 0 8px">Pour bien se classer</h3>
        <ul class="petit" style="display:grid;gap:8px">
            <li>Répondez à une vraie question de client, avec vos chiffres et votre expérience.</li>
            <li>Visez 600 mots ou plus, avec des sous-titres.</li>
            <li>Ajoutez des liens vers vos produits et vers l'épargne-achat.</li>
            <li>N'utilisez pas de texte copié d'un autre site.</li>
        </ul>
    </aside>
</div>
@endsection
