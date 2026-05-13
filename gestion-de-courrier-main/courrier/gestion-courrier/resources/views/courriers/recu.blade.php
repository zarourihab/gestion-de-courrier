@extends('layout')

@section('content')
<h2>Reçu de dépôt du courrier</h2>

<div class="box" id="recu">
    <h3 style="text-align:center;">REÇU DE DÉPÔT</h3>

    <p><b>N° courrier :</b> {{ $courrier->numero_ordre }}/{{ $courrier->annee }}</p>
    <p><b>Nom & Prénom :</b> {{ $courrier->nom_prenom }}</p>
    <p><b>CIN :</b> {{ $courrier->cin }}</p>
    <p><b>Adresse :</b> {{ $courrier->adresse }}</p>
    <p><b>Type courrier :</b> {{ $courrier->type_courrier }}</p>
    <p><b>Type attestation :</b> {{ $courrier->type_attestation }}</p>
    <p><b>Destination :</b> {{ $courrier->destination }}</p>
    <p><b>Date réception :</b> {{ $courrier->date_reception }}</p>
    <p><b>Objet :</b> {{ $courrier->objet }}</p>
</div>

<button onclick="window.print()">Imprimer</button>
<a class="btn" href="/courriers">Retour</a>
@endsection