@extends('layouts.app')

@section('content')

<div class="page-title">📥 Chercher un courrier pour réception</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert-error">{{ session('error') }}</div>
@endif

<div class="search-bar">
    <form method="GET" action="{{ route('reception.index') }}" style="display:flex; flex-wrap:wrap; gap:10px; align-items:center; width:100%;">
        <label>N° ordre :</label>
        <input type="text" name="numero_ordre" value="{{ request('numero_ordre') }}" style="width:80px;" placeholder="N°">
        <label>Année :</label>
        <input type="text" name="annee" value="{{ request('annee') }}" style="width:70px;" placeholder="2026">
        <label>Du :</label>
        <input type="date" name="date_debut" value="{{ request('date_debut') }}">
        <label>Au :</label>
        <input type="date" name="date_fin" value="{{ request('date_fin') }}">
        <button type="submit" class="btn btn-primary">🔍 Chercher</button>
        <a href="{{ route('reception.index') }}" class="btn">✕ Effacer</a>
    </form>
</div>

<div class="info-line">
    Unité structurelle : <strong>SUB PART GUELIZ-TARGA-HM</strong>
    &nbsp;|&nbsp; Nombre total : <strong>{{ count($courriers) }}</strong>
</div>

<div class="card" style="padding:0; overflow:hidden;">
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
            <th>Destination</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($courriers as $c)
        <tr>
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
                <form method="POST" action="{{ route('reception.confirmer', $c->id) }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-success" style="font-size:11px; padding:4px 10px;"
                        onclick="return confirm('Confirmer la réception du courrier {{ $c->numero_ordre }}/{{ $c->annee }} ?')">
                        ✓ Confirmer
                    </button>
                </form>
                <a href="{{ route('courriers.recu', $c->id) }}" class="btn btn-info" style="font-size:11px; padding:4px 10px;" target="_blank">
                    🖨 Reçu
                </a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="11" style="padding:30px; color:#999; text-align:center;">
                Aucun courrier en attente de réception.
                <a href="{{ route('courriers.create') }}" style="color:#003366;">Enregistrer un courrier →</a>
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

@endsection
