@extends('layouts.app')

@section('content')

<div class="page-title">📊 {{ $titre ?? 'Tous les courriers' }}</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<div class="search-bar">
    <form method="GET" action="{{ route('courriers.index') }}" style="display:flex; flex-wrap:wrap; gap:10px; align-items:center; width:100%;">
        <label>Recherche :</label>
        <input type="text" name="q" value="{{ request('q') }}" style="width:180px;" placeholder="Nom, CIN, N°...">
        <label>Statut :</label>
        <select name="status" style="height:32px; padding:4px 8px; border:1px solid #c0d4e8; border-radius:3px; font-size:13px;">
            <option value="">Tous</option>
            <option value="en_attente"        {{ request('status') == 'en_attente'        ? 'selected' : '' }}>En attente / En cours</option>
            <option value="recu_subdivision"  {{ request('status') == 'recu_subdivision'  ? 'selected' : '' }}>Reçu subdivision</option>
            <option value="reaffecte"         {{ request('status') == 'reaffecte'         ? 'selected' : '' }}>Réaffecté</option>
            <option value="recu_gestionnaire" {{ request('status') == 'recu_gestionnaire' ? 'selected' : '' }}>Reçu gestionnaire</option>
            <option value="en_cours"          {{ request('status') == 'en_cours'          ? 'selected' : '' }}>En cours de traitement</option>
            <option value="traite"            {{ request('status') == 'traite'            ? 'selected' : '' }}>Traité / Archivé</option>
            <option value="rejete"            {{ request('status') == 'rejete'            ? 'selected' : '' }}>Rejeté</option>
        </select>
        <button type="submit" class="btn btn-primary">🔍 Chercher</button>
        <a href="{{ route('courriers.index') }}" class="btn">✕ Effacer</a>
        <a href="{{ route('courriers.create') }}" class="btn btn-success" style="margin-left:auto;">+ Nouveau courrier</a>
    </form>
</div>


<div class="info-line">
    Total : <strong>{{ $courriers->total() }}</strong> courrier(s)
</div>

<div class="card" style="padding:0; overflow:hidden;">
<table class="tbl">
    <thead>
        <tr>
            <th>N° ordre</th>
            <th>Année</th>
            <th>Nom & Prénom / RS</th>
            <th>CIN</th>
            <th>Type</th>
            <th>Destination</th>
            <th>Date réception</th>
            <th>Statut</th>
            <th>Actions</th>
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
            <td>{{ $c->date_reception?->format('d/m/Y') }}</td>
            <td><span class="badge {{ $c->statusBadgeClass() }}">{{ $c->statusLabel() }}</span></td>
            <td style="white-space:nowrap;">
                <a href="{{ route('suivi.show', $c->id) }}" class="btn btn-info" style="font-size:11px; padding:3px 8px;">Suivi</a>
                <a href="{{ route('courriers.recu', $c->id) }}" class="btn" style="font-size:11px; padding:3px 8px;" target="_blank">Reçu</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="9" style="padding:30px; color:#999; text-align:center;">Aucun courrier trouvé.</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

{{-- PAGINATION --}}
@if($courriers->hasPages())
<div style="margin-top:15px; display:flex; justify-content:center; gap:5px;">
    {{ $courriers->links() }}
</div>
@endif

@endsection
