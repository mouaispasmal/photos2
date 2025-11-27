@extends('layout')

@section('title', 'Album : ' . $album->titre)

@section('content')
    <h1>{{ $album->titre }}</h1>
    <a href="{{ route('photos.create') }}" class="btn btn-primary mb-3">Ajouter une Photo</a>

    @if($album->photos->isEmpty())
        <p>Aucune photo dans cet album.</p>
    @else
        <div>
            @foreach($album->photos as $photo)
                <div>
                    <div>
                        <img src="{{ $photo->url }}" class="card-img-top" alt="{{ $photo->titre }}">
                        <div>
                            <h5>{{ $photo->titre }}</h5>
                            <form action="{{ route('photos.destroy', $photo) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button>Supprimer</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
