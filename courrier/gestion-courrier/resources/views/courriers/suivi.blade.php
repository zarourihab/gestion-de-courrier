@extends('layout')

@section('content')
<h2>Suivi du courrier</h2>

<table>
    <tr>
        <th>Champ</th>
        <th>Valeur</th>
    </tr>
    <tr>
        <td>N° ordre</td>
        <td>{{ $courrier->numero_ordre }}/{{ $courrier->annee }}</td>
    </tr>
    <tr>
        <td>Nom</td>
        <td>{{ $courrier->nom_prenom }}</td>
    </tr>
    <tr>
        <td>CIN</td>
        <td>{{ $courrier->cin }}</td>
    </tr>
    <tr>
        <td>Adresse</td>
        <td>{{ $courrier->adresse }}</td>
    </tr>
    <tr>
        <td>Destination actuelle</td>
        <td>{{ $courrier->destination }}</td>
    </tr>
    <tr>
        <td>Type courrier</td>
        <td>{{ $courrier->type_courrier }}</td>
    </tr>
    <tr>
        <td>Type attestation</td>
        <td>{{ $courrier->type_attestation }}</td>
    </tr>
    <tr>
        <td>Date réception</td>
        <td>{{ $courrier->date_reception }}</td>
    </tr>
    <tr>
        <td>Objet / remarques</td>
        <td>{{ $courrier->objet }}</td>
    </tr>
    <tr>
        <td>Statut actuel</td>
        <td><b>{{ $courrier->statut }}</b></td>
    </tr>
</table>

<br>

<a class="btn" href="/courriers">Retour</a>
@endsection