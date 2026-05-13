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

<div class="info-line">
    Courriers disponibles pour réaffectation : <strong>{{ count($courriers) }}</strong>
</div>

<div class="card" style="padding:0;">
<table class="tbl">
    <thead>
        <tr>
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
        <tr>
            <td><strong>{{ $c->numero_ordre }}</strong></td>
            <td>{{ $c->annee }}</td>
            <td>{{ $c->identifiant ?: 'NI' }}</td>
            <td style="text-align:left;">{{ $c->nom_prenom }}</td>
            <td>{{ $c->cin ?: '—' }}</td>
            <td style="font-size:11px; text-align:left;">{{ $c->adresse ?: '—' }}</td>
            <td>{{ $c->date_reception?->format('d/m/Y') }}</td>
            <td>{{ $c->type_courrier }}</td>
            <td style="font-size:11px;">{{ $c->destination }}</td>
            <td><span class="badge {{ $c->statusBadgeClass() }}">{{ $c->statusLabel() }}</span></td>
            <td>
                <button type="button" class="btn btn-primary" style="font-size:11px; padding:4px 10px;"
                    onclick="openModal({{ $c->id }}, '{{ addslashes($c->nom_prenom) }}', {{ $c->numero_ordre }}, {{ $c->annee }})">
                    🔄 Réaffecter
                </button>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="11" style="padding:30px; color:#999; text-align:center;">
                Aucun courrier disponible pour réaffectation.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

<!-- MODAL RÉAFFECTATION -->
<div id="reaffectModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:999; align-items:center; justify-content:center;">
    <div style="background:white; border-radius:8px; padding:30px; min-width:420px; box-shadow:0 10px 40px rgba(0,0,0,0.2);">
        <h3 style="color:#003366; margin-bottom:6px;">🔄 Réaffectation</h3>
        <p id="modalLabel" style="color:#666; font-size:13px; margin-bottom:20px;"></p>

        <form id="reaffectForm" method="POST">
            @csrf
            <div style="margin-bottom:16px;">
                <label style="display:block; font-weight:bold; color:#003366; margin-bottom:6px; font-size:13px;">
                    Nouvelle destination :
                </label>
                <select name="nouvelle_affectation" required
                    style="width:100%; padding:8px 10px; border:1px solid #c0d4e8; border-radius:4px; font-size:14px;">
                    @foreach($destinations as $dest)
                        <option value="{{ $dest }}">{{ $dest }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="closeModal()" class="btn">Annuler</button>
                <button type="submit" class="btn btn-success">✓ Confirmer la réaffectation</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id, nom, num, annee) {
    document.getElementById('modalLabel').textContent =
        'Courrier N° ' + num + '/' + annee + ' — ' + nom;
    document.getElementById('reaffectForm').action = '/reaffectation/' + id;
    document.getElementById('reaffectModal').style.display = 'flex';
}
function closeModal() {
    document.getElementById('reaffectModal').style.display = 'none';
}
</script>

@endsection
