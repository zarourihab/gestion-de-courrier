@extends('layouts.app')

@section('content')

<style>
.show-page {
    max-width: 900px;
    margin: auto;
    font-family: Arial, sans-serif;
}

.show-page h2 {
    font-size: 22px;
    color: #1e3a6e;
    margin-bottom: 20px;
}

.info-box {
    background: #d8ecff;
    padding: 20px;
    border-radius: 6px;
    margin-bottom: 20px;
}

.info-box table { width: 100%; border-collapse: collapse; }
.info-box td { padding: 7px 10px; border: 1px solid #b8d7f0; font-size: 14px; }
.info-box .label { font-weight: bold; width: 220px; background: #eef7ff; }

.badge {
    padding: 4px 12px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: bold;
}

.badge-warning   { background: #fff3cd; color: #856404; }
.badge-info      { background: #cce5ff; color: #004085; }
.badge-success   { background: #d4edda; color: #155724; }
.badge-danger    { background: #f8d7da; color: #721c24; }
.badge-dark      { background: #d6d8db; color: #1b1e21; }
.badge-secondary { background: #e2e3e5; color: #383d41; }
.badge-primary   { background: #cce5ff; color: #004085; }

.actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 15px;
}

.btn {
    padding: 8px 20px;
    border: 1px solid #555;
    background: #ddd;
    cursor: pointer;
    text-decoration: none;
    color: black;
    font-size: 13px;
    border-radius: 4px;
}

.btn:hover { background: #c8c8c8; }
.btn-blue { background: #cce5ff; border-color: #6eb0e8; }
</style>

<div class="show-page">

    <h2>Détail du courrier N° {{ $courrier->numero_ordre }}/{{ $courrier->annee }}</h2>

    <div class="info-box">
        <table>
            <tr><td class="label">N° ordre / Année</td><td>{{ $courrier->numero_ordre }}/{{ $courrier->annee }}</td></tr>
            <tr><td class="label">Nom & Prénom / RS</td><td>{{ $courrier->nom_prenom }}</td></tr>
            <tr><td class="label">N° CIN</td><td>{{ $courrier->cin }}</td></tr>
            <tr><td class="label">Adresse</td><td>{{ $courrier->adresse }}</td></tr>
            <tr><td class="label">Identifiant</td><td>{{ $courrier->identifiant ?? 'NI' }}</td></tr>
            <tr><td class="label">Impôt</td><td>{{ $courrier->impot }}</td></tr>
            <tr><td class="label">Type courrier</td><td>{{ $courrier->type_courrier }}</td></tr>
            <tr><td class="label">Type attestation</td><td>{{ $courrier->type_attestation }}</td></tr>
            <tr><td class="label">Objet</td><td>{{ $courrier->objet }}</td></tr>
            <tr><td class="label">Destination</td><td>{{ $courrier->destination }}</td></tr>
            <tr><td class="label">Date réception</td><td>{{ $courrier->date_reception?->format('d/m/Y') }}</td></tr>
            <tr>
                <td class="label">Statut</td>
                <td><span class="badge {{ $courrier->statusBadgeClass() }}">{{ $courrier->statusLabel() }}</span></td>
            </tr>
            @if($courrier->remarque)
            <tr><td class="label">Remarque</td><td>{{ $courrier->remarque }}</td></tr>
            @endif
        </table>
    </div>

    <div class="actions">
        <a href="{{ route('courriers.recu', $courrier->id) }}" class="btn btn-blue">Imprimer le reçu</a>
        <a href="{{ route('suivi.show', $courrier->id) }}" class="btn btn-blue">Voir le suivi</a>
        <a href="{{ route('courriers.index') }}" class="btn">Retour à la liste</a>
    </div>

</div>

@endsection
