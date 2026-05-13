<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Courrier</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f3f4f6; }
        .app { display: flex; min-height: 100vh; }
        .sidebar { width: 240px; background: #dbeafe; padding: 30px 20px; flex-shrink: 0; }
        .sidebar h2 { font-size: 15px; margin-bottom: 20px; color: #1e3a6e; border-bottom: 1px solid #aac4e0; padding-bottom: 10px; }
        .sidebar a { display: block; margin: 10px 0; text-decoration: none; color: #1a3a6b; padding: 5px 8px; border-radius: 4px; }
        .sidebar a:hover { background: #bfdbfe; }
        .sidebar hr { border: none; border-top: 1px solid #aac4e0; margin: 15px 0; }
        .sidebar .user-info { font-size: 12px; color: #555; margin-top: 10px; }
        .logout-btn { background: #dc3545; color: white; padding: 8px 12px; border: none; cursor: pointer; width: 100%; margin-top: 10px; border-radius: 4px; }
        .logout-btn:hover { background: #c82333; }
        .content { flex: 1; padding: 30px 40px; }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <h2>Gestion du Courrier</h2>
        <a href="{{ url('/') }}">&#127968; Tableau de bord</a>
        <hr>
        <a href="{{ url('/courriers/create') }}">&#128228; Courrier arrivé</a>
        <a href="{{ url('/reception') }}">&#128229; Mon courrier reçu</a>
        <a href="{{ url('/reaffectation') }}">&#8652; Réaffectation</a>
        <a href="{{ url('/traitement') }}">&#128221; Mon courrier à traiter</a>
        <a href="{{ url('/retrait') }}">&#128230; Retrait</a>
        <a href="{{ url('/courriers-archives') }}">&#128196; Mon courrier archivé</a>
        <hr>
        <a href="{{ url('/suivi') }}">&#128269; Suivi du courrier</a>
        <a href="{{ url('/courriers') }}">&#128202; Tous les courriers</a>
        <hr>
        <div class="user-info">
            <strong>Connecté :</strong><br>
            {{ Auth::user()->name ?? 'Utilisateur' }}
        </div>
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
