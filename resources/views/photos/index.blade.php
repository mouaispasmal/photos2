@extends('layout')

@section('title', 'Liste des Photos')

@section('content')
    <div class="main-container">
        <h1 class="page-title">Liste des Photos</h1>

        <!-- Formulaire pour filtrer les photos -->
        <form method="GET" action="{{ route('photos.index') }}" class="form-container">
            <h2 class="form-title">Filtrer et Trier</h2>

            <div class="form">
                <!-- Champ de recherche pour le titre -->
                <div class="form-group">
                    <label for="titre" class="form-label">Titre :</label>
                    <input type="text" id="titre" name="titre" class="form-input" value="{{ request('titre') }}">
                </div>

                <!-- Sélecteur pour l'album -->
                <div class="form-group">
                    <label for="album_id" class="form-label">Album :</label>
                    <select name="album_id" id="album_id" class="form-input">
                        <option value="">Tous les albums</option>
                        @foreach($albums as $album)
                            <option value="{{ $album->id }}" {{ request('album_id') == $album->id ? 'selected' : '' }}>
                                {{ $album->titre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Sélecteur pour trier -->
                <div class="form-group">
                    <label for="sort" class="form-label">Trier par :</label>
                    <select name="sort" id="sort" class="form-input">
                        <option value="titre" {{ request('sort') == 'titre' ? 'selected' : '' }}>Titre</option>
                        <option value="note" {{ request('sort') == 'note' ? 'selected' : '' }}>Note</option>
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

        <!-- Lien pour ajouter une photo -->
        <div class="add-photo-link">
            <a href="{{ route('photos.create') }}" class="form-button">Ajouter une Photo</a>
        </div>

        <!-- Table des photos -->
        <table class="photo-table">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Album</th>
                    <th>Tags</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($photos as $photo)
                    <tr>
                        <td>{{ $photo->titre }}</td>
                        <td>{{ $photo->album->titre }}</td>
                        <td>
                            @foreach($photo->tags as $tag)
                                <span class="badge">{{ $tag->nom }}</span>
                            @endforeach
                        </td>
                        <td>
                            <a href="{{ route('photos.show', $photo) }}" class="btn btn-info">Voir</a>
                            <a href="{{ route('photos.edit', $photo) }}" class="btn btn-warning">Modifier</a>
                            <form action="{{ route('photos.destroy', $photo) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            {{ $photos->links() }}
        </div>
    </div>
@endsection
