@extends('layouts.app')

@section('content')

<div class="page-title">🔄 Réaffectation du courrier</div>

<div style="display:flex; justify-content:center;">
<div class="card" style="width:680px;">

    {{-- INFO COURRIER --}}
    <div style="background:#F0F9FF; border:1px solid #B3E5FC; border-radius:6px; padding:14px 18px; margin-bottom:24px;">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; font-size:13px;">
            <div><strong style="color:#0277BD;">N° Ordre :</strong> {{ $courrier->numero_ordre }}/{{ $courrier->annee }}</div>
            <div><strong style="color:#0277BD;">Type :</strong> {{ $courrier->type_courrier }}</div>
            <div style="grid-column:1/-1;"><strong style="color:#0277BD;">Contribuable :</strong> {{ $courrier->nom_prenom }}</div>
            <div><strong style="color:#0277BD;">CIN :</strong> {{ $courrier->cin ?: '—' }}</div>
            <div>
                <strong style="color:#0277BD;">Statut actuel :</strong>
                <span class="badge {{ $courrier->statusBadgeClass() }}">{{ $courrier->statusLabel() }}</span>
            </div>
        </div>
    </div>

    {{-- FORMULAIRE --}}
    <form method="POST" action="{{ route('chef.reassign', $courrier->id) }}" id="reassignForm">
        @csrf

        {{-- ÉTAPE 1 : CHOIX DU RÔLE --}}
        <div style="margin-bottom:20px;">
            <label style="font-weight:bold; color:#0277BD; display:block; margin-bottom:12px; font-size:14px;">
                Étape 1 — Choisir le niveau hiérarchique : <span style="color:#dc3545;">*</span>
            </label>

            <div style="display:flex; flex-direction:column; gap:10px;">
                @foreach($unitsByRole as $roleKey => $roleData)
                <label id="role-card-{{ $roleKey }}"
                       style="display:flex; align-items:center; gap:14px; padding:14px 18px;
                              border:2px solid #e0e0e0; border-radius:8px; cursor:pointer;
                              background:#f9f9f9; transition:all 0.15s;">
                    <input type="radio" name="target_role" value="{{ $roleKey }}"
                           id="radio-{{ $roleKey }}"
                           onchange="showUnits('{{ $roleKey }}')"
                           style="width:18px; height:18px; accent-color:{{ $roleData['color'] }};">
                    <div>
                        <div style="font-weight:bold; color:{{ $roleData['color'] }}; font-size:14px;">
                            {{ $roleData['icon'] }} {{ $roleData['label'] }}
                        </div>
                        @if($roleKey === 'chef_subdivision')
                            <div style="font-size:11px; color:#666; margin-top:2px;">Peut réaffecter vers Chef de Section ou Gestionnaire</div>
                        @elseif($roleKey === 'chef_section')
                            <div style="font-size:11px; color:#666; margin-top:2px;">Peut réaffecter vers Gestionnaire</div>
                        @elseif($roleKey === 'gestionnaire')
                            <div style="font-size:11px; color:#666; margin-top:2px;">Traitement final du courrier</div>
                        @endif
                    </div>
                </label>
                @endforeach
            </div>

            @error('target_role')
                <div style="color:#dc3545; font-size:12px; margin-top:8px; padding:8px 12px;
                            background:#f8d7da; border-radius:4px;">⚠️ {{ $message }}</div>
            @enderror
        </div>

        {{-- ÉTAPE 2 : CHOIX DE L'UNITÉ STRUCTURELLE --}}
        <div id="unit-selector" style="display:none; margin-bottom:20px;">
            <label style="font-weight:bold; color:#0277BD; display:block; margin-bottom:8px; font-size:14px;">
                Étape 2 — Préciser l'unité structurelle
                <span style="font-weight:normal; color:#888; font-size:12px;">(optionnel)</span>
            </label>

            {{-- Zone de recherche dans les unités --}}
            <div style="margin-bottom:8px;">
                <input type="text" id="unit-search"
                       placeholder="🔍 Filtrer les unités..."
                       oninput="filterUnits(this.value)"
                       style="width:100%; padding:8px 12px; border:1px solid #B3E5FC; border-radius:4px;
                              font-size:13px; background:#F0F9FF;">
            </div>

            {{-- Dropdown des unités --}}
            <select name="target_unit" id="target_unit"
                    size="8"
                    style="width:100%; border:2px solid #B3E5FC; border-radius:6px;
                           font-size:13px; background:#F0F9FF; padding:4px;">
                <option value="" disabled selected>— Sélectionner une unité —</option>
            </select>

            {{-- Affichage de la sélection actuelle --}}
            <div id="selected-unit-display" style="margin-top:8px; padding:8px 12px;
                 background:#E8F5E9; border:1px solid #A5D6A7; border-radius:4px;
                 font-size:13px; color:#2E7D32; display:none;">
                ✅ Sélectionné : <strong id="selected-unit-text"></strong>
            </div>

            @error('target_unit')
                <div style="color:#dc3545; font-size:12px; margin-top:8px; padding:8px 12px;
                            background:#f8d7da; border-radius:4px;">⚠️ {{ $message }}</div>
            @enderror
        </div>

        {{-- NOTES --}}
        <div style="margin-bottom:22px;">
            <label style="font-weight:bold; color:#0277BD; display:block; margin-bottom:6px; font-size:13px;">
                Notes / Observations
            </label>
            <textarea name="notes" rows="3"
                style="width:100%; padding:10px; border:1px solid #B3E5FC; border-radius:4px;
                       font-size:13px; background:#F0F9FF; resize:vertical; font-family:Arial, sans-serif;"
                placeholder="Observations sur la réaffectation...">{{ old('notes') }}</textarea>
        </div>

        {{-- BOUTONS --}}
        <div style="display:flex; gap:10px; border-top:1px solid #E1F5FE; padding-top:16px;">
            <button type="submit" id="btn-submit" class="btn btn-primary"
                    style="padding:9px 22px; font-size:14px; font-weight:bold;" disabled>
                🔄 Confirmer la réaffectation
            </button>
            <a href="{{ route('chef.index') }}" class="btn" style="padding:9px 22px;">
                ✕ Annuler
            </a>
        </div>
    </form>

</div>
</div>

{{-- DATA : unités par rôle (JSON) --}}
<script>
const UNITS_BY_ROLE = @json($unitsByRole);
const ROLE_COLORS   = @json(array_column($unitsByRole, 'color', null));

let allUnitsForRole = [];

function showUnits(roleKey) {
    const selector   = document.getElementById('unit-selector');
    const select     = document.getElementById('target_unit');
    const searchBox  = document.getElementById('unit-search');
    const display    = document.getElementById('selected-unit-display');
    const btnSubmit  = document.getElementById('btn-submit');
    const roleData   = UNITS_BY_ROLE[roleKey];

    // Mettre à jour les styles des cartes de rôle
    Object.keys(UNITS_BY_ROLE).forEach(r => {
        const card = document.getElementById('role-card-' + r);
        if (r === roleKey) {
            card.style.borderColor  = UNITS_BY_ROLE[r].color;
            card.style.background   = '#F0F9FF';
            card.style.boxShadow    = '0 2px 8px rgba(0,0,0,0.1)';
        } else {
            card.style.borderColor  = '#e0e0e0';
            card.style.background   = '#f9f9f9';
            card.style.boxShadow    = 'none';
        }
    });

    // Afficher le sélecteur d'unités
    selector.style.display = 'block';
    searchBox.value = '';
    display.style.display = 'none';

    // ✅ Bouton actif dès la sélection du rôle (l'unité est optionnelle)
    btnSubmit.disabled = false;
    btnSubmit.textContent = '🔄 Confirmer (sans unité précise)';

    // Stocker les unités du rôle sélectionné
    allUnitsForRole = roleData.units;
    populateUnits(allUnitsForRole);
}

function populateUnits(units) {
    const select = document.getElementById('target_unit');
    select.innerHTML = '<option value="" disabled selected>— Sélectionner une unité —</option>';

    units.forEach(unit => {
        const opt = document.createElement('option');
        // Les lignes de séparation (commençant par ──) ne sont pas sélectionnables
        if (unit.startsWith('──')) {
            opt.value    = '';
            opt.text     = unit;
            opt.disabled = true;
            opt.style.fontWeight = 'bold';
            opt.style.color      = '#0277BD';
            opt.style.background = '#E1F5FE';
        } else {
            opt.value = unit;
            opt.text  = unit;
        }
        select.appendChild(opt);
    });

    // Événement de sélection d'une unité précise
    select.onchange = function() {
        if (this.value) {
            document.getElementById('selected-unit-display').style.display = 'block';
            document.getElementById('selected-unit-text').textContent       = this.value;
            document.getElementById('btn-submit').textContent = '🔄 Confirmer vers cette unité';
        }
    };
}

function filterUnits(query) {
    if (!allUnitsForRole.length) return;
    const q = query.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');

    const filtered = allUnitsForRole.filter(u => {
        if (u.startsWith('──')) return true; // Garder les séparateurs
        return u.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').includes(q);
    });

    populateUnits(filtered);
}
</script>

@endsection
