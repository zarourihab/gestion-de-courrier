<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Courrier</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            font-size: 14px;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 210px;
            background: #c7d8ea;
            padding: 18px 14px;
            box-sizing: border-box;
            overflow-y: auto;
        }

        .sidebar h1 {
            font-size: 30px;
            margin-bottom: 20px;
        }

        .sidebar a {
            display: block;
            color: #1a1a8a;
            text-decoration: underline;
            font-size: 16px;
            margin: 8px 0;
        }

        .logout-btn {
            display: block;
            margin-top: 20px;
            background: #d60000;
            color: white;
            padding: 10px;
            border-radius: 4px;
            text-align: center;
            border: none;
            width: 100%;
            cursor: pointer;
        }

        .content {
            flex: 1;
            padding: 22px 30px;
        }

        .header-logos {
            background: white;
            border-radius: 12px;
            padding: 18px 30px;
            margin-bottom: 25px;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.10);
        }

        .header-logos img {
            max-height: 95px;
            object-fit: contain;
        }

        .logo-left { text-align: left; }
        .logo-center { text-align: center; }
        .logo-right { text-align: right; }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <h1>Bureau<br>d'ordre</h1>

        <a href="{{ route('courriers.index') }}">Liste courriers</a>
        <a href="{{ route('courriers.arrive') }}">Courrier arrivé</a>
        <a href="{{ route('reception.index') }}">Mon courrier reçu</a>

        <a href="#">Information verbale</a>
        <a href="#">Édition d'un reçu</a>

        <a href="{{ route('courriers.index') }}">MAJ courrier</a>
        <a href="{{ route('reaffectation.index') }}">Réaffectation courrier</a>
        <a href="{{ route('suivi.index') }}">Suivi du courrier</a>
        <a href="{{ route('traitement.index') }}">Mon courrier à traiter</a>
        <a href="{{ route('courriers.archived') }}">Archive</a>
        <a href="{{ route('retrait.index') }}">Retraits</a>

        <!-- LOGOUT -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                Déconnexion
            </button>
        </form>

    </aside>

    <!-- CONTENT -->
    <main class="content">

        <div class="header-logos">

            <div class="logo-left">
                <img src="{{ asset('images/logo-left.png') }}" alt="logo left">
            </div>

            <div class="logo-center">
                <img src="{{ asset('images/logo-center.png') }}" alt="logo center">
            </div>

            <div class="logo-right">
                <img src="{{ asset('images/logo-right.png') }}" alt="logo right">
            </div>

        </div>

        @yield('content')

    </main>

</div>

</body>
</html>