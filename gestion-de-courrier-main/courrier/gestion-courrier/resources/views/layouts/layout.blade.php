<!DOCTYPE html>
<html>
<head>
    <title>Gestion Courrier</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef3f8;
            color: #1f2937;
        }

        /* ===== LOGOS ===== */
        .top-logos {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
            background: #f5f5f5;
            border-bottom: 2px solid #dbeafe;
        }

        .top-logos img {
            height: 70px;
        }

        .logo-center {
            text-align: center;
        }

        .logo-center h3 {
            margin: 5px 0 0;
            font-weight: bold;
        }

        /* ===== APP ===== */
        .app {
            display: flex;
            min-height: calc(100vh - 100px);
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #d8ecff, #bcdcf7);
            padding: 20px;
            border-right: 1px solid #aac7df;
        }

        .brand {
            background: white;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
        }

        .brand h3 {
            margin: 0;
            color: #0f4c81;
        }

        .menu-title {
            font-weight: bold;
            margin: 20px 0 10px;
            color: #0f4c81;
        }

        .sidebar a {
            display: block;
            padding: 10px 12px;
            margin: 6px 0;
            color: #1f2937;
            text-decoration: none;
            border-radius: 8px;
            background: rgba(255,255,255,.45);
            transition: .2s;
        }

        .sidebar a:hover {
            background: #2d89ef;
            color: white;
        }

        .content {
            flex: 1;
            padding: 30px;
        }

        .top-header {
            background: white;
            padding: 18px 25px;
            border-radius: 14px;
            margin-bottom: 25px;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
            display: flex;
            justify-content: space-between;
        }

        .top-header h2 {
            margin: 0;
            color: #0f4c81;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .btn {
            padding: 10px 16px;
            border-radius: 8px;
            background: #2d89ef;
            color: white;
            border: none;
            cursor: pointer;
        }

        .btn-danger {
            background: #dc3545;
        }

        .btn-secondary {
            background: #6b7280;
        }

        .user-box {
            background: white;
            padding: 12px;
            border-radius: 10px;
            margin-top: 25px;
        }
    </style>
</head>

<body>

<!-- ===== LOGOS ===== -->
<div class="top-logos">
    <img src="{{ asset('images/logo-left.png') }}">

    <div class="logo-center">
        <img src="{{ asset('images/logo-center.png') }}">
        <h3>Royaume du Maroc</h3>
    </div>

    <img src="{{ asset('images/logo-right.png') }}">
</div>

<!-- ===== APP ===== -->
<div class="app">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="brand">
            <h3>GESTION COURRIER</h3>
            <small>Bureau d'ordre</small>
        </div>

        <div class="menu-title">Menu</div>

        <a href="/courriers">Liste courriers</a>
        <a href="/courriers/create">Courrier arrivé</a>
        <a href="#">Information verbale</a>
        <a href="#">Édition d'un reçu</a>
        <a href="#">Recherche courrier</a>
        <a href="#">Réaffectation courrier</a>
        <a href="#">Suivi du courrier</a>

        @auth
        <div class="user-box">
            <b>Connecté :</b>
            <p>{{ auth()->user()->name }}</p>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-danger">Déconnexion</button>
            </form>
        </div>
        @endauth
    </div>

    <!-- CONTENT -->
    <div class="content">

        <div class="top-header">
            <h2>Gestion des courriers</h2>
            <span>{{ date('d/m/Y') }}</span>
        </div>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @yield('content')

    </div>

</div>

</body>
</html>