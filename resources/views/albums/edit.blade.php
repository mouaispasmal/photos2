@extends('layout')

@section('title', 'Modifier l\'Album')

@section('content')
    <h1>Modifier l'Album</h1>
    <form action="{{ route('albums.update', $album) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="titre">Titre de l'Album</label>
            <input type="text" id="titre" name="titre" value="{{ old('titre', $album->titre) }}" required>
        </div>

        <button type="submit">Mettre à jour</button>
    </form>
@endsection
