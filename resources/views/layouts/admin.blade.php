<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Plateforme Éducative</title>
</head>
<body>
    <header>
        <h1>Zone Administrateur</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Déconnexion</button>
        </form>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>
