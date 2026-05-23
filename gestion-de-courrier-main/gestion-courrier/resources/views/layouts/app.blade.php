<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion du Courrier — DRI Marrakech</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: Arial, sans-serif;
    background: #E1F5FE;
    min-height: 100vh;
}

/* ═══════════════════════════════════════
   CORPS : SIDEBAR + CONTENU
═══════════════════════════════════════ */
.app-body {
    display: flex;
    min-height: calc(100vh - 140px);
}

.sidebar {
    width: 230px;
    background: #0277BD;
    flex-shrink: 0;
    padding: 0;
    position: sticky;
    top: 0;
    height: 100vh;
    overflow-y: auto;
}

.sidebar-section {
    padding: 12px 15px 5px;
    font-size: 10px;
    font-weight: bold;
    color: #B3E5FC;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-top: 1px solid #0288D1;
    margin-top: 5px;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    color: #E1F5FE;
    text-decoration: none;
    font-size: 13px;
    transition: background 0.15s;
    border-left: 3px solid transparent;
}

.sidebar a:hover,
.sidebar a.active {
    background: #0369A1;
    color: white;
    border-left-color: #F97316;
}

.sidebar a .icon {
    font-size: 15px;
    width: 20px;
    text-align: center;
}

.sidebar-user {
    padding: 12px 18px;
    border-top: 1px solid #0288D1;
    margin-top: 10px;
}

.sidebar-user .uname {
    font-size: 12px;
    color: #B3E5FC;
    margin-bottom: 6px;
}

.sidebar-user .uname strong {
    color: white;
    display: block;
}

.btn-logout {
    width: 100%;
    padding: 8px;
    background: #F97316;
    color: white;
    border: none;
    cursor: pointer;
    font-size: 13px;
    border-radius: 3px;
    font-weight: bold;
}

.btn-logout:hover { background: #EA580C; }

/* ═══════════════════════════════════════
   CONTENU PRINCIPAL
═══════════════════════════════════════ */
.main-content {
    flex: 1;
    padding: 25px 30px;
    overflow-x: auto;
}

/* ═══════════════════════════════════════
   COMPOSANTS COMMUNS
═══════════════════════════════════════ */
.page-title {
    font-size: 20px;
    font-weight: bold;
    color: #0277BD;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #B3E5FC;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    padding: 12px 16px;
    border-radius: 4px;
    margin-bottom: 18px;
    border-left: 4px solid #28a745;
    font-size: 14px;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    padding: 12px 16px;
    border-radius: 4px;
    margin-bottom: 18px;
    border-left: 4px solid #dc3545;
    font-size: 14px;
}

.card {
    background: white;
    border-radius: 6px;
    padding: 20px;
    box-shadow: 0 1px 4px rgba(2,136,209,0.12);
    margin-bottom: 20px;
}

.tbl {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

.tbl th {
    background: #0288D1;
    color: white;
    padding: 10px 8px;
    text-align: center;
    font-size: 12px;
    font-weight: 600;
}

.tbl td {
    padding: 9px 8px;
    text-align: center;
    border-bottom: 1px solid #E1F5FE;
    color: #333;
}

.tbl tr:nth-child(even) td { background: #F0F9FF; }
.tbl tr:hover td { background: #BAE6FD; }

.btn {
    display: inline-block;
    padding: 6px 16px;
    border: 1px solid #ccc;
    background: #f0f0f0;
    color: #333;
    text-decoration: none;
    font-size: 13px;
    cursor: pointer;
    border-radius: 3px;
    transition: background 0.15s;
}

.btn:hover { background: #e0e0e0; }

.btn-primary { background: #0288D1; color: white; border-color: #0288D1; }
.btn-primary:hover { background: #0277BD; }

.btn-success { background: #28a745; color: white; border-color: #28a745; }
.btn-success:hover { background: #218838; }

.btn-danger { background: #dc3545; color: white; border-color: #dc3545; }
.btn-danger:hover { background: #c82333; }

.btn-info { background: #29B6F6; color: white; border-color: #29B6F6; }
.btn-info:hover { background: #0288D1; }

.badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 10px;
    font-size: 11px;
    font-weight: bold;
    white-space: nowrap;
}

.badge-warning   { background: #fff3cd; color: #856404; }
.badge-info      { background: #B3E5FC; color: #014361; }
.badge-success   { background: #d4edda; color: #155724; }
.badge-danger    { background: #f8d7da; color: #721c24; }
.badge-dark      { background: #d6d8db; color: #1b1e21; }
.badge-secondary { background: #e2e3e5; color: #383d41; }
.badge-primary   { background: #E1F5FE; color: #014361; }
.badge-en-cours  { background: #fff0b3; color: #7a5c00; border: 1px solid #f0c000; }

.search-bar {
    background: white;
    padding: 15px 20px;
    border-radius: 6px;
    margin-bottom: 18px;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
    box-shadow: 0 1px 3px rgba(2,136,209,0.10);
}

.search-bar label {
    font-size: 13px;
    font-weight: bold;
    color: #0277BD;
}

.search-bar input,
.search-bar select {
    height: 32px;
    padding: 4px 8px;
    border: 1px solid #B3E5FC;
    border-radius: 3px;
    font-size: 13px;
    background: #F0F9FF;
}

.info-line {
    font-size: 14px;
    color: #555;
    margin-bottom: 12px;
    padding: 8px 15px;
    background: #E1F5FE;
    border-radius: 4px;
    border-left: 3px solid #0288D1;
}

/* ═══════════════════════════════════════
   FOOTER
═══════════════════════════════════════ */
.site-footer {
    background: #0277BD;
    color: #B3E5FC;
    text-align: center;
    padding: 10px;
    font-size: 11px;
}
</style>
</head>
<body>

<!-- ══ HEADER OFFICIEL ══ -->
<header style="background:white; border-bottom:3px solid #0288D1; padding:12px 40px; display:flex; align-items:center; justify-content:space-between; box-shadow:0 2px 8px rgba(2,136,209,0.15);">
    <img src="{{ asset('images/logo-left.png') }}" alt="DGI" style="height:90px; width:auto;">
    <img src="{{ asset('images/logo-center.png') }}" alt="Royaume du Maroc" style="height:90px; width:auto;">
    <img src="{{ asset('images/logo-right.png') }}" alt="وزارة الاقتصاد والمالية" style="height:90px; width:auto;">
</header>
<div style="background:#0288D1; color:white; text-align:center; font-size:12px; font-weight:bold; padding:6px; letter-spacing:1px;">
    GESTION DU COURRIER — SUB PART GUELIZ-TARGA-HM
</div>

<!-- ══ CORPS ══ -->
<div class="app-body">

    <!-- SIDEBAR -->
    <aside class="sidebar">
    @php
        $userRole  = Auth::user()?->role ?? (session('admin_logged_in') ? 'superadmin' : null);
        $isChef    = in_array($userRole, ['chef_service', 'chef_subdivision', 'chef_section']);
        $chefLabels = [
            'chef_service'     => ['icon' => '👔', 'label' => 'Chef de Service'],
            'chef_subdivision' => ['icon' => '🏢', 'label' => 'Chef de Subdivision'],
            'chef_section'     => ['icon' => '📁', 'label' => 'Chef de Section'],
        ];
    @endphp

        {{-- NAVIGATION COMMUNE --}}
        <div class="sidebar-section" style="margin-top:10px;">Navigation</div>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="icon">🏠</span> Tableau de bord
        </a>

        @if($isChef)
        {{-- ══ MENU POUR CHEFS ══ --}}
        <div class="sidebar-section">Mes Courriers</div>
        <a href="{{ route('chef.index') }}" class="{{ request()->routeIs('chef.*') ? 'active' : '' }}">
            <span class="icon">{{ $chefLabels[$userRole]['icon'] ?? '👤' }}</span>
            {{ $chefLabels[$userRole]['label'] ?? 'Mes courriers' }}
        </a>

        <div class="sidebar-section">Consultation</div>
        <a href="{{ route('suivi.index') }}" class="{{ request()->routeIs('suivi.*') ? 'active' : '' }}">
            <span class="icon">🔍</span> Suivi du courrier
        </a>

        @else
        {{-- ══ MENU STANDARD (accueil, gestionnaire, admin) ══ --}}
        <div class="sidebar-section">Courrier Arrivé</div>
        <a href="{{ route('courriers.create') }}" class="{{ request()->routeIs('courriers.create') ? 'active' : '' }}">
            <span class="icon">✉</span> Enregistrer courrier
        </a>
        <a href="{{ route('courriers.arrive') }}" class="{{ request()->routeIs('courriers.arrive') ? 'active' : '' }}">
            <span class="icon">📨</span> Courriers arrivés
        </a>

        <div class="sidebar-section">Workflow</div>
        <a href="{{ route('reaffectation.index') }}" class="{{ request()->routeIs('reaffectation.*') ? 'active' : '' }}">
            <span class="icon">🔄</span> Réaffectation
        </a>
        <a href="{{ route('traitement.index') }}" class="{{ request()->routeIs('traitement.*') ? 'active' : '' }}">
            <span class="icon">📋</span> Traitement
        </a>
        <a href="{{ route('retrait.index') }}" class="{{ request()->routeIs('retrait.*') ? 'active' : '' }}">
            <span class="icon">📦</span> Retrait
        </a>

        <div class="sidebar-section">Consultation</div>
        <a href="{{ route('suivi.index') }}" class="{{ request()->routeIs('suivi.*') ? 'active' : '' }}">
            <span class="icon">🔍</span> Suivi du courrier
        </a>
        <a href="{{ route('courriers.archived') }}" class="{{ request()->routeIs('courriers.archived') ? 'active' : '' }}">
            <span class="icon">🗄</span> Archives
        </a>
        @endif

        <div class="sidebar-user">
            <div class="uname">
                Connecté :
                <strong>{{ Auth::user()->name ?? session('admin_login', 'Utilisateur') }}</strong>
                @if($userRole && $userRole !== 'superadmin')
                <span style="display:inline-block; background:#F97316; color:white; font-size:9px; font-weight:bold;
                             padding:1px 6px; border-radius:8px; margin-top:3px;">
                    @if($isChef) {{ $chefLabels[$userRole]['icon'] ?? '' }}
                    @elseif($userRole === 'gestionnaire') 📋
                    @elseif($userRole === 'accueil') 🖥
                    @elseif($userRole === 'admin') ⚙️
                    @endif
                    {{ ucfirst(str_replace('_', ' ', $userRole)) }}
                </span>
                @endif
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">⬡ Déconnexion</button>
            </form>
        </div>

    </aside>

    <!-- CONTENU PRINCIPAL -->
    <main class="main-content">
        @yield('content')
    </main>

</div>

<!-- ══ FOOTER ══ -->
<footer class="site-footer">
    Direction Régionale des Impôts de Marrakech &nbsp;|&nbsp;
    SUB PART GUELIZ-TARGA-HM &nbsp;|&nbsp;
    Gestion du Courrier &copy; {{ date('Y') }}
</footer>

</body>
</html>
