@extends('layouts.admin')

@section('titre', 'Affiches')

@section('contenu')
<h1>Affiches et images</h1>
<p class="chapo" style="margin-bottom:24px">Ajoutez la photo de l'accueil et vos affiches (Tabaski, rentrée, promotions). Avec des dates, une affiche apparaît et disparaît toute seule. Plusieurs affiches au même emplacement défilent au doigt.</p>

<div class="deux-colonnes" style="margin-top:0">
    <div>
        @if($banners->isEmpty())
            <div class="vide"><b>Aucune affiche pour le moment.</b>Le site affiche alors son visuel par défaut.</div>
        @else
            <div class="table-scroll">
                <table class="table-admin">
                    <thead><tr><th>Image</th><th>Titre et emplacement</th><th>Période</th><th>État</th><th></th></tr></thead>
                    <tbody>
                        @foreach($banners as $banner)
                            <tr>
                                <td><img src="{{ $banner->imageUrl() }}" alt="" style="width:120px;height:68px;object-fit:cover;border-radius:8px"></td>
                                <td><b>{{ $banner->title }}</b><br><span class="petit">{{ $banner->placementLabel() }}</span></td>
                                <td class="petit">
                                    {{ $banner->starts_at ? 'du '.$banner->starts_at->format('d/m/Y') : 'dès maintenant' }}<br>
                                    {{ $banner->ends_at ? 'au '.$banner->ends_at->format('d/m/Y') : 'sans date de fin' }}
                                </td>
                                <td>
                                    <form action="{{ route('admin.banners.toggle', $banner) }}" method="post">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-petit {{ $banner->active ? '' : 'btn-clair' }}" type="submit">{{ $banner->active ? ($banner->visible() ? 'En ligne' : 'Programmée') : 'Masquée' }}</button>
                                    </form>
                                </td>
                                <td>
                                    <form action="{{ route('admin.banners.destroy', $banner) }}" method="post" onsubmit="return confirm('Supprimer cette affiche ?')">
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
            {{ $banners->links('partials.pagination') }}
        @endif
    </div>

    <form class="resume" action="{{ route('admin.banners.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <h2>Ajouter une affiche</h2>
        <div class="champ-groupe">
            <label for="title">Titre</label>
            <input class="champ" id="title" name="title" value="{{ old('title') }}" placeholder="Offre Tabaski sur les frigos" required>
            <span class="aide">Sert de description de l'image pour les personnes malvoyantes et pour Google.</span>
        </div>
        <div class="champ-groupe">
            <label for="placement">Emplacement</label>
            <select class="champ" id="placement" name="placement" required>
                @foreach($placements as $cle => $emplacement)
                    <option value="{{ $cle }}" @selected(old('placement') === $cle)>{{ $emplacement['label'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="champ-groupe">
            <label for="photo">Image</label>
            <input class="champ" id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" required>
            <span class="aide">JPG, PNG ou WebP, 1,5 Mo maximum. Plus l'image est légère, plus le site s'ouvre vite sur mobile.</span>
        </div>
        <div class="champ-groupe">
            <label for="link">Lien quand on clique <span class="petit">(facultatif)</span></label>
            <input class="champ" id="link" name="link" value="{{ old('link') }}" placeholder="/produits?categorie=froid">
        </div>
        <div class="deux">
            <div class="champ-groupe">
                <label for="starts_at">Afficher à partir du</label>
                <input class="champ" id="starts_at" name="starts_at" type="date" value="{{ old('starts_at') }}">
            </div>
            <div class="champ-groupe">
                <label for="ends_at">Jusqu'au</label>
                <input class="champ" id="ends_at" name="ends_at" type="date" value="{{ old('ends_at') }}">
            </div>
        </div>
        <button class="btn btn-large" type="submit" style="margin-top:0">Ajouter</button>

        <h3 style="margin:22px 0 8px">Formats conseillés</h3>
        <ul class="petit" style="display:grid;gap:6px">
            @foreach($placements as $emplacement)
                <li><b>{{ $emplacement['label'] }}</b> — {{ $emplacement['format'] }}</li>
            @endforeach
        </ul>
    </form>
</div>
@endsection
