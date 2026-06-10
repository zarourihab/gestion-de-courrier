@extends('layouts.app')

@section('content')

<div class="page-title">
    {{ $roleIcon }} {{ Auth::user()->name }}
    <span style="font-size:13px; font-weight:normal; color:#0288D1; background:#E1F5FE;
                 padding:2px 10px; border-radius:10px; margin-left:8px;">
        {{ $roleLabel }}
    </span>
</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

{{-- BARRE DE RECHERCHE --}}
<div class="search-bar">
    <form method="GET" action="{{ route('chef.index') }}"
          style="display:flex; flex-wrap:wrap; gap:10px; align-items:center; width:100%;">
        <label>Recherche :</label>
        <input type="text" name="q" value="{{ request('q') }}"
               style="width:220px;" placeholder="Nom, CIN, N° ordre...">
        <button type="submit" class="btn btn-primary">🔍 Chercher</button>
        <a href="{{ route('chef.index') }}" class="btn">✕ Effacer</a>
    </form>
</div>


{{-- COMPTEUR --}}
<div class="info-line">
    Total : <strong>{{ $courriers->total() }}</strong> courrier(s) en attente de traitement
</div>

{{-- TABLEAU --}}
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
            <td>
                <span class="badge {{ $c->statusBadgeClass() }}">{{ $c->statusLabel() }}</span>
                @if($c->assigned_unit)
                    <br><small style="color:#0277BD; font-size:10px; font-weight:bold;">
                        📍 {{ $c->assigned_unit }}
                    </small>
                @endif
            </td>
            <td style="white-space:nowrap;">
                {{-- Bouton Réaffecter uniquement si ce rôle peut réaffecter --}}
                @if(!empty($targets))
                <a href="{{ route('chef.reassign.form', $c->id) }}"
                   class="btn"
                   style="font-size:11px; padding:3px 8px; background:#F97316; color:white; border-color:#F97316;">
                   🔄 Réaffecter
                </a>
                @endif
                {{-- Traiter --}}
                <a href="{{ route('traitement.show', $c->id) }}"
                   class="btn btn-success"
                   style="font-size:11px; padding:3px 8px;">
                   ✅ Traiter
                </a>
                {{-- Suivi --}}
                <a href="{{ route('suivi.show', $c->id) }}"
                   class="btn btn-info"
                   style="font-size:11px; padding:3px 8px;">
                   🔍 Suivi
                </a>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="9" style="padding:30px; color:#999; text-align:center;">
                Aucun courrier assigné à votre rôle pour le moment.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

{{-- PAGINATION --}}
@if($courriers->hasPages())
<div style="margin-top:15px; display:flex; justify-content:center;">
    {{ $courriers->links() }}
</div>
@endif

@endsection
