@extends('layouts.app')

@section('content')

<style>
.archive-page {
    max-width: 1100px;
    margin: auto;
    font-family: Arial, sans-serif;
}

.archive-title {
    text-align: center;
    font-size: 26px;
    margin-bottom: 25px;
}

.search-box {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 25px;
}

.search-box input {
    height: 28px;
    padding: 4px;
}

.btn {
    padding: 6px 22px;
    border: 1px solid #777;
    background: #ddd;
    cursor: pointer;
    text-decoration: none;
    color: black;
}

.info-line {
    margin: 20px 0;
    font-size: 17px;
}

.table-box {
    background: #d8ecff;
    border-radius: 8px;
    padding: 12px;
}

.archive-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

.archive-table th {
    background: #e7f3ff;
    padding: 10px;
    border: 1px solid #b8d7f0;
}

.archive-table td {
    padding: 10px;
    border: 1px solid #b8d7f0;
    text-align: center;
}

.badge {
    color: red;
    font-weight: bold;
}
</style>

<div class="archive-page">

    <h2 class="archive-title">Chercher un courrier archivé.</h2>

    <form method="GET" action="{{ route('courriers.archive') }}" class="search-box">
        <label>N° ordre / Année :</label>
        <input type="text" name="numero_ordre" placeholder="N° ordre" value="{{ request('numero_ordre') }}">
        <input type="text" name="annee" placeholder="Année" value="{{ request('annee') }}">

        <label>Date réception du :</label>
        <input type="date" name="date_debut" value="{{ request('date_debut') }}">

        <label>Au :</label>
        <input type="date" name="date_fin" value="{{ request('date_fin') }}">

        <button class="btn" type="submit">Chercher</button>
        <a href="{{ route('courriers.archive') }}" class="btn">Effacer</a>
    </form>

    <div class="info-line">
        Unité structurelle : <strong>SUB PART GUELIZ-TARGA-HM</strong>
        - Nombre totale : <strong>{{ $courriers->count() }}</strong>
    </div>

    <div class="table-box">
        <table class="archive-table">
            <thead>
                <tr>
                    <th>N° ordre</th>
                    <th>Année</th>
                    <th>Identifiant</th>
                    <th>RS</th>
                    <th>CIN</th>
                    <th>Adresse</th>
                    <th>Réception</th>
                    <th>Type</th>
                    <th>Statut</th>
                </tr>
            </thead>

            <tbody>
                @forelse($courriers as $c)
                    <tr>
                        <td>{{ $c->numero_ordre }}</td>
                        <td>{{ $c->annee }}</td>
                        <td>NI</td>
                        <td>{{ $c->contribuable }}</td>
                        <td>{{ $c->cin }}</td>
                        <td>{{ $c->adresse }}</td>
                        <td>{{ $c->date_reception }}</td>
                        <td>{{ $c->type_courrier }}</td>
                        <td><span class="badge">{{ $c->statut }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">Aucun courrier archivé trouvé</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection