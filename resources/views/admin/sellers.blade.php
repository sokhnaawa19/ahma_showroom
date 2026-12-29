@extends('layouts.admin')

@section('titre', 'Vendeurs')

@section('contenu')
<h1>Vendeurs et livreurs</h1>
<p class="chapo" style="margin-bottom:24px">Ces codes sont ceux que vos clients saisissent dans « Vérifier mon vendeur ». Désactivez un code dès qu'une personne quitte l'équipe.</p>

<div class="deux-colonnes" style="margin-top:0">
    <div class="table-scroll">
        <table class="table-admin" style="min-width:520px">
            <thead><tr><th>Code</th><th>Nom</th><th>Rôle</th><th>État</th><th></th></tr></thead>
            <tbody>
                @foreach($sellers as $seller)
                    <tr>
                        <td><b>{{ $seller->code }}</b></td>
                        <td>{{ $seller->name }}</td>
                        <td>{{ $seller->role }}</td>
                        <td>
                            <form action="{{ route('admin.sellers.toggle', $seller) }}" method="post">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-petit {{ $seller->active ? '' : 'btn-clair' }}" type="submit">{{ $seller->active ? 'Actif' : 'Désactivé' }}</button>
                            </form>
                        </td>
                        <td>
                            <form action="{{ route('admin.sellers.destroy', $seller) }}" method="post" onsubmit="return confirm('Supprimer ce code ?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-petit" type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $sellers->links('partials.pagination') }}
    </div>

    <form class="resume" action="{{ route('admin.sellers.store') }}" method="post">
        @csrf
        <h2>Ajouter une personne</h2>
        <div class="champ-groupe">
            <label for="code">Code</label>
            <input class="champ" id="code" name="code" value="{{ old('code') }}" placeholder="AH-3072" required>
        </div>
        <div class="champ-groupe">
            <label for="name">Nom</label>
            <input class="champ" id="name" name="name" value="{{ old('name') }}" required>
        </div>
        <div class="champ-groupe">
            <label for="role">Rôle</label>
            <input class="champ" id="role" name="role" value="{{ old('role', 'Livreur') }}" required>
        </div>
        <button class="btn btn-large" type="submit" style="margin-top:0">Ajouter</button>
    </form>
</div>
@endsection
