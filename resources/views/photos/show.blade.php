@extends('layout')

@section('title', 'Détails de la Photo')

@section('content')
    <h1>{{ $photo->titre }}</h1>
    <p><strong>Album:</strong> {{ $photo->album->titre }}</p>
    <img src="{{ $photo->url }}" alt="{{ $photo->titre }}" class="img-fluid">

    <h3>Tags</h3>
    <ul>
        @foreach($photo->tags as $tag)
            <li>
                {{ $tag->nom }}
                <!-- Formulaire pour dissocier un tag -->
                <form action="{{ route('tag.detach', ['photo' => $photo->id, 'tag' => $tag->id]) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Retirer</button>
                </form>
            </li>
        @endforeach
    </ul>

    <!-- Formulaire pour associer un nouveau tag à la photo -->
    <form action="{{ route('tag.attach', ['photo' => $photo->id]) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="tag" class="form-label">Ajouter un tag</label>
            <select name="tag" class="form-control">
                @foreach($tags as $tag)
                    <option value="{{ $tag->id }}">{{ $tag->nom }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-success">Ajouter</button>
    </form>
@endsection
