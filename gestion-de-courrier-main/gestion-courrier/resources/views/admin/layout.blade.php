<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Administration') — DRI Marrakech</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body {
    font-family: "Times New Roman", serif;
    font-size: 13px;
    background: #E1F5FE;
    min-height: 100vh;
}

/* ── Header officiel ────────────────────────────────────────── */
.site-header {
    background: white;
    border-bottom: 3px solid #0288D1;
    padding: 12px 40px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 2px 8px rgba(2,136,209,0.15);
}
.site-header img {
    height: 90px;
    width: auto;
    mix-blend-mode: multiply;
}
.site-subbar {
    background: #0288D1;
    color: white;
    text-align: center;
    font-size: 12px;
    font-weight: bold;
    padding: 6px;
    letter-spacing: 1px;
    font-family: Arial, sans-serif;
}

/* ── Corps : sidebar + contenu ──────────────────────────────── */
.app-body {
    display: flex;
    min-height: calc(100vh - 140px);
}

/* ── Sidebar ────────────────────────────────────────────────── */
.sidebar {
    width: 240px;
    background: #0277BD;
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    position: sticky;
    top: 0;
    height: 100vh;
    overflow-y: auto;
}

.sidebar-brand {
    padding: 14px 16px 12px;
    border-bottom: 1px solid rgba(255,255,255,0.2);
    text-align: center;
}
.admin-badge {
    background: #F97316;
    color: white;
    font-size: 10px;
    font-weight: bold;
    padding: 2px 8px;
    border-radius: 10px;
    display: inline-block;
    margin-top: 5px;
    font-family: Arial, sans-serif;
}

.sidebar-section {
    padding: 10px 12px 4px;
    color: #B3E5FC;
    font-size: 10px;
    font-family: Arial, sans-serif;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    border-top: 1px solid #0288D1;
    margin-top: 4px;
}

.sidebar-nav { flex: 1; padding: 4px 0; }

.sidebar-nav a {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 10px 18px;
    color: #E1F5FE;
    text-decoration: none;
    font-size: 13px;
    transition: background 0.15s;
    border-left: 3px solid transparent;
}
.sidebar-nav a:hover,
.sidebar-nav a.active {
    background: #0369A1;
    border-left-color: #F97316;
    color: #fff;
}
.sidebar-nav .nav-icon { font-size: 15px; width: 20px; text-align: center; }

.sidebar-footer {
    padding: 12px 18px;
    border-top: 1px solid #0288D1;
    margin-top: 10px;
}
.sidebar-footer .uname {
    font-size: 12px;
    color: #B3E5FC;
    margin-bottom: 6px;
}
.sidebar-footer .uname strong { color: white; display: block; }
.btn-logout-admin {
    display: block;
    width: 100%;
    padding: 8px;
    background: #F97316;
    color: white;
    border: none;
    border-radius: 3px;
    font-size: 13px;
    cursor: pointer;
    font-family: Arial, sans-serif;
    font-weight: bold;
    text-align: center;
    text-decoration: none;
}
.btn-logout-admin:hover { background: #EA580C; color: white; }

/* ── Main ───────────────────────────────────────────────────── */
.main-content {
    flex: 1;
    padding: 25px 30px;
    overflow-x: auto;
}

.page-title {
    font-size: 20px;
    font-weight: bold;
    color: #0277BD;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #B3E5FC;
}

/* ── Alerts ─────────────────────────────────────────────────── */
.alert-success {
    background: #d4edda;
    border-left: 4px solid #28a745;
    color: #155724;
    padding: 12px 16px;
    border-radius: 4px;
    margin-bottom: 18px;
    font-size: 13px;
}
.alert-danger {
    background: #f8d7da;
    border-left: 4px solid #dc3545;
    color: #721c24;
    padding: 12px 16px;
    border-radius: 4px;
    margin-bottom: 18px;
    font-size: 13px;
}
.alert-danger ul { margin: 4px 0 0 16px; }

/* ── Card ───────────────────────────────────────────────────── */
.admin-card {
    background: #fff;
    border: 1px solid #B3E5FC;
    border-radius: 6px;
    padding: 20px 24px;
    margin-bottom: 20px;
    box-shadow: 0 1px 4px rgba(2,136,209,0.06);
}
.admin-card h3 {
    color: #0277BD;
    font-size: 14px;
    margin-bottom: 14px;
    padding-bottom: 8px;
    border-bottom: 1px solid #E1F5FE;
}

/* ── Table ──────────────────────────────────────────────────── */
.admin-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}
.admin-table th {
    background: #0288D1;
    color: white;
    padding: 10px 12px;
    text-align: left;
    font-weight: bold;
}
.admin-table td {
    padding: 8px 12px;
    border-bottom: 1px solid #E1F5FE;
    vertical-align: middle;
}
.admin-table tr:nth-child(even) td { background: #F0F9FF; }
.admin-table tr:hover td { background: #BAE6FD; }

/* ── Buttons ────────────────────────────────────────────────── */
.btn-admin {
    padding: 5px 16px;
    border: none;
    border-radius: 4px;
    font-size: 12px;
    cursor: pointer;
    font-family: "Times New Roman", serif;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
}
.btn-primary-a   { background: #0288D1; color: white; }
.btn-primary-a:hover  { background: #0277BD; }
.btn-success-a   { background: #28a745; color: white; }
.btn-success-a:hover  { background: #218838; }
.btn-warning-a   { background: #ffc107; color: #333; }
.btn-warning-a:hover  { background: #e0a800; }
.btn-danger-a    { background: #dc3545; color: white; }
.btn-danger-a:hover   { background: #c82333; }
.btn-secondary-a { background: #6c757d; color: white; }
.btn-secondary-a:hover{ background: #5a6268; }

/* ── Form ───────────────────────────────────────────────────── */
.form-group { margin-bottom: 14px; }
.form-group label { display: block; font-weight: bold; margin-bottom: 4px; color: #0277BD; }
.form-control {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #B3E5FC;
    border-radius: 4px;
    font-size: 13px;
    font-family: "Times New Roman", serif;
    background: #F0F9FF;
    outline: none;
    transition: border-color 0.2s;
}
.form-control:focus { border-color: #0288D1; background: white; box-shadow: 0 0 0 2px rgba(2,136,209,0.15); }
.form-control.is-invalid { border-color: #dc3545; }
.invalid-feedback { color: #dc3545; font-size: 12px; margin-top: 3px; }

/* ── Badge role ─────────────────────────────────────────────── */
.role-badge {
    padding: 2px 10px;
    border-radius: 10px;
    font-size: 11px;
    font-family: Arial, sans-serif;
    font-weight: bold;
}
.role-admin            { background: #dc3545; color: white; }
.role-gestionnaire     { background: #0288D1; color: white; }
.role-accueil          { background: #28a745; color: white; }
.role-chef_service     { background: #7B1FA2; color: white; }
.role-chef_subdivision { background: #F57C00; color: white; }
.role-chef_section     { background: #00838F; color: white; }

/* ── Footer ─────────────────────────────────────────────────── */
.site-footer {
    background: #0277BD;
    color: #B3E5FC;
    text-align: center;
    padding: 10px;
    font-size: 11px;
    font-family: Arial, sans-serif;
}
</style>
</head>
<body>

<!-- ══ HEADER OFFICIEL (identique à l'app) ══ -->
<header class="site-header">
    <img src="{{ asset('images/logo-left.png') }}" alt="DGI">
    <img src="{{ asset('images/logo-center.png') }}" alt="Royaume du Maroc">
    <img src="{{ asset('images/logo-right.png') }}" alt="وزارة الاقتصاد والمالية">
</header>
<div class="site-subbar">
    GESTION DU COURRIER — SUB PART GUELIZ-TARGA-HM &nbsp;|&nbsp; ⚙️ ESPACE ADMINISTRATION
</div>

<!-- ══ CORPS ══ -->
<div class="app-body">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span class="admin-badge">⚙️ SUPER ADMIN</span>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-section">Tableau de bord</div>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon">🏠</span> Accueil Admin
            </a>

            <div class="sidebar-section">Utilisateurs</div>
            <a href="{{ route('admin.utilisateurs.index') }}" class="{{ request()->routeIs('admin.utilisateurs.index') ? 'active' : '' }}">
                <span class="nav-icon">👥</span> Gestion utilisateurs
            </a>
            <a href="{{ route('admin.utilisateurs.create') }}" class="{{ request()->routeIs('admin.utilisateurs.create') ? 'active' : '' }}">
                <span class="nav-icon">➕</span> Nouvel utilisateur
            </a>

            <div class="sidebar-section">Courriers</div>
            <a href="{{ route('admin.courriers.index') }}" class="{{ request()->routeIs('admin.courriers.*') ? 'active' : '' }}">
                <span class="nav-icon">📬</span> Gestion courriers
            </a>

            <div class="sidebar-section">Paramètres</div>
            <a href="{{ route('admin.types-courrier') }}" class="{{ request()->routeIs('admin.types-courrier') ? 'active' : '' }}">
                <span class="nav-icon">📋</span> Types de courrier
            </a>
            <a href="{{ route('admin.motifs-rejet') }}" class="{{ request()->routeIs('admin.motifs-rejet') ? 'active' : '' }}">
                <span class="nav-icon">❌</span> Motifs de rejet
            </a>
            <a href="{{ route('admin.documents') }}" class="{{ request()->routeIs('admin.documents') ? 'active' : '' }}">
                <span class="nav-icon">📄</span> Documents livrés
            </a>
            <a href="{{ route('admin.remarques') }}" class="{{ request()->routeIs('admin.remarques') ? 'active' : '' }}">
                <span class="nav-icon">📝</span> Remarques
            </a>
            <a href="{{ route('admin.objets') }}" class="{{ request()->routeIs('admin.objets') ? 'active' : '' }}">
                <span class="nav-icon">🎯</span> Objets courrier
            </a>

            <div class="sidebar-section">Application</div>
            <a href="{{ route('dashboard') }}" target="_blank">
                <span class="nav-icon">🔗</span> Voir l'application
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="uname">
                Connecté :
                <strong>{{ session('admin_login', 'Admin') }}</strong>
            </div>
            <a href="{{ route('admin.logout') }}" class="btn-logout-admin"
               onclick="return confirm('Confirmer la déconnexion ?')">
                ⬡ Déconnexion Admin
            </a>
        </div>
    </aside>

    <!-- CONTENU PRINCIPAL -->
    <main class="main-content">

        @if(session('success'))
            <div class="alert-success">✅ {{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert-danger">
                <strong>⚠️ Erreurs :</strong>
                <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('content')
    </main>

</div>

<!-- ══ FOOTER ══ -->
<footer class="site-footer">
    Direction Régionale des Impôts de Marrakech &nbsp;|&nbsp;
    SUB PART GUELIZ-TARGA-HM &nbsp;|&nbsp;
    Administration &copy; {{ date('Y') }}
</footer>

</body>
</html>
