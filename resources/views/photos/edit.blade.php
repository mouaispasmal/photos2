@extends('layout')

@section('title', 'Modifier la Photo')

@section('content')
    <h1>Modifier la Photo</h1>

    <form action="{{ route('photos.update', $photo) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="titre">Titre</label>
            <input type="text" name="titre" id="titre" class="form-control" value="{{ old('titre', $photo->titre) }}" required>
            @error('titre')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="album_id">Album</label>
            <select name="album_id" id="album_id" class="form-control" required>
                <option value="">Sélectionner un album</option>
                @foreach($albums as $album)
                    <option value="{{ $album->id }}" {{ old('album_id', $photo->album_id) == $album->id ? 'selected' : '' }}>{{ $album->titre }}</option>
                @endforeach
            </select>
            @error('album_id')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="file">Fichier photo (optionnel)</label>
            <input type="file" name="file" id="file" class="form-control" accept="image/*">
            @error('file')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-warning">Mettre à jour la Photo</button>
    </form>

    <a href="{{ route('photos.index') }}" class="btn btn-primary mt-3">Retour à la liste des photos</a>
@endsection
