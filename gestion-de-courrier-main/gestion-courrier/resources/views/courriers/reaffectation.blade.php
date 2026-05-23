@extends('layouts.app')

@section('content')

<div class="page-title">🔄 Réaffectation du courrier</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<div class="search-bar">
    <form method="GET" action="{{ route('reaffectation.index') }}" style="display:flex; flex-wrap:wrap; gap:10px; align-items:center; width:100%;">
        <label>N° ordre :</label>
        <input type="text" name="numero_ordre" value="{{ request('numero_ordre') }}" style="width:80px;" placeholder="N°">
        <label>Année :</label>
        <input type="text" name="annee" value="{{ request('annee') }}" style="width:70px;" placeholder="2026">
        <button type="submit" class="btn btn-primary">🔍 Chercher</button>
        <a href="{{ route('reaffectation.index') }}" class="btn">✕ Effacer</a>
    </form>
</div>

<div class="info-line" style="display:flex; align-items:center; justify-content:space-between;">
    <span>Courriers disponibles pour réaffectation : <strong>{{ count($courriers) }}</strong></span>
    <span id="selectionInfo" style="display:none; color:#0277BD; font-weight:bold; font-size:13px;"></span>
</div>

{{-- BARRE DE SÉLECTION GROUPÉE --}}
<div id="bulkBar" style="display:none; position:sticky; top:0; z-index:100;
     background:linear-gradient(90deg,#0277BD,#0288D1); color:white;
     padding:12px 20px; border-radius:6px; margin-bottom:16px;
     display:none; align-items:center; gap:16px; box-shadow:0 4px 12px rgba(2,119,189,0.35);">
    <span style="font-size:18px;">✅</span>
    <span id="bulkCount" style="font-weight:bold; font-size:14px;"></span>
    <button type="button" onclick="openBulkModal()"
            class="btn btn-success" style="font-size:13px; padding:7px 20px; font-weight:bold;">
        🔄 Réaffecter la sélection
    </button>
    <button type="button" onclick="clearSelection()"
            class="btn" style="font-size:12px; padding:5px 14px; background:rgba(255,255,255,0.2);
            color:white; border-color:rgba(255,255,255,0.4);">
        ✕ Désélectionner tout
    </button>
</div>

<div class="card" style="padding:0;">
<table class="tbl">
    <thead>
        <tr>
            <th style="width:40px;">
                <input type="checkbox" id="masterCheck" onclick="toggleAll(this)"
                       style="width:16px; height:16px; cursor:pointer;">
            </th>
            <th>N° ordre</th>
            <th>Année</th>
            <th>Identifiant</th>
            <th>Nom & Prénom / RS</th>
            <th>CIN</th>
            <th>Adresse</th>
            <th>Date réception</th>
            <th>Type courrier</th>
            <th>Destination actuelle</th>
            <th>Statut</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($courriers as $c)
        <tr id="row-{{ $c->id }}">
            <td>
                <input type="checkbox" class="row-check" value="{{ $c->id }}"
                       onchange="updateBulkBar()"
                       style="width:16px; height:16px; cursor:pointer;">
            </td>
            <td><strong>{{ $c->numero_ordre }}</strong></td>
            <td>{{ $c->annee }}</td>
            <td>{{ $c->identifiant ?: 'NI' }}</td>
            <td style="text-align:left;">{{ $c->nom_prenom }}</td>
            <td>{{ $c->cin ?: '—' }}</td>
            <td style="font-size:11px; text-align:left;">{{ $c->adresse ?: '—' }}</td>
            <td>{{ $c->date_reception?->format('d/m/Y') }}</td>
            <td>{{ $c->type_courrier }}</td>
            <td style="font-size:11px;">
                {{ $c->destination }}
                @if($c->assigned_unit)
                    <br><small style="color:#0277BD; font-weight:bold;">📍 {{ $c->assigned_unit }}</small>
                @endif
            </td>
            <td><span class="badge {{ $c->statusBadgeClass() }}">{{ $c->statusLabel() }}</span></td>
            <td>
                <button type="button" class="btn btn-primary" style="font-size:11px; padding:4px 10px;"
                    onclick="openSingleModal({{ $c->id }}, '{{ addslashes($c->nom_prenom) }}', {{ $c->numero_ordre }}, {{ $c->annee }})">
                    🔄 Réaffecter
                </button>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="12" style="padding:30px; color:#999; text-align:center;">
                Aucun courrier disponible pour réaffectation.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

{{-- ============================================================
     MODAL RÉAFFECTATION
     ============================================================ --}}
<div id="reaffectModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:999; align-items:center; justify-content:center;">
<div style="background:#fff; border-radius:10px; padding:30px 32px; width:620px; max-width:95vw; max-height:90vh; overflow-y:auto; box-shadow:0 12px 48px rgba(0,0,0,0.25);">

    <h3 style="color:#0277BD; margin:0 0 4px 0; font-size:17px; display:flex; align-items:center; gap:8px;">
        🔄 Réaffectation du courrier
    </h3>
    <p id="modalLabel" style="color:#555; font-size:13px; margin:0 0 22px 0; padding-bottom:14px; border-bottom:2px solid #E1F5FE;"></p>

    <form id="reaffectForm" method="POST">
        @csrf
        <div id="hiddenIds"></div>
        <input type="hidden" name="assigned_role" id="hiddenRole">
        <input type="hidden" name="assigned_unit" id="hiddenUnit">

        {{-- ÉTAPE 1 : Choisir le rôle cible --}}
        <div style="margin-bottom:20px;">
            <label style="display:block; font-weight:700; color:#0277BD; margin-bottom:10px; font-size:13px;">
                Étape 1 — Choisir le destinataire :
            </label>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">

                <div class="role-card" id="card_chef_service"
                     onclick="selectRole('chef_service')"
                     style="flex:1; min-width:130px; border:2px solid #B3E5FC; border-radius:8px;
                            padding:12px 8px; cursor:pointer; text-align:center; transition:all .15s;
                            background:#F0F9FF;">
                    <div style="font-size:22px; margin-bottom:4px;">👔</div>
                    <div style="font-weight:700; font-size:11px; color:#7B1FA2;">Chef de Service</div>
                    <div style="font-size:10px; color:#999; margin-top:2px;">Services</div>
                </div>

                <div class="role-card" id="card_chef_subdivision"
                     onclick="selectRole('chef_subdivision')"
                     style="flex:1; min-width:130px; border:2px solid #B3E5FC; border-radius:8px;
                            padding:12px 8px; cursor:pointer; text-align:center; transition:all .15s;
                            background:#F0F9FF;">
                    <div style="font-size:22px; margin-bottom:4px;">🏢</div>
                    <div style="font-weight:700; font-size:11px; color:#F57C00;">Chef de Subdivision</div>
                    <div style="font-size:10px; color:#999; margin-top:2px;">Subdivisions</div>
                </div>

                <div class="role-card" id="card_chef_section"
                     onclick="selectRole('chef_section')"
                     style="flex:1; min-width:130px; border:2px solid #B3E5FC; border-radius:8px;
                            padding:12px 8px; cursor:pointer; text-align:center; transition:all .15s;
                            background:#F0F9FF;">
                    <div style="font-size:22px; margin-bottom:4px;">📁</div>
                    <div style="font-weight:700; font-size:11px; color:#00838F;">Chef de Section</div>
                    <div style="font-size:10px; color:#999; margin-top:2px;">Sections</div>
                </div>

                <div class="role-card" id="card_gestionnaire"
                     onclick="selectRole('gestionnaire')"
                     style="flex:1; min-width:130px; border:2px solid #B3E5FC; border-radius:8px;
                            padding:12px 8px; cursor:pointer; text-align:center; transition:all .15s;
                            background:#F0F9FF;">
                    <div style="font-size:22px; margin-bottom:4px;">📋</div>
                    <div style="font-weight:700; font-size:11px; color:#1976D2;">Gestionnaire</div>
                    <div style="font-size:10px; color:#999; margin-top:2px;">Secteurs / Bureaux</div>
                </div>

            </div>
        </div>

        {{-- ÉTAPE 2 : Choisir l'unité (optionnel) --}}
        <div id="unitStep" style="display:none; margin-bottom:20px;">
            <label style="display:block; font-weight:700; color:#0277BD; margin-bottom:6px; font-size:13px;">
                Étape 2 — Préciser l'unité structurelle
                <span style="font-weight:400; color:#888; font-size:11px;">(optionnel)</span>
            </label>
            <input type="text" id="unitSearch" placeholder="🔍 Filtrer les unités..."
                   oninput="filterUnits(this.value)"
                   style="width:100%; padding:7px 10px; border:1px solid #B3E5FC; border-radius:4px;
                          font-size:13px; margin-bottom:8px; box-sizing:border-box; background:#F0F9FF;">
            <select id="unitSelect" size="7" onchange="pickUnit(this.value)"
                    style="width:100%; border:1px solid #B3E5FC; border-radius:4px; font-size:12px; padding:4px; background:#F0F9FF;">
            </select>
            <div id="selectedUnitDisplay" style="display:none; margin-top:8px; padding:7px 12px;
                 background:#E8F5E9; border-left:3px solid #43A047; border-radius:4px;
                 font-size:12px; color:#2E7D32; font-weight:600;">
            </div>
        </div>

        {{-- Boutons --}}
        <div style="display:flex; gap:10px; justify-content:flex-end; padding-top:12px; border-top:1px solid #E1F5FE;">
            <button type="button" onclick="closeModal()" class="btn" style="font-size:13px;">✕ Annuler</button>
            <button type="submit" id="submitBtn" class="btn btn-success" disabled
                    style="font-size:13px; opacity:.45; cursor:not-allowed;">
                ✓ Confirmer la réaffectation
            </button>
        </div>
    </form>

</div>
</div>

{{-- Données PHP → JS --}}
<script>
const ORG_UNITS = @json($orgUnits);

const ROLE_UNIT_KEY = {
    'chef_service':     'service',
    'chef_subdivision': 'subdivision',
    'chef_section':     'section',
    'gestionnaire':     'secteur',
};

const ROLE_COLORS = {
    'chef_service':     { border: '#7B1FA2', bg: '#F3E5F5' },
    'chef_subdivision': { border: '#F57C00', bg: '#FFF3E0' },
    'chef_section':     { border: '#00838F', bg: '#E0F7FA' },
    'gestionnaire':     { border: '#1976D2', bg: '#E3F2FD' },
};

let currentRole = null;

/* ── SÉLECTION PAR CASES ── */
function toggleAll(master) {
    document.querySelectorAll('.row-check').forEach(cb => cb.checked = master.checked);
    updateBulkBar();
}

function updateBulkBar() {
    const checked = document.querySelectorAll('.row-check:checked');
    const bar     = document.getElementById('bulkBar');
    const count   = document.getElementById('bulkCount');
    const info    = document.getElementById('selectionInfo');
    const master  = document.getElementById('masterCheck');
    const total   = document.querySelectorAll('.row-check').length;

    if (checked.length > 0) {
        bar.style.display = 'flex';
        count.textContent = checked.length + ' courrier(s) sélectionné(s)';
        info.style.display = 'inline';
        info.textContent   = '✅ ' + checked.length + ' sélectionné(s)';
    } else {
        bar.style.display = 'none';
        info.style.display = 'none';
    }

    master.indeterminate = (checked.length > 0 && checked.length < total);
    master.checked       = (checked.length === total && total > 0);
}

function clearSelection() {
    document.querySelectorAll('.row-check').forEach(cb => cb.checked = false);
    document.getElementById('masterCheck').checked = false;
    updateBulkBar();
}

/* ── OUVRIR LE MODAL POUR PLUSIEURS ── */
function openBulkModal() {
    const ids = Array.from(document.querySelectorAll('.row-check:checked')).map(cb => cb.value);
    if (ids.length === 0) return;

    resetModal();
    document.getElementById('modalLabel').textContent =
        ids.length + ' courrier(s) sélectionné(s) — même destination pour tous';

    // Injecter les IDs comme champs cachés name="ids[]"
    const container = document.getElementById('hiddenIds');
    container.innerHTML = '';
    ids.forEach(function(id) {
        const inp = document.createElement('input');
        inp.type  = 'hidden';
        inp.name  = 'ids[]';
        inp.value = id;
        container.appendChild(inp);
    });

    document.getElementById('reaffectForm').action = '{{ route("reaffectation.multiple") }}';
    document.getElementById('reaffectModal').style.display = 'flex';
}

/* ── OUVRIR LE MODAL POUR UN SEUL ── */
function openSingleModal(id, nom, num, annee) {
    resetModal();
    document.getElementById('modalLabel').textContent =
        'Courrier N° ' + num + '/' + annee + ' — ' + nom;

    const container = document.getElementById('hiddenIds');
    container.innerHTML = '';

    document.getElementById('reaffectForm').action = '/reaffectation/' + id;
    document.getElementById('reaffectModal').style.display = 'flex';
}

function resetModal() {
    currentRole = null;
    document.getElementById('hiddenRole').value = '';
    document.getElementById('hiddenUnit').value = '';
    document.getElementById('unitStep').style.display = 'none';
    document.getElementById('selectedUnitDisplay').style.display = 'none';
    document.getElementById('unitSearch').value = '';
    document.getElementById('unitSelect').innerHTML = '';
    document.getElementById('submitBtn').disabled = true;
    document.getElementById('submitBtn').style.opacity = '.45';
    document.getElementById('submitBtn').style.cursor = 'not-allowed';
    document.getElementById('submitBtn').textContent = '✓ Confirmer la réaffectation';
    document.querySelectorAll('.role-card').forEach(function(c) {
        c.style.border     = '2px solid #B3E5FC';
        c.style.background = '#F0F9FF';
    });
}

function closeModal() {
    document.getElementById('reaffectModal').style.display = 'none';
}

function selectRole(role) {
    currentRole = role;
    document.getElementById('hiddenRole').value = role;
    document.getElementById('hiddenUnit').value = '';
    document.getElementById('selectedUnitDisplay').style.display = 'none';

    document.getElementById('submitBtn').disabled = false;
    document.getElementById('submitBtn').style.opacity = '1';
    document.getElementById('submitBtn').style.cursor = 'pointer';
    document.getElementById('submitBtn').textContent = '✓ Confirmer (sans unité précise)';

    document.querySelectorAll('.role-card').forEach(function(c) {
        c.style.border     = '2px solid #B3E5FC';
        c.style.background = '#F0F9FF';
    });
    const col  = ROLE_COLORS[role];
    const card = document.getElementById('card_' + role);
    card.style.border     = '2px solid ' + col.border;
    card.style.background = col.bg;

    const key  = ROLE_UNIT_KEY[role];
    const list = ORG_UNITS[key] || [];
    populateSelect(list);
    document.getElementById('unitSearch').value = '';
    document.getElementById('unitStep').style.display = 'block';
}

function populateSelect(list) {
    const sel = document.getElementById('unitSelect');
    sel.innerHTML = '';
    list.forEach(function(item) {
        const opt = document.createElement('option');
        opt.value       = item;
        opt.textContent = item;
        if (item.startsWith('──')) {
            opt.disabled       = true;
            opt.style.color    = '#999';
            opt.style.fontStyle = 'italic';
            opt.style.fontSize  = '11px';
        }
        sel.appendChild(opt);
    });
}

function filterUnits(query) {
    const q    = query.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
    const key  = ROLE_UNIT_KEY[currentRole];
    const list = ORG_UNITS[key] || [];
    const sel  = document.getElementById('unitSelect');
    sel.innerHTML = '';
    list.forEach(function(item) {
        if (item.startsWith('──')) return;
        const text = item.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
        if (!q || text.includes(q)) {
            const opt = document.createElement('option');
            opt.value       = item;
            opt.textContent = item;
            sel.appendChild(opt);
        }
    });
}

function pickUnit(unit) {
    if (!unit || unit.startsWith('──')) return;
    document.getElementById('hiddenUnit').value = unit;
    const disp = document.getElementById('selectedUnitDisplay');
    disp.textContent   = '📍 Unité sélectionnée : ' + unit;
    disp.style.display = 'block';
    document.getElementById('submitBtn').textContent = '✓ Confirmer vers cette unité';
}

document.getElementById('reaffectModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>

@endsection
