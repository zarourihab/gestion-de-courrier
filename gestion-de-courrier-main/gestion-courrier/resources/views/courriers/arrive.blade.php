@extends('layouts.app')

@section('content')

<div class="page-title">📨 Courriers arrivés — Réception</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert-error">{{ session('error') }}</div>
@endif


{{-- ── Barre de recherche ── --}}
<div class="search-bar">
    <form method="GET" action="{{ route('courriers.arrive') }}" style="display:flex; flex-wrap:wrap; gap:10px; align-items:center; width:100%;">
        <label>N° ordre :</label>
        <input type="text" name="numero_ordre" value="{{ request('numero_ordre') }}" style="width:80px;" placeholder="N°">
        <label>Année :</label>
        <input type="text" name="annee" value="{{ request('annee') }}" style="width:70px;" placeholder="{{ date('Y') }}">
        <label>Du :</label>
        <input type="date" name="date_debut" value="{{ request('date_debut') }}">
        <label>Au :</label>
        <input type="date" name="date_fin" value="{{ request('date_fin') }}">
        <button type="submit" class="btn btn-primary">🔍 Chercher</button>
        <a href="{{ route('courriers.arrive') }}" class="btn">✕ Effacer</a>
    </form>
</div>

<div class="info-line">
    Unité structurelle : <strong>SUB PART GUELIZ-TARGA-HM</strong>
    &nbsp;|&nbsp; Courriers en attente : <strong>{{ count($courriers) }}</strong>
</div>

{{-- ══ FORMULAIRE GLOBAL avec cases à cocher ══ --}}
<form method="POST" action="{{ route('reception.confirmer-multiple') }}" id="formBulk">
    @csrf

    {{-- Barre de confirmation en masse --}}
    <div id="bulkBar" style="
        display:none;
        align-items:center; gap:14px;
        background:#E8F5E9; border:2px solid #28a745;
        border-radius:7px; padding:12px 18px; margin-bottom:14px;">
        <span id="selectedCount" style="font-weight:700; color:#155724; font-size:14px;">0 courrier(s) sélectionné(s)</span>
        <button type="submit"
            onclick="return confirmBulk()"
            style="background:#28a745; color:white; border:none; border-radius:5px;
                   padding:9px 22px; font-size:13px; font-weight:bold; cursor:pointer; display:flex; align-items:center; gap:7px;">
            ✅ Confirmer les courriers sélectionnés
        </button>
        <button type="button" onclick="clearSelection()"
            style="background:#6c757d; color:white; border:none; border-radius:5px;
                   padding:9px 14px; font-size:13px; cursor:pointer;">
            ✕ Désélectionner tout
        </button>
    </div>

    <div class="card" style="padding:0; overflow:hidden;">
    <table class="tbl">
        <thead>
            <tr>
                <th style="width:42px; text-align:center;">
                    <input type="checkbox" id="checkAll"
                        title="Tout sélectionner"
                        style="width:16px; height:16px; cursor:pointer;"
                        onchange="toggleAll(this)">
                </th>
                <th>N° ordre</th>
                <th>Année</th>
                <th>Identifiant</th>
                <th>Nom & Prénom / RS</th>
                <th>CIN</th>
                <th>Adresse</th>
                <th>Date réception</th>
                <th>Type courrier</th>
                <th>Destination</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($courriers as $c)
            <tr id="row-{{ $c->id }}">
                <td style="text-align:center;">
                    <input type="checkbox" name="ids[]" value="{{ $c->id }}"
                        class="row-check"
                        style="width:16px; height:16px; cursor:pointer;"
                        onchange="updateBulkBar()">
                </td>
                <td><strong>{{ $c->numero_ordre }}</strong></td>
                <td>{{ $c->annee }}</td>
                <td>{{ $c->identifiant ?: 'NI' }}</td>
                <td style="text-align:left; font-weight:600;">{{ $c->nom_prenom }}</td>
                <td>{{ $c->cin ?: '—' }}</td>
                <td style="font-size:11px; text-align:left;">{{ $c->adresse ?: '—' }}</td>
                <td>{{ $c->date_reception?->format('d/m/Y') }}</td>
                <td>{{ $c->type_courrier }}</td>
                <td style="font-size:11px;">{{ $c->destination }}</td>
                <td><span class="badge {{ $c->statusBadgeClass() }}">{{ $c->statusLabel() }}</span></td>
                <td style="white-space:nowrap;">
                    {{-- Confirmer réception individuelle --}}
                    <form method="POST" action="{{ route('reception.confirmer', $c->id) }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-success" style="font-size:11px; padding:4px 10px;"
                            onclick="return confirm('Confirmer la réception du courrier {{ $c->numero_ordre }}/{{ $c->annee }} ?')">
                            ✓ Confirmer
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="12" style="padding:30px; color:#999; text-align:center;">
                    Aucun courrier en attente de réception.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</form>

<script>
function toggleAll(master) {
    document.querySelectorAll('.row-check').forEach(cb => cb.checked = master.checked);
    updateBulkBar();
}

function updateBulkBar() {
    const checked = document.querySelectorAll('.row-check:checked');
    const bar     = document.getElementById('bulkBar');
    const count   = document.getElementById('selectedCount');
    const master  = document.getElementById('checkAll');

    count.textContent = checked.length + ' courrier(s) sélectionné(s)';
    bar.style.display = checked.length > 0 ? 'flex' : 'none';

    const all = document.querySelectorAll('.row-check');
    master.indeterminate = checked.length > 0 && checked.length < all.length;
    master.checked = checked.length === all.length && all.length > 0;

    // Surligner les lignes sélectionnées
    document.querySelectorAll('.row-check').forEach(cb => {
        const row = cb.closest('tr');
        row.style.background = cb.checked ? '#E8F5E9' : '';
    });
}

function clearSelection() {
    document.querySelectorAll('.row-check').forEach(cb => cb.checked = false);
    document.getElementById('checkAll').checked = false;
    document.getElementById('checkAll').indeterminate = false;
    updateBulkBar();
}

function confirmBulk() {
    const n = document.querySelectorAll('.row-check:checked').length;
    return confirm('Confirmer la réception des ' + n + ' courrier(s) sélectionné(s) ?');
}
</script>

@endsection
