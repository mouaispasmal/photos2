@extends('layout')

@section('title', 'Créer un Album')

@section('content')
    <h1>Créer un Album</h1>
    <form action="{{ route('albums.store') }}" method="POST">
        @csrf
        <div>
            <label for="titre">Titre de l'Album</label>
            <input type="text" id="titre" name="titre" required>
        </div>
        <button type="submit">Créer</button>
    </form>
@endsection
