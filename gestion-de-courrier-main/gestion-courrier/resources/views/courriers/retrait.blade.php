@extends('layouts.app')

@section('content')

<div class="page-title">📦 Retrait du courrier</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

@if(isset($courriers))
{{-- LISTE --}}
<div class="search-bar">
    <form method="GET" action="{{ route('retrait.index') }}" style="display:flex; flex-wrap:wrap; gap:10px; align-items:center; width:100%;">
        <label>N° ordre :</label>
        <input type="text" name="numero_ordre" value="{{ request('numero_ordre') }}" style="width:80px;">
        <label>Année :</label>
        <input type="text" name="annee" value="{{ request('annee') }}" style="width:70px;">
        <button type="submit" class="btn btn-primary">🔍 Chercher</button>
        <a href="{{ route('retrait.index') }}" class="btn">✕ Effacer</a>
    </form>
</div>
<div class="info-line">Courriers prêts au retrait : <strong>{{ count($courriers) }}</strong></div>
<div class="card" style="padding:0; overflow:hidden;">
<table class="tbl">
    <thead>
        <tr>
            <th>N° ordre</th><th>Année</th><th>Nom & Prénom / RS</th>
            <th>CIN</th><th>Type</th><th>Destination</th><th>Statut</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($courriers as $c)
        <tr>
            <td><strong>{{ $c->numero_ordre }}</strong></td>
            <td>{{ $c->annee }}</td>
            <td style="text-align:left; font-weight:600;">{{ $c->nom_prenom }}</td>
            <td>{{ $c->cin ?: '—' }}</td>
            <td>{{ $c->type_courrier }}</td>
            <td style="font-size:11px;">{{ $c->destination }}</td>
            <td><span class="badge {{ $c->statusBadgeClass() }}">{{ $c->statusLabel() }}</span></td>
            <td><a href="{{ route('retrait.show', $c->id) }}" class="btn btn-primary" style="font-size:11px; padding:4px 12px;">📦 Retrait</a></td>
        </tr>
        @empty
        <tr><td colspan="8" style="padding:30px; color:#999; text-align:center;">Aucun courrier prêt au retrait.</td></tr>
        @endforelse
    </tbody>
</table>
</div>

@elseif(isset($courrier))
{{-- FORMULAIRE --}}
<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
    <div class="card">
        <h3 style="color:#003366; font-size:14px; margin-bottom:14px; padding-bottom:8px; border-bottom:2px solid #e0eeff;">📄 Informations</h3>
        <table style="width:100%; font-size:13px; border-collapse:collapse;">
            <tr><td style="padding:5px; font-weight:bold; color:#555; width:40%;">N° / Année :</td>
                <td><strong>{{ $courrier->numero_ordre }} / {{ $courrier->annee }}</strong></td></tr>
            <tr style="background:#f5f9ff;"><td style="padding:5px; font-weight:bold; color:#555;">Nom / RS :</td>
                <td>{{ $courrier->nom_prenom }}</td></tr>
            <tr><td style="padding:5px; font-weight:bold; color:#555;">CIN :</td>
                <td>{{ $courrier->cin ?: '—' }}</td></tr>
            <tr style="background:#f5f9ff;"><td style="padding:5px; font-weight:bold; color:#555;">Adresse :</td>
                <td>{{ $courrier->adresse ?: '—' }}</td></tr>
            <tr><td style="padding:5px; font-weight:bold; color:#555;">Type :</td>
                <td>{{ $courrier->type_courrier }}</td></tr>
            <tr style="background:#f5f9ff;"><td style="padding:5px; font-weight:bold; color:#555;">Destination :</td>
                <td>{{ $courrier->destination }}</td></tr>
        </table>
    </div>
    <div class="card">
        <h3 style="color:#003366; font-size:14px; margin-bottom:14px; padding-bottom:8px; border-bottom:2px solid #e0eeff;">📦 Enregistrer le retrait</h3>
        <form method="POST" action="{{ route('retrait.store', $courrier->id) }}">
        @csrf
        <div style="margin-bottom:12px;">
            <label style="display:block; font-weight:bold; color:#003366; font-size:12px; margin-bottom:4px;">Date de retrait :</label>
            <input type="date" name="date_retrait" value="{{ date('Y-m-d') }}" style="width:100%; padding:7px 10px; border:1px solid #c0d4e8; border-radius:4px; font-size:13px;">
        </div>
        <div style="margin-bottom:12px;">
            <label style="display:block; font-weight:bold; color:#003366; font-size:12px; margin-bottom:6px;">Mode de livraison :</label>
            <div style="display:flex; flex-direction:column; gap:8px;">
                <label style="display:flex; align-items:center; gap:8px; font-size:13px; cursor:pointer;">
                    <input type="radio" name="mode_livraison" value="interesse" checked onchange="toggleMandataire(this.value)">
                    Livré à l'intéressé
                </label>
                <label style="display:flex; align-items:center; gap:8px; font-size:13px; cursor:pointer;">
                    <input type="radio" name="mode_livraison" value="mandataire" onchange="toggleMandataire(this.value)">
                    Par mandataire
                </label>
                <label style="display:flex; align-items:center; gap:8px; font-size:13px; cursor:pointer;">
                    <input type="radio" name="mode_livraison" value="poste" onchange="toggleMandataire(this.value)">
                    Par poste
                </label>
            </div>
        </div>
        <div id="mandataireFields" style="display:none; background:#f5f9ff; padding:12px; border-radius:4px; border:1px solid #c0d4e8; margin-bottom:12px;">
            <div style="margin-bottom:8px;">
                <label style="font-size:12px; font-weight:bold; display:block; margin-bottom:3px;">Nom mandataire :</label>
                <input type="text" name="mandataire_nom" style="width:100%; padding:6px 10px; border:1px solid #c0d4e8; border-radius:3px; font-size:13px;">
            </div>
            <div style="margin-bottom:8px;">
                <label style="font-size:12px; font-weight:bold; display:block; margin-bottom:3px;">CIN mandataire :</label>
                <input type="text" name="mandataire_cin" style="width:100%; padding:6px 10px; border:1px solid #c0d4e8; border-radius:3px; font-size:13px;">
            </div>
            <div>
                <label style="font-size:12px; font-weight:bold; display:block; margin-bottom:3px;">Procuration :</label>
                <input type="text" name="mandataire_procuration" style="width:100%; padding:6px 10px; border:1px solid #c0d4e8; border-radius:3px; font-size:13px;">
            </div>
        </div>
        <div style="margin-bottom:16px;">
            <label style="display:block; font-weight:bold; color:#003366; font-size:12px; margin-bottom:4px;">Observations :</label>
            <textarea name="observations" rows="3" style="width:100%; padding:7px 10px; border:1px solid #c0d4e8; border-radius:4px; font-size:13px; resize:vertical;"></textarea>
        </div>
        <div style="display:flex; gap:10px; justify-content:flex-end;">
            <a href="{{ route('retrait.index') }}" class="btn">✕ Annuler</a>
            <button type="submit" class="btn btn-success" style="font-size:14px; padding:10px 24px;">✓ Confirmer le retrait</button>
        </div>
        </form>
    </div>
</div>
@endif

<script>
function toggleMandataire(val) {
    document.getElementById('mandataireFields').style.display = val === 'mandataire' ? 'block' : 'none';
}
</script>

@endsection
