<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Courrier</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
        }

        .app {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 240px;
            background: #dbeafe;
            padding: 30px 20px;
        }

        .sidebar a {
            display: block;
            margin: 15px 0;
            text-decoration: none;
            color: black;
        }

        .logout-btn {
            background: red;
            color: white;
            padding: 10px;
            border: none;
            cursor: pointer;
        }

        .content {
            flex: 1;
            padding: 40px;
        }
    </style>
</head>

<body>
<div class="app">

    <aside class="sidebar">
        <h2>Bureau d'ordre</h2>

        <a href="{{ url('/courriers') }}">Liste courriers</a>
        <a href="{{ url('/courriers/create') }}">Courrier arrivé</a>

        <hr>

        <p><strong>Connecté :</strong></p>
        <p>{{ Auth::user()->name ?? 'user' }}</p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Déconnexion</button>
        </form>
    </aside>

    <main class="content">
        @yield('content')
    </main>

</div>
</body>
</html>