@extends('layout')

@section('content')
<div class="form-container">
    <h2 class="form-title">Inscription</h2>
    <form method="POST" action="{{ route('register') }}" class="form">
        @csrf
        <div class="form-group">
            <label for="name" class="form-label">Nom</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="form-input">
            @error('name')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="form-input">
            @error('email')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="password" name="password" required class="form-input">
            @error('password')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" required class="form-input">
        </div>
        <button type="submit" class="form-button">S'inscrire</button>
    </form>
</div>
@endsection
