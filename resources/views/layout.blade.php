<!DOCTYPE html>
<html lang="en">
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bienvenue')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        /* Styles de base */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        header {
            background: #6c5ce7;
            padding: 15px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
            font-size: 24px;
        }

        .nav-links {
            display: flex;
            gap: 15px;
        }

        .btn, .nav-btn {
            background-color: #6c5ce7;
            color: #fff;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn:hover, .nav-btn:hover {
            background-color: #5a4dbf;
        }
    </style>
</head>
<body>
<header>
    <h1>Ma Galerie</h1>
    <div class="nav-links">
        <a href="{{ route('albums.index') }}" class="nav-btn">Accueil</a>
        <a href="{{ route('photos.index') }}" class="nav-btn">Galerie</a>

        @auth
            <!-- Si l'utilisateur est connecté -->
            <span class="nav-btn">Bonjour, {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn">Déconnexion</button>
            </form>
        @else
            <!-- Si l'utilisateur n'est pas connecté -->
            <a href="{{ route('login') }}" class="btn">Connexion</a>
            <a href="{{ route('register') }}" class="btn">Inscription</a>
        @endauth
    </div>
</header>

<main>
    @yield('content')
</main>
</body>
</html>

