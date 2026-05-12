@extends('layouts.app')

@section('content')

<div style="max-width:800px;margin:120px auto;font-family:'Times New Roman',serif;text-align:center;">

    <h3>Chercher un courrier reçu.. - Traitement -</h3>

    <div style="border:1px solid #9bbcff;padding:10px;margin-top:80px;">
        Courrier
        <strong>{{ $courrier->numero_ordre }} / {{ $courrier->annee }}</strong>
        {{ strtolower($courrier->statut) }}
        et envoyer au
        <strong>{{ $courrier->destination }}</strong>
        <span style="color:#1e90ff;font-size:22px;">✓</span>
    </div>

</div>

@endsection