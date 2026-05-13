@extends('layouts.app')

@section('content')

<div class="page-title">🔍 Suivi du courrier</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

{{-- FORMULAIRE DE RECHERCHE --}}
<div class="card">
    <h3 style="color:#003366; font-size:14px; margin-bottom:14px;">Rechercher un courrier</h3>
    <form method="GET" action="{{ route('suivi.index') }}" style="display:flex; flex-wrap:wrap; gap:12px; align-items:flex-end;">
        <div>
            <label style="display:block; font-size:12px; font-weight:bold; color:#003366; margin-bottom:4px;">N° ordre</label>
            <input type="text" name="numero_ordre" value="{{ request('numero_ordre') }}" style="width:90px; padding:7px 10px; border:1px solid #c0d4e8; border-radius:4px;" placeholder="N°">
        </div>
        <div>
            <label style="display:block; font-size:12px; font-weight:bold; color:#003366; margin-bottom:4px;">Année</label>
            <input type="text" name="annee" value="{{ request('annee') }}" style="width:80px; padding:7px 10px; border:1px solid #c0d4e8; border-radius:4px;" placeholder="2026">
        </div>
        <div>
            <label style="display:block; font-size:12px; font-weight:bold; color:#003366; margin-bottom:4px;">Nom / CIN</label>
            <input type="text" name="q" value="{{ request('q') }}" style="width:200px; padding:7px 10px; border:1px solid #c0d4e8; border-radius:4px;" placeholder="Recherche...">
        </div>
        <button type="submit" class="btn btn-primary">🔍 Chercher</button>
        <a href="{{ route('suivi.index') }}" class="btn">✕ Effacer</a>
    </form>
</div>

{{-- RÉSULTATS LISTE --}}
@if(isset($courriers) && $courriers->count() > 0)
<div class="info-line">{{ $courriers->count() }} courrier(s) trouvé(s)</div>
<div class="card" style="padding:0; overflow:hidden;">
<table class="tbl">
    <thead>
        <tr>
            <th>N° ordre</th><th>Année</th><th>Nom & Prénom / RS</th>
            <th>Type</th><th>Date réception</th><th>Destination</th><th>Statut</th><th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($courriers as $c)
        <tr>
            <td><strong>{{ $c->numero_ordre }}</strong></td>
            <td>{{ $c->annee }}</td>
            <td style="text-align:left;">{{ $c->nom_prenom }}</td>
            <td>{{ $c->type_courrier }}</td>
            <td>{{ $c->date_reception?->format('d/m/Y') }}</td>
            <td style="font-size:11px;">{{ $c->destination }}</td>
            <td><span class="badge {{ $c->statusBadgeClass() }}">{{ $c->statusLabel() }}</span></td>
            <td><a href="{{ route('suivi.show', $c->id) }}" class="btn btn-info" style="font-size:11px; padding:4px 10px;">Détail</a></td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
@elseif(isset($courriers))
<div class="info-line" style="color:#999;">Aucun courrier trouvé.</div>
@endif

{{-- DÉTAIL D'UN COURRIER --}}
@if(isset($courrier))
<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px;">

    <div class="card">
        <h3 style="color:#003366; font-size:14px; margin-bottom:14px; padding-bottom:8px; border-bottom:2px solid #e0eeff;">📄 Informations du courrier</h3>
        <table style="width:100%; font-size:13px; border-collapse:collapse;">
            <tr><td style="padding:5px 8px; font-weight:bold; color:#555; width:45%;">N° / Année :</td>
                <td><strong>{{ $courrier->numero_ordre }} / {{ $courrier->annee }}</strong></td></tr>
            <tr style="background:#f5f9ff;"><td style="padding:5px 8px; font-weight:bold; color:#555;">Nom / RS :</td>
                <td>{{ $courrier->nom_prenom }}</td></tr>
            <tr><td style="padding:5px 8px; font-weight:bold; color:#555;">CIN :</td>
                <td>{{ $courrier->cin ?: '—' }}</td></tr>
            <tr style="background:#f5f9ff;"><td style="padding:5px 8px; font-weight:bold; color:#555;">Adresse :</td>
                <td>{{ $courrier->adresse ?: '—' }}</td></tr>
            <tr><td style="padding:5px 8px; font-weight:bold; color:#555;">Type :</td>
                <td>{{ $courrier->type_courrier }}</td></tr>
            <tr style="background:#f5f9ff;"><td style="padding:5px 8px; font-weight:bold; color:#555;">Objet :</td>
                <td>{{ $courrier->objet ?: '—' }}</td></tr>
            <tr><td style="padding:5px 8px; font-weight:bold; color:#555;">Destination :</td>
                <td>{{ $courrier->destination }}</td></tr>
            <tr style="background:#f5f9ff;"><td style="padding:5px 8px; font-weight:bold; color:#555;">Date réception :</td>
                <td>{{ $courrier->date_reception?->format('d/m/Y') }}</td></tr>
            <tr><td style="padding:5px 8px; font-weight:bold; color:#555;">Statut actuel :</td>
                <td><span class="badge {{ $courrier->statusBadgeClass() }}">{{ $courrier->statusLabel() }}</span></td></tr>
        </table>
    </div>

    <div class="card">
        <h3 style="color:#003366; font-size:14px; margin-bottom:14px; padding-bottom:8px; border-bottom:2px solid #e0eeff;">🔄 Historique du workflow</h3>

        <div style="position:relative; padding-left:20px;">

            {{-- ÉTAPE 1: ENREGISTREMENT --}}
            <div style="margin-bottom:16px; border-left:3px solid #003366; padding-left:14px; position:relative;">
                <div style="position:absolute; left:-8px; top:3px; width:13px; height:13px; background:#003366; border-radius:50%;"></div>
                <div style="font-weight:bold; font-size:12px; color:#003366;">1. Enregistrement</div>
                <div style="font-size:12px; color:#555;">{{ $courrier->date_reception?->format('d/m/Y') }} — Courrier N° {{ $courrier->numero_ordre }}/{{ $courrier->annee }}</div>
            </div>

            {{-- ÉTAPE 2: RÉCEPTIONS --}}
            @foreach($courrier->receptions as $r)
            <div style="margin-bottom:16px; border-left:3px solid #17a2b8; padding-left:14px; position:relative;">
                <div style="position:absolute; left:-8px; top:3px; width:13px; height:13px; background:#17a2b8; border-radius:50%;"></div>
                <div style="font-weight:bold; font-size:12px; color:#17a2b8;">2. Réception</div>
                <div style="font-size:12px; color:#555;">{{ \Carbon\Carbon::parse($r->date_reception)->format('d/m/Y') }} — par {{ $r->recu_par }}</div>
                <div style="font-size:11px; color:#777;">{{ $r->unite_structurelle }}</div>
            </div>
            @endforeach

            {{-- ÉTAPE 3: RÉAFFECTATIONS --}}
            @foreach($courrier->reaffectations as $ra)
            <div style="margin-bottom:16px; border-left:3px solid #fd7e14; padding-left:14px; position:relative;">
                <div style="position:absolute; left:-8px; top:3px; width:13px; height:13px; background:#fd7e14; border-radius:50%;"></div>
                <div style="font-weight:bold; font-size:12px; color:#fd7e14;">3. Réaffectation</div>
                <div style="font-size:12px; color:#555;">{{ \Carbon\Carbon::parse($ra->date_reaffectation)->format('d/m/Y') }} — par {{ $ra->reaffecte_par }}</div>
                <div style="font-size:11px; color:#777;">{{ $ra->ancienne_affectation }} → {{ $ra->nouvelle_affectation }}</div>
            </div>
            @endforeach

            {{-- ÉTAPE 4: TRAITEMENTS --}}
            @foreach($courrier->traitements as $t)
            <div style="margin-bottom:16px; border-left:3px solid {{ $t->decision === 'traite' ? '#28a745' : '#dc3545' }}; padding-left:14px; position:relative;">
                <div style="position:absolute; left:-8px; top:3px; width:13px; height:13px; background:{{ $t->decision === 'traite' ? '#28a745' : '#dc3545' }}; border-radius:50%;"></div>
                <div style="font-weight:bold; font-size:12px; color:{{ $t->decision === 'traite' ? '#155724' : '#721c24' }};">4. Traitement — {{ $t->decision === 'traite' ? '✅ Traité' : '❌ Rejeté' }}</div>
                <div style="font-size:12px; color:#555;">{{ \Carbon\Carbon::parse($t->date_traitement)->format('d/m/Y') }} — par {{ $t->traite_par }}</div>
                @if($t->notes)
                    <div style="font-size:11px; color:#777;">{{ $t->notes }}</div>
                @endif
                @if($t->envoyer_a)
                    <div style="font-size:11px; color:#777;">Envoyé à : {{ $t->envoyer_a }}</div>
                @endif
            </div>
            @endforeach

            {{-- ÉTAPE 5: RETRAIT --}}
            @if($courrier->retrait)
            <div style="margin-bottom:16px; border-left:3px solid #6f42c1; padding-left:14px; position:relative;">
                <div style="position:absolute; left:-8px; top:3px; width:13px; height:13px; background:#6f42c1; border-radius:50%;"></div>
                <div style="font-weight:bold; font-size:12px; color:#6f42c1;">5. Retrait</div>
                <div style="font-size:12px; color:#555;">{{ \Carbon\Carbon::parse($courrier->retrait->date_retrait)->format('d/m/Y') }} — par {{ $courrier->retrait->livre_par }}</div>
            </div>
            @endif

        </div>
    </div>
</div>

<div style="display:flex; gap:10px;">
    <a href="{{ route('suivi.index') }}" class="btn">← Retour</a>
    <a href="{{ route('courriers.recu', $courrier->id) }}" class="btn btn-info" target="_blank">🖨 Imprimer reçu</a>
</div>
@endif

@endsection
