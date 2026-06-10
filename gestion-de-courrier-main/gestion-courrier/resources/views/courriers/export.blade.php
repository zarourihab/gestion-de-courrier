@extends('layouts.app')

@section('content')

@php
    $user       = Auth::user();
    $role       = $user?->role ?? (session('admin_logged_in') ? 'superadmin' : null);
    $chefRoles  = ['chef_service', 'chef_subdivision', 'chef_section'];
    $isAdmin    = session('admin_logged_in');

    $exportRoute = match(true) {
        in_array($role, $chefRoles)  => route('export.chef'),
        $role === 'gestionnaire'     => route('export.gestionnaire'),
        default                      => route('export.general'),
    };

    $typesCourrier = \App\Models\Parametre::valeurs('type_courrier') ?: \App\Http\Controllers\CourrierController::$typesCourrier;
@endphp

<div class="page-title">📊 Export Excel</div>

<div class="card" style="max-width:750px;">

    <div style="background:linear-gradient(90deg,#217346,#2E7D32); padding:14px 20px;
                display:flex; align-items:center; gap:10px; border-radius:4px; margin-bottom:24px;">
        <span style="font-size:22px;">📊</span>
        <div>
            <div style="font-weight:700; color:white; font-size:15px;">Exporter les données en Excel</div>
            <div style="font-size:11px; color:#C8E6C9; margin-top:2px;">Format CSV · {{ now()->format('d/m/Y') }}</div>
        </div>
    </div>

    <form method="GET" action="{{ $exportRoute }}">

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px; margin-bottom:18px;">

            <div>
                <label style="display:block; font-size:13px; font-weight:bold; color:#2E7D32; margin-bottom:5px;">
                    📅 Date début
                </label>
                <input type="date" name="date_debut"
                       style="width:100%; height:36px; padding:4px 10px; border:1px solid #AED581;
                              border-radius:4px; font-size:13px; background:#F9FBE7;">
            </div>

            <div>
                <label style="display:block; font-size:13px; font-weight:bold; color:#2E7D32; margin-bottom:5px;">
                    📅 Date fin
                </label>
                <input type="date" name="date_fin"
                       style="width:100%; height:36px; padding:4px 10px; border:1px solid #AED581;
                              border-radius:4px; font-size:13px; background:#F9FBE7;">
            </div>

            <div>
                <label style="display:block; font-size:13px; font-weight:bold; color:#2E7D32; margin-bottom:5px;">
                    📋 Type de courrier
                </label>
                <select name="type_courrier"
                        style="width:100%; height:36px; padding:4px 10px; border:1px solid #AED581;
                               border-radius:4px; font-size:13px; background:#F9FBE7;">
                    <option value="">— Tous les types —</option>
                    @foreach($typesCourrier as $type)
                        <option value="{{ $type }}">{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label style="display:block; font-size:13px; font-weight:bold; color:#2E7D32; margin-bottom:5px;">
                    🔖 Statut
                </label>
                <select name="status"
                        style="width:100%; height:36px; padding:4px 10px; border:1px solid #AED581;
                               border-radius:4px; font-size:13px; background:#F9FBE7;">
                    <option value="">— Tous les statuts —</option>
                    <option value="traite">✅ Traités</option>
                    <option value="rejete">❌ Rejetés</option>
                    <option value="en_attente">⏳ En attente</option>
                    <option value="reaffecte">🔄 Réaffectés</option>
                    <option value="retrait">🗄 Archivés / Retrait</option>
                </select>
            </div>

        </div>

        <button type="submit"
                style="width:100%; height:42px; background:#217346; color:white; border:none;
                       border-radius:4px; font-size:14px; font-weight:700; cursor:pointer;
                       display:flex; align-items:center; justify-content:center; gap:8px;">
            ⬇️ Générer le fichier Excel
        </button>

    </form>
</div>

<div class="card" style="max-width:750px;">
    <h3 style="font-size:14px; color:#0277BD; margin-bottom:12px; padding-bottom:8px; border-bottom:2px solid #E1F5FE;">
        ℹ️ Contenu du fichier exporté
    </h3>
    <ul style="font-size:13px; color:#555; line-height:2; padding-left:20px;">
        <li>N° ordre, Année, Identifiant</li>
        <li>Nom & Prénom / Raison Sociale, CIN, Adresse, Ville</li>
        <li>Type de courrier, Type d'attestation</li>
        <li>Impôts concernés, Années concernées, Objet, Remarque</li>
        <li>Date de réception, Destination, Unité assignée, Rôle assigné</li>
        <li>Statut, Date enregistrement, Dernière mise à jour</li>
    </ul>
    <p style="font-size:12px; color:#888; margin-top:10px;">
        Le fichier est au format CSV (séparateur <strong>;</strong>) compatible Excel avec encodage UTF-8.
    </p>
</div>

@endsection
