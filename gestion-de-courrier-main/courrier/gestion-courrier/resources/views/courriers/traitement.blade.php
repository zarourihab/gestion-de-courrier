@extends('layout')

@section('content')
<h2>Traitement du courrier</h2>

<div class="box">
    <p><b>N° ordre :</b> {{ $courrier->numero_ordre }}/{{ $courrier->annee }}</p>
    <p><b>Nom :</b> {{ $courrier->nom_prenom }}</p>
    <p><b>Type :</b> {{ $courrier->type_courrier }}</p>
    <p><b>Statut actuel :</b> {{ $courrier->statut }}</p>
</div>

<form method="POST" action="/courriers/{{ $courrier->id }}/traitement">
    @csrf

    <label>
        <input type="radio" name="decision" value="Traité" required> Traité
    </label>

    <label>
        <input type="radio" name="decision" value="Rejeté" required> Rejeté
    </label>

    <br><br>

    <textarea name="objet" placeholder="Notes / motif rejet">{{ $courrier->objet }}</textarea><br>

    <button type="submit">Valider traitement</button>
</form>
@endsection