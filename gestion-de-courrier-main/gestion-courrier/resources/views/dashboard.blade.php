@extends('layouts.app')

@section('content')

<style>
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 28px;
}

.stat-card {
    background: white;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 2px 8px rgba(2,136,209,0.12);
    border-top: 4px solid #0288D1;
    transition: transform 0.15s;
}

.stat-card:hover { transform: translateY(-2px); }
.stat-card.orange { border-top-color: #e67e22; }
.stat-card.green  { border-top-color: #27ae60; }
.stat-card.red    { border-top-color: #c0392b; }
.stat-card.blue   { border-top-color: #0288D1; }

.stat-card .num {
    font-size: 42px;
    font-weight: bold;
    color: #0288D1;
    line-height: 1;
    margin: 8px 0;
}

.stat-card.orange .num { color: #e67e22; }
.stat-card.green  .num { color: #27ae60; }
.stat-card.red    .num { color: #c0392b; }
.stat-card.blue   .num { color: #0288D1; }

.stat-card .lbl {
    font-size: 13px;
    color: #666;
    font-weight: 600;
}

.stat-card .ico {
    font-size: 28px;
    margin-bottom: 6px;
}

.workflow-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 25px;
}

.wf-card {
    background: white;
    border-radius: 6px;
    padding: 18px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.08);
}

.wf-card h3 {
    font-size: 14px;
    color: #0277BD;
    margin-bottom: 14px;
    padding-bottom: 8px;
    border-bottom: 2px solid #e8f0f8;
    display: flex;
    align-items: center;
    gap: 8px;
}

.wf-steps {
    display: flex;
    align-items: center;
    gap: 0;
    flex-wrap: wrap;
}

.wf-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 10px 14px;
    background: #F0F9FF;
    border: 1px solid #B3E5FC;
    border-radius: 4px;
    min-width: 100px;
    text-align: center;
}

.wf-step .s-num {
    font-size: 20px;
    font-weight: bold;
    color: #0277BD;
}

.wf-step .s-lbl {
    font-size: 10px;
    color: #666;
    margin-top: 3px;
}

.wf-arrow {
    color: #0277BD;
    font-size: 18px;
    padding: 0 4px;
}

.links-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
}

.quick-link {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 16px;
    background: #F0F9FF;
    border: 1px solid #B3E5FC;
    border-radius: 6px;
    text-decoration: none;
    color: #0277BD;
    transition: all 0.15s;
    text-align: center;
}

.quick-link:hover {
    background: #0277BD;
    color: white;
    border-color: #0277BD;
}

.quick-link .q-icon { font-size: 24px; margin-bottom: 6px; }
.quick-link .q-lbl { font-size: 12px; font-weight: bold; }
</style>

<div class="page-title">🏠 Tableau de bord</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

{{-- ── EXPORT EXCEL AVEC FILTRES ─────────────────────────────────────── --}}
@php
    $exportRole = Auth::user()?->role ?? (session('admin_logged_in') ? 'superadmin' : null);
    $exportRoute = match(true) {
        in_array($exportRole, ['chef_service','chef_subdivision','chef_section']) => route('export.chef'),
        $exportRole === 'gestionnaire' => route('export.gestionnaire'),
        default => route('export.general'),
    };
@endphp

<div style="background:white; border:1px solid #AED581; border-radius:8px;
            margin-bottom:22px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,0.07);">

    {{-- En-tête --}}
    <div style="background:linear-gradient(90deg,#217346,#2E7D32); padding:11px 18px;
                display:flex; align-items:center; gap:10px;">
        <span style="font-size:20px;">📊</span>
        <span style="font-weight:700; color:white; font-size:14px; letter-spacing:.3px;">
            Exporter les données en Excel
        </span>
        <span style="margin-left:auto; font-size:11px; color:#C8E6C9;">
            Format CSV · {{ now()->format('d/m/Y') }}
        </span>
    </div>

    {{-- Formulaire --}}
    <form method="GET" action="{{ $exportRoute }}"
          style="padding:16px 20px; display:flex; flex-wrap:wrap; gap:16px; align-items:flex-end;">

        {{-- Du --}}
        <div style="display:flex; flex-direction:column; gap:4px;">
            <label style="font-size:12px; font-weight:700; color:#2E7D32;">📅 Du</label>
            <input type="date" name="date_debut"
                   style="height:34px; padding:4px 10px; border:1px solid #AED581;
                          border-radius:4px; font-size:13px; background:#F9FBE7; min-width:150px;">
        </div>

        {{-- Au --}}
        <div style="display:flex; flex-direction:column; gap:4px;">
            <label style="font-size:12px; font-weight:700; color:#2E7D32;">📅 Au</label>
            <input type="date" name="date_fin"
                   style="height:34px; padding:4px 10px; border:1px solid #AED581;
                          border-radius:4px; font-size:13px; background:#F9FBE7; min-width:150px;">
        </div>

        {{-- Type de courrier (statut) --}}
        <div style="display:flex; flex-direction:column; gap:4px;">
            <label style="font-size:12px; font-weight:700; color:#2E7D32;">📋 Type de courrier</label>
            <select name="status"
                    style="height:34px; padding:4px 10px; border:1px solid #AED581;
                           border-radius:4px; font-size:13px; background:#F9FBE7; min-width:200px;">
                <option value="">— Tous les courriers —</option>
                <option value="traite">✅ Courriers traités</option>
                <option value="rejete">❌ Courriers rejetés</option>
                <option value="en_attente">⏳ Courriers en attente</option>
                <option value="reaffecte">🔄 Courriers réaffectés</option>
            </select>
        </div>

        {{-- Bouton --}}
        <button type="submit"
                style="height:34px; padding:0 22px; background:#217346; color:white; border:none;
                       border-radius:4px; font-size:13px; font-weight:700; cursor:pointer;
                       display:flex; align-items:center; gap:7px; align-self:flex-end;">
            ⬇️ Générer le fichier Excel
        </button>

    </form>
</div>
{{-- ────────────────────────────────────────────────────────────────────── --}}

<!-- STATISTIQUES -->
<div class="stats-grid">
    <div class="stat-card blue">
        <div class="ico">📨</div>
        <div class="num">{{ $stats['total'] }}</div>
        <div class="lbl">Total courriers arrives</div>
    </div>
    <div class="stat-card orange">
        <div class="ico">⏳</div>
        <div class="num">{{ $stats['attente'] }}</div>
        <div class="lbl">En attente / En cours</div>
    </div>
    <div class="stat-card green">
        <div class="ico">✅</div>
        <div class="num">{{ $stats['traite'] }}</div>
        <div class="lbl">Courriers traités</div>
    </div>
    <div class="stat-card red">
        <div class="ico">❌</div>
        <div class="num">{{ $stats['rejete'] }}</div>
        <div class="lbl">Courriers rejetés</div>
    </div>
</div>

<div class="workflow-grid">
    <!-- ÉTAPES DU WORKFLOW -->
    <div class="wf-card">
        <h3>🔄 Étapes du workflow courrier</h3>
        <div class="wf-steps">
            <div class="wf-step">
                <div class="s-num">1</div>
                <div class="s-lbl">Enregistrement</div>
            </div>
            <div class="wf-arrow">→</div>
            <div class="wf-step">
                <div class="s-num">2</div>
                <div class="s-lbl">Réception</div>
            </div>
            <div class="wf-arrow">→</div>
            <div class="wf-step">
                <div class="s-num">3</div>
                <div class="s-lbl">Réaffectation</div>
            </div>
            <div class="wf-arrow">→</div>
            <div class="wf-step">
                <div class="s-num">4</div>
                <div class="s-lbl">Traitement</div>
            </div>
            <div class="wf-arrow">→</div>
            <div class="wf-step">
                <div class="s-num">5</div>
                <div class="s-lbl">Retrait</div>
            </div>
        </div>
    </div>

    <!-- ACCÈS RAPIDES -->
    <div class="wf-card">
        <h3>⚡ Accès rapides</h3>
        <div class="links-grid">
            <a href="{{ route('courriers.create') }}" class="quick-link">
                <span class="q-icon">✉</span>
                <span class="q-lbl">Nouveau courrier</span>
            </a>
            <a href="{{ route('reception.index') }}" class="quick-link">
                <span class="q-icon">📥</span>
                <span class="q-lbl">Réception</span>
            </a>
            <a href="{{ route('reaffectation.index') }}" class="quick-link">
                <span class="q-icon">🔄</span>
                <span class="q-lbl">Réaffectation</span>
            </a>
            <a href="{{ route('traitement.index') }}" class="quick-link">
                <span class="q-icon">📋</span>
                <span class="q-lbl">Traitement</span>
            </a>
            <a href="{{ route('retrait.index') }}" class="quick-link">
                <span class="q-icon">📦</span>
                <span class="q-lbl">Retrait</span>
            </a>
            <a href="{{ route('suivi.index') }}" class="quick-link">
                <span class="q-icon">🔍</span>
                <span class="q-lbl">Suivi</span>
            </a>
        </div>
    </div>
</div>

<!-- DERNIERS COURRIERS -->
<div class="card">
    <h3 style="font-size:15px; color:#0277BD; margin-bottom:15px; display:flex; align-items:center; gap:8px;">
        📊 Derniers courriers enregistrés
    </h3>
    <table class="tbl">
        <thead>
            <tr>
                <th>N° Ordre</th>
                <th>Année</th>
                <th>Nom / Raison Sociale</th>
                <th>CIN</th>
                <th>Type</th>
                <th>Destination</th>
                <th>Date Réception</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recents as $c)
                <tr>
                    <td><strong>{{ $c->numero_ordre }}</strong></td>
                    <td>{{ $c->annee }}</td>
                    <td style="text-align:left;">{{ $c->nom_prenom }}</td>
                    <td>{{ $c->cin ?: '—' }}</td>
                    <td>{{ $c->type_courrier }}</td>
                    <td style="font-size:11px;">{{ $c->destination }}</td>
                    <td>{{ $c->date_reception?->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge {{ $c->statusBadgeClass() }}">
                            {{ $c->statusLabel() }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('suivi.show', $c->id) }}" class="btn btn-info" style="font-size:11px; padding:3px 10px;">Suivi</a>
                        <a href="{{ route('courriers.show', $c->id) }}" class="btn" style="font-size:11px; padding:3px 10px;">Détail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="padding:30px; color:#999;">
                        Aucun courrier enregistré. <a href="{{ route('courriers.create') }}">Enregistrer le premier courrier →</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
