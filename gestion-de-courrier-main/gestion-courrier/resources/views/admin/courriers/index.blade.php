@extends('admin.layout')

@section('title', 'Gestion des courriers')

@section('content')

<div class="page-title">📬 Gestion de tous les courriers</div>

{{-- STATISTIQUES RAPIDES --}}
@php
    $total    = $courriers->total();
    $enAttente = \App\Models\Courrier::where('status','en_attente')->count();
    $traites   = \App\Models\Courrier::where('status','traite')->count();
    $rejetes   = \App\Models\Courrier::where('status','rejete')->count();
@endphp
<div style="display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:22px;">
    <div style="background:white; border-radius:6px; padding:16px; text-align:center; border-top:3px solid #0288D1; box-shadow:0 1px 4px rgba(2,136,209,0.10);">
        <div style="font-size:26px; font-weight:bold; color:#0288D1;">{{ \App\Models\Courrier::count() }}</div>
        <div style="font-size:12px; color:#666; margin-top:4px;">Total courriers</div>
    </div>
    <div style="background:white; border-radius:6px; padding:16px; text-align:center; border-top:3px solid #F97316; box-shadow:0 1px 4px rgba(2,136,209,0.10);">
        <div style="font-size:26px; font-weight:bold; color:#F97316;">{{ $enAttente }}</div>
        <div style="font-size:12px; color:#666; margin-top:4px;">En attente</div>
    </div>
    <div style="background:white; border-radius:6px; padding:16px; text-align:center; border-top:3px solid #28a745; box-shadow:0 1px 4px rgba(2,136,209,0.10);">
        <div style="font-size:26px; font-weight:bold; color:#28a745;">{{ $traites }}</div>
        <div style="font-size:12px; color:#666; margin-top:4px;">Traités</div>
    </div>
    <div style="background:white; border-radius:6px; padding:16px; text-align:center; border-top:3px solid #dc3545; box-shadow:0 1px 4px rgba(2,136,209,0.10);">
        <div style="font-size:26px; font-weight:bold; color:#dc3545;">{{ $rejetes }}</div>
        <div style="font-size:12px; color:#666; margin-top:4px;">Rejetés</div>
    </div>
</div>

{{-- FILTRES --}}
<div class="admin-card">
    <form method="GET" action="{{ route('admin.courriers.index') }}" style="display:flex; flex-wrap:wrap; gap:10px; align-items:flex-end;">
        <div class="form-group" style="margin:0; flex:1; min-width:180px;">
            <label>🔍 Recherche</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nom, CIN, N° ordre…">
        </div>
        <div class="form-group" style="margin:0; min-width:160px;">
            <label>Statut</label>
            <select name="status" class="form-control">
                <option value="">— Tous —</option>
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="margin:0; min-width:120px;">
            <label>Année</label>
            <select name="annee" class="form-control">
                <option value="">— Toutes —</option>
                @foreach($annees as $a)
                    <option value="{{ $a }}" {{ request('annee') == $a ? 'selected' : '' }}>{{ $a }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="margin:0; min-width:160px;">
            <label>Type</label>
            <select name="type_courrier" class="form-control">
                <option value="">— Tous —</option>
                @foreach($types as $t)
                    <option value="{{ $t->valeur }}" {{ request('type_courrier') == $t->valeur ? 'selected' : '' }}>{{ $t->valeur }}</option>
                @endforeach
            </select>
        </div>
        <div style="display:flex; gap:8px;">
            <button type="submit" class="btn-admin btn-primary-a">🔍 Filtrer</button>
            <a href="{{ route('admin.courriers.index') }}" class="btn-admin btn-secondary-a">✕ Reset</a>
        </div>
    </form>
</div>

{{-- TABLEAU --}}
<div class="admin-card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
        <h3 style="margin:0; border:none; padding:0;">
            📋 {{ $courriers->total() }} courrier(s) trouvé(s)
        </h3>
        <span style="font-size:12px; color:#888;">Page {{ $courriers->currentPage() }} / {{ $courriers->lastPage() }}</span>
    </div>

    <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>N° / Année</th>
                    <th>Nom & Prénom</th>
                    <th>CIN</th>
                    <th>Type</th>
                    <th>Statut</th>
                    <th>Affectation</th>
                    <th>Date réception</th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courriers as $c)
                <tr>
                    <td>
                        <strong style="color:#0277BD;">{{ $c->numero_ordre }}</strong>
                        <span style="color:#888; font-size:11px;">/{{ $c->annee }}</span>
                    </td>
                    <td>{{ $c->nom_prenom }}</td>
                    <td>{{ $c->cin ?: '—' }}</td>
                    <td style="font-size:12px;">{{ $c->type_courrier ?: '—' }}</td>
                    <td>
                        @php
                            $badgeColors = [
                                'en_attente'        => '#ffc107',
                                'recu_subdivision'  => '#17a2b8',
                                'reaffecte'         => '#6c757d',
                                'recu_gestionnaire' => '#0288D1',
                                'en_cours'          => '#fd7e14',
                                'traite'            => '#28a745',
                                'rejete'            => '#dc3545',
                                'retrait'           => '#343a40',
                            ];
                            $badgeColor = $badgeColors[$c->status] ?? '#888';
                        @endphp
                        <span style="background:{{ $badgeColor }}; color:white; padding:2px 8px; border-radius:10px; font-size:11px; white-space:nowrap;">
                            {{ $statuses[$c->status] ?? $c->status }}
                        </span>
                    </td>
                    <td style="font-size:12px;">
                        @if($c->assigned_role)
                            @php
                                $roleLabels = ['chef_service'=>'Chef Svc','chef_subdivision'=>'Chef Sub','chef_section'=>'Chef Sec','gestionnaire'=>'Gest.'];
                            @endphp
                            <span style="color:#7B1FA2; font-weight:bold;">{{ $roleLabels[$c->assigned_role] ?? $c->assigned_role }}</span>
                            @if($c->assigned_unit)
                                <br><span style="color:#555;">{{ $c->assigned_unit }}</span>
                            @endif
                        @else
                            <span style="color:#aaa;">—</span>
                        @endif
                    </td>
                    <td style="font-size:12px; white-space:nowrap;">{{ $c->date_reception ? $c->date_reception->format('d/m/Y') : '—' }}</td>
                    <td style="text-align:center; white-space:nowrap;">
                        <a href="{{ route('admin.courriers.edit', $c->id) }}" class="btn-admin btn-warning-a" title="Modifier">✏️</a>
                        <form method="POST" action="{{ route('admin.courriers.reset', $c->id) }}" style="display:inline;" onsubmit="return confirm('Réinitialiser le statut ?')">
                            @csrf
                            <button type="submit" class="btn-admin btn-secondary-a" title="Réinitialiser">🔄</button>
                        </form>
                        <form method="POST" action="{{ route('admin.courriers.destroy', $c->id) }}" style="display:inline;" onsubmit="return confirm('Supprimer définitivement ce courrier ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-admin btn-danger-a" title="Supprimer">🗑</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align:center; padding:30px; color:#888;">Aucun courrier trouvé.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if($courriers->hasPages())
    <div style="margin-top:16px; display:flex; justify-content:center; gap:6px;">
        @if($courriers->onFirstPage())
            <span style="padding:5px 12px; background:#f0f0f0; color:#aaa; border-radius:3px; font-size:13px;">‹ Préc.</span>
        @else
            <a href="{{ $courriers->previousPageUrl() }}" style="padding:5px 12px; background:#0288D1; color:white; border-radius:3px; text-decoration:none; font-size:13px;">‹ Préc.</a>
        @endif

        @foreach($courriers->getUrlRange(max(1,$courriers->currentPage()-2), min($courriers->lastPage(),$courriers->currentPage()+2)) as $page => $url)
            @if($page == $courriers->currentPage())
                <span style="padding:5px 12px; background:#0277BD; color:white; border-radius:3px; font-size:13px; font-weight:bold;">{{ $page }}</span>
            @else
                <a href="{{ $url }}" style="padding:5px 12px; background:#E1F5FE; color:#0277BD; border-radius:3px; text-decoration:none; font-size:13px;">{{ $page }}</a>
            @endif
        @endforeach

        @if($courriers->hasMorePages())
            <a href="{{ $courriers->nextPageUrl() }}" style="padding:5px 12px; background:#0288D1; color:white; border-radius:3px; text-decoration:none; font-size:13px;">Suiv. ›</a>
        @else
            <span style="padding:5px 12px; background:#f0f0f0; color:#aaa; border-radius:3px; font-size:13px;">Suiv. ›</span>
        @endif
    </div>
    @endif
</div>

@endsection
