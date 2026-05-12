<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Courrier</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef3f8;
            color: #1f2937;
        }

        /* ── LOGOS ── */
        .top-logos {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
            background: #f5f5f5;
            border-bottom: 2px solid #dbeafe;
        }
        .top-logos img { height: 70px; }

        /* ── APP ── */
        .app {
            display: flex;
            min-height: calc(100vh - 102px);
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 240px;
            background: linear-gradient(180deg, #d8ecff, #bcdcf7);
            padding: 20px;
            border-right: 1px solid #aac7df;
            flex-shrink: 0;
        }
        .brand {
            background: white;
            padding: 12px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
        }
        .brand h3 { margin: 0; color: #0f4c81; font-size: 15px; }

        .sidebar a {
            display: block;
            padding: 9px 12px;
            margin: 5px 0;
            color: #1f2937;
            text-decoration: none;
            border-radius: 8px;
            background: rgba(255,255,255,.45);
            font-size: 14px;
            transition: .2s;
        }
        .sidebar a:hover { background: #2d89ef; color: white; }

        .user-box {
            background: white;
            padding: 12px;
            border-radius: 10px;
            margin-top: 25px;
            font-size: 14px;
        }

        /* ── CONTENT ── */
        .content { flex: 1; padding: 30px; }

        /* ── MESSAGES ── */
        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        /* ── BUTTONS ── */
        .btn {
            display: inline-block;
            padding: 9px 16px;
            border-radius: 8px;
            background: #2d89ef;
            color: white;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-secondary { background: #6b7280; }
        .btn-danger    { background: #dc3545; }
    </style>
</head>

<body>

<!-- LOGOS -->
<div class="top-logos">
    <img src="{{ asset('images/logo-left.png') }}" alt="logo">
    <img src="{{ asset('images/logo-center.png') }}" alt="logo">
    <img src="{{ asset('images/logo-right.png') }}" alt="logo">
</div>

<!-- APP -->
<div class="app">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="brand">
            <h3>Bureau d'ordre</h3>
        </div>

        <a href="{{ url('/courriers') }}">📋 Liste courriers</a>
        <a href="{{ url('/courriers/create') }}">📥 Courrier arrivé</a>
        <a href="{{ url('/courriers/recherche') }}">🔍 Recherche courrier</a>

        @auth
        <div class="user-box">
            <b>Connecté :</b><br>
            {{ auth()->user()->name }}
            <form method="POST" action="{{ route('logout') }}" style="margin-top:10px;">
                @csrf
                <button class="btn btn-danger" style="width:100%;">Déconnexion</button>
            </form>
        </div>
        @endauth
    </div>

    <!-- CONTENT -->
    <div class="content">

        @if(session('success'))
            <div class="success">✅ {{ session('success') }}</div>
        @endif

        @yield('content')
    </div>

</div>

</body>
</html>