@extends('layout')

@section('content')
<h2>Retrait de l'attestation</h2>

<div class="box">
    <p><b>N° courrier :</b> {{ $courrier->numero_ordre }}/{{ $courrier->annee }}</p>
    <p><b>Nom :</b> {{ $courrier->nom_prenom }}</p>
    <p><b>CIN :</b> {{ $courrier->cin }}</p>
    <p><b>Type attestation :</b> {{ $courrier->type_attestation }}</p>
</div>

<form method="POST" action="/courriers/{{ $courrier->id }}/retrait">
    @csrf

    <input name="mandataire" placeholder="Mandataire"><br>
    <input name="cin_mandataire" placeholder="CIN mandataire"><br>
    <textarea name="observations" placeholder="Observations"></textarea><br>

    <button type="submit">Enregistrer retrait</button>
</form>
@endsection