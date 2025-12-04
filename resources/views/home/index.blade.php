<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NIRD Quest</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .btn-3d {
            transform-style: preserve-3d;
            perspective: 600px;
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .btn-3d:active {
            transform: translateY(4px);
            box-shadow: 0 2px 0 rgba(0,0,0,0.25) !important;
        }
        .btn-3d .face {
            transform: translateZ(5px);
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen">

    <header class="bg-white shadow">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('welcome') }}" class="flex items-center gap-2">
                <img src="/logo.png" class="h-10" alt="logo">
                <span class="font-bold text-lg">NIRD Quest</span>
            </a>

            <nav class="flex gap-4">
                <a href="{{ route('welcome') }}">Accueil</a>
                <a href="{{ route('description') }}">Description</a>

                @auth
                    <a href="{{ route('quiz.score') }}">Score</a>
                    <a href="{{ route('quiz.talents') }}">Cartes</a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-red-600">Déconnexion</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Connexion</a>
                    <a href="{{ route('register') }}">Inscription</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container mx-auto px-4 py-10">
        @yield('content')
    </main>

</body>
</html>
