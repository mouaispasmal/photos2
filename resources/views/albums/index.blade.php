@extends('layout')

@section('title', 'Liste des Albums')

@section('content')
    <div class="main-container">
        <h1 class="page-title">Liste des Albums</h1>

        <!-- Formulaire pour filtrer et trier les albums -->
        <form method="GET" action="{{ route('albums.index') }}" class="form-container">
            <h2 class="form-title">Filtrer et Trier</h2>

            <div class="form">
                <!-- Champ de recherche pour le titre -->
                <div class="form-group">
                    <label for="titre" class="form-label">Titre :</label>
                    <input type="text" id="titre" name="titre" class="form-input" value="{{ request('titre') }}">
                </div>

                <!-- Sélecteur pour trier -->
                <div class="form-group">
                    <label for="sort" class="form-label">Trier par :</label>
                    <select name="sort" id="sort" class="form-input">
                        <option value="titre" {{ request('sort') == 'titre' ? 'selected' : '' }}>Titre</option>
                        <option value="creation" {{ request('sort') == 'creation' ? 'selected' : '' }}>Date de création</option>
                    </select>
                </div>

                <!-- Sélecteur pour l'ordre -->
                <div class="form-group">
                    <label for="order" class="form-label">Ordre :</label>
                    <select name="order" id="order" class="form-input">
                        <option value="asc" {{ request('order') == 'asc' ? 'selected' : '' }}>Ascendant</option>
                        <option value="desc" {{ request('order') == 'desc' ? 'selected' : '' }}>Descendant</option>
                    </select>
                </div>

                <div>
                    <button type="submit" class="form-button">Appliquer les filtres</button>
                </div>
            </div>
        </form>

        <!-- Lien pour ajouter un album -->
        <div class="add-album-link">
            <a href="{{ route('albums.create') }}" class="form-button">Ajouter un Album</a>
        </div>

        <!-- Table des albums -->
        <table class="album-table">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Date de Création</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($albums as $album)
                    <tr>
                        <td>{{ $album->titre }}</td>
                        <td>{{ $album->creation ? $album->creation->format('d/m/Y') : 'Date inconnue' }}</td>
                        <td>
                            <a href="{{ route('albums.show', $album) }}" class="btn btn-info">Voir</a>
                            <a href="{{ route('albums.edit', $album) }}" class="btn btn-warning">Modifier</a>
                            <form action="{{ route('albums.destroy', $album) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
