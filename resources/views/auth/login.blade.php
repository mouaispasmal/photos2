@extends('layout')

@section('content')
<div style="max-width: 400px; margin: 50px auto; padding: 20px; background-color: #fff; border-radius: 10px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
    <h2 style="text-align: center; color: #6c5ce7;">Connexion</h2>
    <form method="POST" action="{{ route('login') }}" style="display: flex; flex-direction: column; gap: 15px;">
        @csrf
        <div>
            <label for="email" style="font-size: 14px; color: #333;">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ddd; font-size: 14px;">
            @error('email')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <label for="password" style="font-size: 14px; color: #333;">Mot de passe</label>
            <input type="password" name="password" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ddd; font-size: 14px;">
            @error('password')
                <span style="color: red; font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" style="padding: 10px 15px; background-color: #6c5ce7; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; transition: background-color 0.3s;">Se connecter</button>
    </form>
</div>
@endsection
