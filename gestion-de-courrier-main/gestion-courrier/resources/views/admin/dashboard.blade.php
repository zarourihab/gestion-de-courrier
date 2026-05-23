@extends('admin.layout')

@section('title', 'Dashboard Admin')
@section('page-title', 'Tableau de bord — Administration')
@section('breadcrumb', 'Accueil')

@section('content')
@php
use App\Models\User;
use App\Models\Courrier;
use App\Models\Parametre;

$nbUsers        = User::count();
$nbCourriers    = Courrier::count();
$nbEnAttente    = Courrier::where('status','en_attente')->count();
$nbTraites      = Courrier::whereIn('status',['traite','rejete','retrait'])->count();
$nbTypes        = Parametre::where('type','type_courrier')->count();
$nbMotifs       = Parametre::where('type','motif_rejet')->count();
@endphp

<div style="display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:24px;">

    <div class="admin-card" style="text-align:center; border-top:4px solid #0288D1;">
        <div style="font-size:32px; margin-bottom:6px;">👥</div>
        <div style="font-size:28px; font-weight:bold; color:#0288D1;">{{ $nbUsers }}</div>
        <div style="color:#555; font-size:13px;">Utilisateurs</div>
        <a href="{{ route('admin.utilisateurs.index') }}" class="btn-admin btn-primary-a" style="margin-top:10px;">Gérer</a>
    </div>

    <div class="admin-card" style="text-align:center; border-top:4px solid #28a745;">
        <div style="font-size:32px; margin-bottom:6px;">📬</div>
        <div style="font-size:28px; font-weight:bold; color:#28a745;">{{ $nbCourriers }}</div>
        <div style="color:#555; font-size:13px;">Courriers total</div>
        <a href="{{ route('courriers.index') }}" target="_blank" class="btn-admin btn-success-a" style="margin-top:10px;">Voir</a>
    </div>

    <div class="admin-card" style="text-align:center; border-top:4px solid #F97316;">
        <div style="font-size:32px; margin-bottom:6px;">⏳</div>
        <div style="font-size:28px; font-weight:bold; color:#F97316;">{{ $nbEnAttente }}</div>
        <div style="color:#555; font-size:13px;">En attente</div>
    </div>

    <div class="admin-card" style="text-align:center; border-top:4px solid #6c757d;">
        <div style="font-size:32px; margin-bottom:6px;">✅</div>
        <div style="font-size:28px; font-weight:bold; color:#6c757d;">{{ $nbTraites }}</div>
        <div style="color:#555; font-size:13px;">Traités / Archivés</div>
    </div>

    <div class="admin-card" style="text-align:center; border-top:4px solid #9C27B0;">
        <div style="font-size:32px; margin-bottom:6px;">📋</div>
        <div style="font-size:28px; font-weight:bold; color:#9C27B0;">{{ $nbTypes }}</div>
        <div style="color:#555; font-size:13px;">Types de courrier</div>
        <a href="{{ route('admin.types-courrier') }}" class="btn-admin btn-primary-a" style="margin-top:10px;">Gérer</a>
    </div>

    <div class="admin-card" style="text-align:center; border-top:4px solid #dc3545;">
        <div style="font-size:32px; margin-bottom:6px;">❌</div>
        <div style="font-size:28px; font-weight:bold; color:#dc3545;">{{ $nbMotifs }}</div>
        <div style="color:#555; font-size:13px;">Motifs de rejet</div>
        <a href="{{ route('admin.motifs-rejet') }}" class="btn-admin btn-danger-a" style="margin-top:10px;">Gérer</a>
    </div>
</div>

<!-- EXPORT EXCEL -->
<div class="admin-card" style="border-top:4px solid #217346; background:#F9FBE7;">
    <h3 style="color:#33691E;">📊 Export des données — Excel / CSV</h3>
    <p style="font-size:12px; color:#555; margin-bottom:14px;">
        Téléchargez les courriers au format CSV (compatible Excel). Les fichiers incluent tous les détails : numéro d'ordre, nom, CIN, destination, unité, statut, dates, historique de réaffectation.
    </p>
    <div style="display:flex; flex-wrap:wrap; gap:10px;">
        <a href="{{ route('admin.export') }}"
           class="btn-admin"
           style="background:#217346; color:#fff; border-color:#217346; font-weight:700; font-size:13px;">
            🗂️ Export complet (tous les courriers)
        </a>
        <a href="{{ route('export.status', ['status' => 'reaffecte']) }}"
           class="btn-admin"
           style="background:#F57C00; color:#fff; border-color:#F57C00;">
            🔄 Réaffectés
        </a>
        <a href="{{ route('export.status', ['status' => 'traite']) }}"
           class="btn-admin"
           style="background:#2E7D32; color:#fff; border-color:#2E7D32;">
            ✅ Traités
        </a>
        <a href="{{ route('export.status', ['status' => 'rejete']) }}"
           class="btn-admin"
           style="background:#B71C1C; color:#fff; border-color:#B71C1C;">
            ❌ Rejetés
        </a>
        <a href="{{ route('export.status', ['status' => 'en_attente']) }}"
           class="btn-admin"
           style="background:#E65100; color:#fff; border-color:#E65100;">
            ⏳ En attente
        </a>
        <a href="{{ route('export.status', ['status' => 'retrait']) }}"
           class="btn-admin"
           style="background:#37474F; color:#fff; border-color:#37474F;">
            📦 Archivés / Retirés
        </a>
    </div>
    <p style="font-size:11px; color:#777; margin-top:10px;">
        💡 Astuce : ouvrez le fichier CSV dans Excel, choisissez le séparateur « ; » (point-virgule) pour une mise en forme correcte.
    </p>
</div>

<!-- Quick links -->
<div class="admin-card">
    <h3>🚀 Accès rapide — Paramètres</h3>
    <div style="display:flex; flex-wrap:wrap; gap:10px;">
        <a href="{{ route('admin.types-courrier') }}" class="btn-admin btn-primary-a">📋 Types de courrier</a>
        <a href="{{ route('admin.motifs-rejet') }}"  class="btn-admin btn-danger-a">❌ Motifs de rejet</a>
        <a href="{{ route('admin.documents') }}"     class="btn-admin btn-success-a">📄 Documents livrés</a>
        <a href="{{ route('admin.remarques') }}"     class="btn-admin btn-warning-a">📝 Remarques</a>
        <a href="{{ route('admin.objets') }}"        class="btn-admin btn-secondary-a">🎯 Objets</a>
    </div>
</div>

<div class="admin-card">
    <h3>👥 Gestion des utilisateurs</h3>
    <div style="display:flex; gap:10px;">
        <a href="{{ route('admin.utilisateurs.index') }}"  class="btn-admin btn-primary-a">📋 Liste utilisateurs</a>
        <a href="{{ route('admin.utilisateurs.create') }}" class="btn-admin btn-success-a">➕ Nouvel utilisateur</a>
    </div>
</div>
@endsection
