@extends('layout')

@section('content')
<h2>Réaffectation courrier</h2>

<div class="box">
    <p><b>N° ordre :</b> {{ $courrier->numero_ordre }}/{{ $courrier->annee }}</p>
    <p><b>Nom :</b> {{ $courrier->nom_prenom }}</p>
    <p><b>Destination actuelle :</b> {{ $courrier->destination }}</p>
</div>

<form method="POST" action="/courriers/{{ $courrier->id }}/reaffectation">
    @csrf

    <select name="destination" required>
        <option value="Secteur Part Targa">Secteur Part Targa</option>
        <option value="Subdivision">Subdivision</option>
        <option value="Bureau d'ordre">Bureau d'ordre</option>
    </select>

    <button type="submit">Valider réaffectation</button>
</form>
@endsection