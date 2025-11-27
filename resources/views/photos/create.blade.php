@extends('layout')

@section('title', 'Ajouter une Photo')

@section('content')
    <h1>Ajouter une Photo</h1>
    <form action="{{ route('photos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="titre" class="form-label">Titre de la Photo</label>
            <input type="text" class="form-control" id="titre" name="titre" required>
        </div>

        <div class="mb-3">
            <label for="album_id" class="form-label">Album</label>
            <select class="form-control" id="album_id" name="album_id" required>
                @foreach($albums as $album)
                    <option value="{{ $album->id }}">{{ $album->titre }}</option>
                @endforeach
            </select>
        </div>

        <!-- File input for image upload -->
        <div class="mb-3">
            <label for="file" class="form-label">Photo (URL)</label>
            <input type="text" class="form-control" id="file" name="file" placeholder="Url de la photo" required>
        </div>

        <div class="mb-3">
            <label for="tags" class="form-label">Tags</label>
            <select class="form-control" id="tags" name="tags[]" multiple>
                @foreach($tags as $tag)
                    <option value="{{ $tag->id }}">{{ $tag->nom }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Ajouter la Photo</button>
    </form>
@endsection
