@extends('layouts.app')

@section('content')

<div class="page-title">📨 Courriers arrivés — En attente</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<div class="info-line">
    Courriers en attente : <strong>{{ count($courriers) }}</strong>
    &nbsp;&nbsp;
    <a href="{{ route('courriers.create') }}" class="btn btn-success" style="font-size:12px; padding:4px 14px;">+ Nouveau courrier</a>
</div>

<div class="card" style="padding:0; overflow:hidden;">
<table class="tbl">
    <thead>
        <tr>
            <th>N° ordre</th><th>Année</th><th>Nom & Prénom / RS</th>
            <th>CIN</th><th>Type</th><th>Destination</th>
            <th>Date réception</th><th>Statut</th><th>Actions</th>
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
            <td><span class="badge badge-warning">{{ $c->statusLabel() }}</span></td>
            <td>
                <a href="{{ route('courriers.recu', $c->id) }}" class="btn btn-info" style="font-size:11px; padding:3px 8px;" target="_blank">🖨 Reçu</a>
                <a href="{{ route('suivi.show', $c->id) }}" class="btn" style="font-size:11px; padding:3px 8px;">Suivi</a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="9" style="padding:30px; color:#999; text-align:center;">
                Aucun courrier en attente. <a href="{{ route('courriers.create') }}" style="color:#003366;">Enregistrer →</a>
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

@endsection
