@extends('layouts.app')

@section('content')

<style>
/* ─── Formulaire ────────────────────────────────────────────── */
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.form-group { margin-bottom: 14px; }
.form-group label { display: block; font-size: 13px; font-weight: bold; color: #0277BD; margin-bottom: 5px; }
.form-group input, .form-group select, .form-group textarea {
    width: 100%; padding: 8px 10px; border: 1px solid #B3E5FC;
    border-radius: 4px; font-size: 13px; background: #F0F9FF;
    font-family: Arial, sans-serif; transition: border-color 0.2s;
}
.form-group input:focus, .form-group select:focus, .form-group textarea:focus {
    outline: none; border-color: #0288D1; background: white;
}
.form-group textarea { height: 70px; resize: vertical; }
.section-head {
    background: #0288D1; color: white; padding: 8px 14px;
    font-size: 13px; font-weight: bold; border-radius: 4px 4px 0 0; margin-top: 20px;
}
.section-body {
    background: white; border: 1px solid #B3E5FC; border-top: none;
    padding: 16px; border-radius: 0 0 4px 4px;
}
.error-field { border-color: #dc3545 !important; background: #fff5f5 !important; }

/* ─── Scroll checkboxes ─────────────────────────────────────── */
.scroll-checks {
    border: 1px solid #B3E5FC; border-radius: 6px;
    background: #F0F9FF; max-height: 130px; overflow-y: auto;
    padding: 8px 12px; display: flex; flex-direction: column; gap: 7px;
    margin-top: 4px;
}
.scroll-checks label {
    display: flex; align-items: center; gap: 8px;
    font-size: 13px; font-weight: normal; color: #333;
    cursor: pointer; padding: 3px 6px; border-radius: 4px;
    transition: background 0.12s;
}
.scroll-checks label:hover { background: #BAE6FD; }
.scroll-checks input[type="checkbox"] { width: 15px; height: 15px; accent-color: #0288D1; flex-shrink: 0; }
/* scrollbar fine */
.scroll-checks::-webkit-scrollbar { width: 5px; }
.scroll-checks::-webkit-scrollbar-track { background: #E1F5FE; border-radius: 10px; }
.scroll-checks::-webkit-scrollbar-thumb { background: #0288D1; border-radius: 10px; }

/* ─── Champ "Autre" ──────────────────────────────────────────── */
.autre-input {
    display: none; margin-top: 6px;
    width: 100%; padding: 8px 10px;
    border: 1px solid #F97316; border-radius: 4px;
    font-size: 13px; background: #FFF7ED;
    font-family: Arial, sans-serif;
    transition: border-color 0.2s;
}
.autre-input:focus { outline: none; border-color: #EA580C; background: white; }

/* ─── Recherche intelligente ────────────────────────────────── */
.smart-search-box {
    background: #E1F5FE; border: 2px solid #0288D1;
    border-radius: 8px; padding: 16px 20px; margin-bottom: 20px;
}
.smart-search-box h4 { font-size: 14px; color: #0277BD; font-weight: bold; margin-bottom: 10px; display: flex; align-items: center; gap: 8px; }
.smart-search-wrap { position: relative; }
.smart-search-input {
    width: 100%; padding: 10px 14px 10px 40px;
    border: 1px solid #B3E5FC; border-radius: 6px;
    font-size: 14px; background: white; font-family: Arial, sans-serif;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.smart-search-input:focus { outline: none; border-color: #0288D1; box-shadow: 0 0 0 3px rgba(2,136,209,0.15); }
.smart-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 16px; pointer-events: none; }
.smart-hint { font-size: 12px; color: #6B9FBE; margin-top: 6px; }

/* ─── Dropdown ──────────────────────────────────────────────── */
#searchDropdown {
    display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0;
    background: white; border: 1px solid #B3E5FC; border-radius: 6px;
    box-shadow: 0 6px 20px rgba(2,136,209,0.18); z-index: 9999;
    max-height: 260px; overflow-y: auto;
}
.sri { padding: 10px 14px; cursor: pointer; border-bottom: 1px solid #E1F5FE; transition: background 0.15s; }
.sri:last-child { border-bottom: none; }
.sri:hover { background: #E1F5FE; }
.sri-name { font-weight: bold; color: #0277BD; font-size: 13px; }
.sri-meta { font-size: 12px; color: #888; margin-top: 2px; }
.sri-badge { display: inline-block; padding: 1px 7px; border-radius: 8px; font-size: 10px; font-weight: bold; margin-left: 6px; }
.sri-badge-en  { background: #BAE6FD; color: #014361; }
.sri-badge-ok  { background: #d4edda; color: #155724; }
.sri-badge-rej { background: #f8d7da; color: #721c24; }
.sri-badge-ret { background: #e9d5ff; color: #5b21b6; }
.drop-empty { padding: 14px; text-align: center; color: #999; font-size: 13px; font-style: italic; }
.drop-load  { padding: 14px; text-align: center; color: #0288D1; font-size: 13px; }

/* ─── Panneau suivi inline ──────────────────────────────────── */
#suiviPanel {
    display: none;
    background: white; border: 2px solid #0288D1;
    border-radius: 8px; margin-top: 14px; overflow: hidden;
}
.suivi-header {
    background: #0288D1; color: white;
    padding: 10px 16px; display: flex; align-items: center;
    justify-content: space-between;
}
.suivi-header h4 { font-size: 14px; margin: 0; }
.suivi-header button {
    background: none; border: none; color: white;
    font-size: 18px; cursor: pointer; line-height: 1;
}
.suivi-body { padding: 16px; }

/* Onglets courriers */
.courrier-tabs { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 14px; }
.ctab {
    padding: 5px 14px; border-radius: 20px; cursor: pointer;
    font-size: 12px; font-weight: bold; border: 1px solid #B3E5FC;
    background: #F0F9FF; color: #0277BD; transition: all 0.15s;
}
.ctab.active { background: #0288D1; color: white; border-color: #0288D1; }

/* Timeline */
.timeline { padding-left: 10px; }
.tl-step {
    display: flex; gap: 14px; margin-bottom: 14px; position: relative;
}
.tl-dot-col { display: flex; flex-direction: column; align-items: center; }
.tl-dot {
    width: 14px; height: 14px; border-radius: 50%; flex-shrink: 0;
    margin-top: 3px;
}
.tl-line {
    width: 2px; flex: 1; min-height: 10px; margin-top: 3px;
}
.tl-content { flex: 1; padding-bottom: 6px; }
.tl-title { font-weight: bold; font-size: 13px; }
.tl-desc  { font-size: 12px; color: #555; margin-top: 3px; }
.tl-sub   { font-size: 11px; color: #888; }

/* Info contribuable */
.contrib-info {
    background: #F0F9FF; border: 1px solid #B3E5FC;
    border-radius: 6px; padding: 10px 14px; margin-bottom: 14px;
    display: grid; grid-template-columns: 1fr 1fr; gap: 4px 20px;
    font-size: 13px;
}
.contrib-info span { color: #555; }
.contrib-info strong { color: #0277BD; }

/* ─── Doublon alert ─────────────────────────────────────────── */
.doublon-alert {
    background: #fff3cd; border: 2px solid #ffc107;
    border-radius: 6px; padding: 14px 18px; margin-bottom: 18px;
}
.doublon-alert h5 { color: #856404; font-size: 14px; font-weight: bold; margin-bottom: 8px; }
.doublon-table { width: 100%; font-size: 13px; border-collapse: collapse; margin-top: 8px; }
.doublon-table td { padding: 4px 8px; }
.doublon-table td:first-child { font-weight: bold; color: #555; width: 140px; }
</style>

<div class="page-title">✉ Enregistrement d'un courrier arrivé</div>

{{-- ── Alerte doublon ── --}}
@if(session('doublon'))
@php $d = session('doublon'); @endphp
<div class="doublon-alert">
    <h5>⚠️ Doublon détecté — Ce courrier existe déjà</h5>
    <table class="doublon-table">
        <tr><td>N° ordre / Année</td><td><strong>{{ $d->numero_ordre }} / {{ $d->annee }}</strong></td></tr>
        <tr><td>Nom / RS</td><td>{{ $d->nom_prenom }}</td></tr>
        <tr><td>CIN</td><td>{{ $d->cin ?: '—' }}</td></tr>
        <tr><td>Type courrier</td><td>{{ $d->type_courrier }}</td></tr>
        <tr><td>Statut actuel</td><td><strong style="color:#0288D1;">{{ $d->statusLabel() }}</strong></td></tr>
        <tr><td>Date réception</td><td>{{ $d->date_reception?->format('d/m/Y') }}</td></tr>
    </table>
    <div style="margin-top:12px; display:flex; gap:10px;">
        <a href="{{ route('suivi.show', $d->id) }}" class="btn btn-info" style="font-size:12px;">🔍 Voir suivi complet</a>
        <span style="font-size:12px; color:#856404; line-height:2;">Si c'est un courrier différent, modifiez le type ou vérifiez le CIN.</span>
    </div>
</div>
@endif

@if ($errors->any())
    <div class="alert-error">⚠️ Veuillez corriger les erreurs ci-dessous.</div>
@endif

{{-- ══════════════════════════════════════
     BARRE DE RECHERCHE INTELLIGENTE
══════════════════════════════════════ --}}
<div class="smart-search-box">
    <h4>🔎 Rechercher un contribuable existant</h4>
    <div class="smart-search-wrap">
        <span class="smart-icon">🔍</span>
        <input type="text" id="smartSearch" class="smart-search-input"
               placeholder="Tapez le CIN ou le Nom / Prénom…" autocomplete="off">
        <div id="searchDropdown"></div>
    </div>
    <div class="smart-hint">💡 Tapez au moins 2 caractères → cliquez sur un résultat pour remplir le formulaire et afficher le suivi.</div>

    {{-- Panneau suivi inline --}}
    <div id="suiviPanel">
        <div class="suivi-header">
            <h4 id="suiviTitle">📋 Suivi des courriers</h4>
            <button onclick="closeSuivi()" title="Fermer">✕</button>
        </div>
        <div class="suivi-body">
            <div id="suiviContent"></div>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════
     FORMULAIRE
══════════════════════════════════════ --}}
<form method="POST" action="{{ route('courriers.store') }}" id="courrierForm">
@csrf

<div class="section-head">1. Identité du contribuable</div>
<div class="section-body">
    <div class="form-grid">
        <div class="form-group">
            <label>Nom & Prénom / Raison Sociale *</label>
            <input type="text" id="nom_prenom" name="nom_prenom" value="{{ old('nom_prenom') }}"
                   required placeholder="NOM Prénom ou Raison Sociale"
                   class="{{ $errors->has('nom_prenom') ? 'error-field' : '' }}">
            @error('nom_prenom')<div style="color:#dc3545;font-size:12px;margin-top:3px;">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>N° CIN</label>
            <input type="text" id="cin" name="cin" value="{{ old('cin') }}" placeholder="AB123456"
                   class="{{ $errors->has('cin') ? 'error-field' : '' }}">
            @error('cin')<div style="color:#dc3545;font-size:12px;margin-top:3px;">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>Adresse</label>
            <input type="text" id="adresse" name="adresse" value="{{ old('adresse') }}" placeholder="Adresse complète">
        </div>
        <div class="form-group">
            <label>Ville</label>
            <input type="text" id="ville" name="ville" value="{{ old('ville') }}" placeholder="MARRAKECH">
        </div>
    </div>
</div>

<div class="section-head">2. Nature du courrier</div>
<div class="section-body">
    <div class="form-grid">

        {{-- ── Type de courrier + Autre ── --}}
        <div class="form-group">
            <label>Type de courrier *</label>
            {{-- Select visible (sans name) --}}
            <select id="typeCourrierSel" onchange="onTypeChange()"
                    style="width:100%;padding:8px 10px;border:1px solid #B3E5FC;border-radius:4px;font-size:13px;background:#F0F9FF;">
                <option value="">-- Sélectionner --</option>
                @foreach($typesCourrier as $t)
                    <option value="{{ $t }}">{{ $t }}</option>
                @endforeach
            </select>
            {{-- Hidden input qui soumet la vraie valeur --}}
            <input type="hidden" id="typeCourrier" name="type_courrier" value="{{ old('type_courrier') }}">
            @error('type_courrier')<div style="color:#dc3545;font-size:12px;margin-top:3px;">{{ $message }}</div>@enderror
        </div>

        {{-- ── Type attestation ── --}}
        <div class="form-group" id="typeAttBox" style="display:none;">
            <label>Type d'attestation</label>
            <select name="type_attestation"
                    style="width:100%;padding:8px 10px;border:1px solid #B3E5FC;border-radius:4px;font-size:13px;background:#F0F9FF;">
                <option value="">-- Type d'attestation --</option>
                @foreach($typesAttestation as $ta)
                    <option value="{{ $ta }}" {{ old('type_attestation')==$ta ? 'selected':'' }}>{{ $ta }}</option>
                @endforeach
            </select>
        </div>

        {{-- ── Destination + Autre ── --}}
        <div class="form-group">
            <label>Destination *</label>
            {{-- Select visible (sans name) --}}
            <select id="destSel" onchange="onDestChange()"
                    style="width:100%;padding:8px 10px;border:1px solid #B3E5FC;border-radius:4px;font-size:13px;background:#F0F9FF;">
                <option value="">-- Destination --</option>
                @foreach($destinations as $d)
                    <option value="{{ $d }}">{{ $d }}</option>
                @endforeach
            </select>
            {{-- Hidden input qui soumet la vraie valeur --}}
            <input type="hidden" id="destinationHidden" name="destination" value="{{ old('destination') }}">
            @error('destination')<div style="color:#dc3545;font-size:12px;margin-top:3px;">{{ $message }}</div>@enderror
        </div>

    </div>

    {{-- ── Impôts concernés (scroll) ── --}}
    <div class="form-grid" style="margin-top:6px;">
        <div class="form-group">
            <label>Impôts concernés</label>
            <div class="scroll-checks">
                @foreach($impots as $imp)
                    <label>
                        <input type="checkbox" name="impots_concernes[]" value="{{ $imp }}"
                            {{ in_array($imp, old('impots_concernes', [])) ? 'checked' : '' }}>
                        {{ $imp }}
                    </label>
                @endforeach
                <label>
                    <input type="checkbox" id="autreImpotCheck" onchange="toggleAutreCheck('autreImpotCheck','autreImpotField')">
                    ✏️ Autre
                </label>
            </div>
            <input type="text" id="autreImpotField" name="impots_concernes[]" class="autre-input"
                   placeholder="Ex : Taxe professionnelle…">
        </div>

        {{-- ── Années concernées (scroll) ── --}}
        <div class="form-group">
            <label>Années concernées</label>
            <div class="scroll-checks">
                @for($y = date('Y'); $y >= date('Y') - 10; $y--)
                    <label>
                        <input type="checkbox" name="annees_concernees[]" value="{{ $y }}"
                            {{ in_array($y, old('annees_concernees', [])) ? 'checked' : '' }}>
                        {{ $y }}
                    </label>
                @endfor
                <label>
                    <input type="checkbox" id="autreAnneeCheck" onchange="toggleAutreCheck('autreAnneeCheck','autreAnneeField')">
                    ✏️ Autre
                </label>
            </div>
            <input type="text" id="autreAnneeField" name="annees_concernees[]" class="autre-input"
                   placeholder="Ex : 2010 ou 2008-2012…">
        </div>
    </div>

    <div class="form-group" style="margin-top:6px;">
        <label>Objet du courrier</label>
        <textarea name="objet" placeholder="Objet…">{{ old('objet') }}</textarea>
    </div>

    <div class="form-group" style="margin-top:6px;">
        <label>Remarques</label>
        <textarea name="remarque" placeholder="Remarques éventuelles…">{{ old('remarque') }}</textarea>
    </div>
</div>

<div style="display:flex; gap:12px; justify-content:flex-end; margin-top:16px;">
    <a href="{{ route('dashboard') }}" class="btn">Annuler</a>
    <button type="submit" class="btn btn-success" style="font-size:14px; padding:10px 30px;">
        ✓ Enregistrer le courrier
    </button>
</div>
</form>

<script>
/* ── Type de courrier ───────────────────────────────────────── */
function onTypeChange() {
    const sel    = document.getElementById('typeCourrierSel');
    const hidden = document.getElementById('typeCourrier');
    const attBox = document.getElementById('typeAttBox');

    hidden.value = sel.value;
    attBox.style.display = sel.value === 'ATTESTATION' ? 'block' : 'none';
}

/* ── Destination ────────────────────────────────────────────── */
function onDestChange() {
    const sel    = document.getElementById('destSel');
    const hidden = document.getElementById('destinationHidden');
    hidden.value = sel.value;
}

/* ── Option "Autre" dans les checkboxes ─────────────────────── */
function toggleAutreCheck(checkId, inputId) {
    const chk = document.getElementById(checkId);
    const inp = document.getElementById(inputId);
    inp.style.display = chk.checked ? 'block' : 'none';
    if (chk.checked) inp.focus();
    else inp.value = '';
}

/* ── Init au chargement (restaurer old values) ──────────────── */
document.addEventListener('DOMContentLoaded', function() {
    const oldType   = @json(old('type_courrier', ''));
    const oldDest   = @json(old('destination', ''));
    const knownTypes = @json(array_merge($typesCourrier, ['', 'AUTRE']));
    const knownDests = @json(array_merge($destinations,  ['', 'AUTRE']));

    // Restaurer type de courrier
    if (oldType) {
        document.getElementById('typeCourrierSel').value = oldType;
        document.getElementById('typeCourrier').value = oldType;
        document.getElementById('typeAttBox').style.display = oldType === 'ATTESTATION' ? 'block' : 'none';
    }

    // Restaurer destination
    if (oldDest) {
        document.getElementById('destSel').value = oldDest;
        document.getElementById('destinationHidden').value = oldDest;
    }
});

/* ── Recherche intelligente ─────────────────────────────────── */
const searchInput = document.getElementById('smartSearch');
const dropdown    = document.getElementById('searchDropdown');
let   timer       = null;
let   allData     = [];   // données complètes stockées localement

searchInput.addEventListener('input', function () {
    clearTimeout(timer);
    const q = this.value.trim();
    if (q.length < 2) { hideDropdown(); return; }
    dropdown.innerHTML = '<div class="drop-load">⏳ Recherche…</div>';
    showDropdown();
    timer = setTimeout(() => fetchData(q), 300);
});

function fetchData(q) {
    fetch(`{{ route('courriers.searchContribuable') }}?q=${encodeURIComponent(q)}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => { allData = data; renderDropdown(data); })
    .catch(() => {
        dropdown.innerHTML = '<div class="drop-empty">Erreur de connexion.</div>';
    });
}

function renderDropdown(items) {
    if (!items.length) {
        dropdown.innerHTML = '<div class="drop-empty">Aucun contribuable trouvé.</div>';
        return;
    }
    dropdown.innerHTML = items.map((item, idx) => {
        const total = item.courriers ? item.courriers.length : 0;
        const lastC = item.courriers && total ? item.courriers[0] : null;
        const badgeCls = lastC ? statusBadgeCls(lastC.status) : '';
        const badgeTxt = lastC ? lastC.status_label : '';
        return `
        <div class="sri" onclick="selectContrib(${idx})">
            <div class="sri-name">
                ${escH(item.nom_prenom || '')}
                ${total ? `<span class="sri-badge ${badgeCls}">${escH(badgeTxt)}</span>` : ''}
            </div>
            <div class="sri-meta">
                CIN : ${escH(item.cin || '—')}
                ${item.identifiant ? ' &nbsp;|&nbsp; ID : ' + escH(item.identifiant) : ''}
                &nbsp;|&nbsp; ${total} courrier(s) enregistré(s)
            </div>
            ${item.adresse ? `<div class="sri-meta" style="font-size:11px;">📍 ${escH(item.adresse)}${item.ville ? ', ' + escH(item.ville) : ''}</div>` : ''}
        </div>`;
    }).join('');
    showDropdown();
}

function selectContrib(idx) {
    const item = allData[idx];
    if (!item) return;

    searchInput.value = item.nom_prenom || item.cin || '';
    hideDropdown();

    // Afficher le suivi inline
    if (item.courriers && item.courriers.length) {
        renderSuivi(item);
    }
}

/* ── Remplissage formulaire ─────────────────────────────────── */
function setField(id, val) {
    const el = document.getElementById(id);
    if (!el) return;
    el.value = val || '';
    el.style.borderColor = '#0288D1';
    el.style.background  = '#E1F5FE';
    setTimeout(() => { el.style.borderColor = ''; el.style.background = ''; }, 2000);
}

/* ── Rendu du panneau suivi ─────────────────────────────────── */
function renderSuivi(item) {
    const panel   = document.getElementById('suiviPanel');
    const content = document.getElementById('suiviContent');
    const title   = document.getElementById('suiviTitle');

    title.textContent = `📋 Suivi de ${item.nom_prenom || item.cin}`;

    // Info contribuable
    let html = `
    <div class="contrib-info">
        <div><span>Nom / RS : </span><strong>${escH(item.nom_prenom || '—')}</strong></div>
        <div><span>CIN : </span><strong>${escH(item.cin || '—')}</strong></div>
        <div><span>Adresse : </span><strong>${escH(item.adresse || '—')}</strong></div>
        <div><span>Ville : </span><strong>${escH(item.ville || '—')}</strong></div>
    </div>`;

    // Onglets si plusieurs courriers
    const courriers = item.courriers;
    if (courriers.length > 1) {
        html += `<div class="courrier-tabs">`;
        courriers.forEach((c, i) => {
            html += `<div class="ctab ${i === 0 ? 'active' : ''}"
                onclick="showTab(this, 'ctab-${i}')">
                N° ${escH(String(c.numero_ordre))}/${escH(String(c.annee))} — ${escH(c.type_courrier)}
            </div>`;
        });
        html += `</div>`;
    }

    // Timeline pour chaque courrier
    courriers.forEach((c, i) => {
        html += `<div id="ctab-${i}" class="ctab-content" style="${i > 0 ? 'display:none;' : ''}">`;

        // Résumé courrier
        html += `<div style="background:#F0F9FF;border:1px solid #B3E5FC;border-radius:6px;padding:10px 14px;margin-bottom:14px;font-size:13px;display:flex;gap:20px;flex-wrap:wrap;">
            <span><strong>N°</strong> ${escH(String(c.numero_ordre))}/${escH(String(c.annee))}</span>
            <span><strong>Type :</strong> ${escH(c.type_courrier)}</span>
            <span><strong>Date réception :</strong> ${escH(c.date_reception || '—')}</span>
            <span><strong>Statut :</strong> <span class="badge ${escH(c.status_badge)}">${escH(c.status_label)}</span></span>
            <a href="/suivi/${c.id}" target="_blank" class="btn btn-info" style="font-size:11px;padding:3px 10px;margin-left:auto;">🔍 Suivi complet</a>
        </div>`;

        // Timeline
        html += `<div class="timeline">`;

        // 1. Enregistrement
        html += stepHtml('#0288D1', '#B3E5FC',
            '1. Enregistrement',
            `${escH(c.date_reception || '—')} — Courrier reçu en arrivée`, true);

        // 2. Réceptions
        if (c.receptions && c.receptions.length) {
            c.receptions.forEach(r => {
                html += stepHtml('#29B6F6', '#B3E5FC',
                    '2. Réception confirmée',
                    `${escH(r.date)} — par <strong>${escH(r.par)}</strong>`,
                    true,
                    escH(r.unite));
            });
        } else {
            html += stepHtml('#ccc', '#eee', '2. Réception', 'En attente de réception…', false);
        }

        // 3. Réaffectations
        if (c.reaffectations && c.reaffectations.length) {
            c.reaffectations.forEach(ra => {
                html += stepHtml('#F97316', '#FED7AA',
                    '3. Réaffectation',
                    `${escH(ra.date)} — par <strong>${escH(ra.par)}</strong>`,
                    true,
                    `${escH(ra.ancienne)} → <strong>${escH(ra.nouvelle)}</strong>`);
            });
        }

        // 4. Traitements
        if (c.traitements && c.traitements.length) {
            c.traitements.forEach(t => {
                const isOk  = t.decision === 'traite';
                const color = isOk ? '#28a745' : '#dc3545';
                const bgCol = isOk ? '#d4edda' : '#f8d7da';
                const label = isOk ? '4. ✅ Traité' : '4. ❌ Rejeté';
                let desc = `${escH(t.date)} — par <strong>${escH(t.par)}</strong>`;
                let sub  = '';
                if (t.notes)     sub += escH(t.notes);
                if (t.envoyer_a) sub += (sub ? ' | ' : '') + 'Envoyé à : ' + escH(t.envoyer_a);
                if (t.motifs && t.motifs.length) sub += (sub ? '<br>' : '') + 'Motifs : ' + escH(t.motifs.join(', '));
                html += stepHtml(color, bgCol, label, desc, true, sub);
            });
        } else {
            html += stepHtml('#ccc', '#eee', '4. Traitement', 'En attente de traitement…', false);
        }

        // 5. Retrait
        if (c.retrait) {
            html += stepHtml('#7c3aed', '#e9d5ff',
                '5. ✅ Retrait',
                `${escH(c.retrait.date)} — par <strong>${escH(c.retrait.par)}</strong>`,
                true,
                escH(c.retrait.mode));
        } else {
            html += stepHtml('#ccc', '#eee', '5. Retrait', 'En attente…', false);
        }

        html += `</div></div>`;
    });

    content.innerHTML = html;
    panel.style.display = 'block';

    // Scroll vers le panneau
    panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function stepHtml(dotColor, lineColor, title, desc, done, sub) {
    return `
    <div class="tl-step">
        <div class="tl-dot-col">
            <div class="tl-dot" style="background:${dotColor};"></div>
            <div class="tl-line" style="background:${lineColor};"></div>
        </div>
        <div class="tl-content">
            <div class="tl-title" style="color:${done ? dotColor : '#aaa'};">${title}</div>
            <div class="tl-desc">${desc}</div>
            ${sub ? `<div class="tl-sub">${sub}</div>` : ''}
        </div>
    </div>`;
}

function showTab(el, tabId) {
    // Désactiver tous les onglets et contenus
    document.querySelectorAll('.ctab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.ctab-content').forEach(c => c.style.display = 'none');
    el.classList.add('active');
    const content = document.getElementById(tabId);
    if (content) content.style.display = 'block';
}

function closeSuivi() {
    document.getElementById('suiviPanel').style.display = 'none';
}

/* ── Helpers ────────────────────────────────────────────────── */
function statusBadgeCls(status) {
    const map = {
        'en_attente': 'sri-badge-en', 'recu_subdivision': 'sri-badge-en',
        'reaffecte': 'sri-badge-en', 'recu_gestionnaire': 'sri-badge-en',
        'traite': 'sri-badge-ok', 'rejete': 'sri-badge-rej', 'retrait': 'sri-badge-ret',
    };
    return map[status] || 'sri-badge-en';
}
function escH(s) {
    return String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}
function showDropdown() { dropdown.style.display = 'block'; }
function hideDropdown()  { dropdown.style.display = 'none'; }

document.addEventListener('click', e => {
    if (!e.target.closest('.smart-search-wrap')) hideDropdown();
});
</script>

@endsection
