@extends('layouts.app')

@section('content')

<style>
.traitement-page {
    max-width: 1000px;
    margin: auto;
    font-family: "Times New Roman", serif;
    font-size: 14px;
}

.title {
    text-align: center;
    font-size: 20px;
    font-weight: bold;
    margin: 30px 0;
}

.search-bar {
    text-align: center;
    margin-bottom: 40px;
}

.search-bar input {
    width: 90px;
    height: 22px;
}

.search-bar button,
.btn {
    padding: 5px 25px;
    border: 1px solid #555;
    background: #ddd;
    cursor: pointer;
    text-decoration: none;
    color: black;
}

.unit-line {
    margin-bottom: 15px;
    font-size: 15px;
}

.table-box {
    background: #d8ecff;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
}

th {
    background: #eef7ff;
    border: 1px solid #b8d7f0;
    padding: 6px;
}

td {
    background: #d8ecff;
    border: 1px solid white;
    padding: 6px;
    text-align: center;
}
</style>

<div class="traitement-page">

    <h2 class="title">Chercher un courrier reçu.. - Traitement -</h2>

    <form method="GET" action="{{ route('courriers.traitement') }}">
        <div class="search-bar">
            <label>N°ordre/Année :</label>

            <input type="text" name="numero_ordre" value="{{ request('numero_ordre') }}">
            /
            <input type="text" name="annee" value="{{ request('annee') }}">

            <label>Date réception du :</label>
            <input type="date" name="date_debut" value="{{ request('date_debut') }}">

            <label>Au :</label>
            <input type="date" name="date_fin" value="{{ request('date_fin') }}">

            <button type="submit">Chercher..</button>
            <a href="{{ route('courriers.traitement') }}" class="btn">Effacer</a>
        </div>
    </form>

    <div class="unit-line">
        Unité structurelle : <strong>SECTEUR DES PART TARGA</strong>
        - Total : <strong>{{ $courriers->count() }}</strong>
    </div>

    <form method="POST" action="{{ route('courriers.traitement.start') }}">
        @csrf

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th></th>
                        <th>N° ordre</th>
                        <th>Année</th>
                        <th>Identifiant</th>
                        <th>Nom ou RS</th>
                        <th>Date réception</th>
                        <th>Type courrier</th>
                        <th>Courrier physique reçu le</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($courriers as $c)
                        <tr>
                            <td>
                                <input type="radio" name="id" value="{{ $c->id }}" required>
                            </td>
                            <td>{{ $c->numero_ordre }}</td>
                            <td>{{ $c->annee }}</td>
                            <td>{{ $c->identifiant ?? 'NI' }}</td>
                            <td>{{ $c->contribuable }}</td>
                            <td>{{ $c->date_reception }}</td>
                            <td>{{ $c->type_courrier }}</td>
                            <td>{{ $c->date_reception }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">Aucun courrier à traiter</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <button type="submit" class="btn">Traiter le courrier</button>
    </form>

</div>

@endsection