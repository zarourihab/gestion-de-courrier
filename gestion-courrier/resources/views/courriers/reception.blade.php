@extends('layouts.app')

@section('content')

<style>
.reception-page {
    max-width: 1100px;
    margin: auto;
    font-family: Arial;
}

.title {
    text-align: center;
    font-size: 24px;
    margin: 30px 0;
}

.search-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 25px;
}

.search-row input {
    height: 34px;
    padding: 5px 10px;
}

.btn {
    padding: 8px 25px;
    border: 1px solid #888;
    background: #e5e5e5;
    cursor: pointer;
    text-decoration: none;
    color: black;
}

.info-line {
    font-size: 16px;
    margin-bottom: 12px;
}

.info-line a {
    color: blue;
    margin-left: 8px;
}

.result-box {
    background: #d8ecff;
    padding: 10px;
    border-radius: 6px;
}

.reception-table {
    width: 100%;
    border-collapse: collapse;
    text-align: center;
}

.reception-table th {
    background: #eaf5ff;
    border: 1px solid #b8cfe3;
    padding: 10px;
}

.reception-table td {
    border: 1px solid #b8cfe3;
    padding: 10px;
}

.actions {
    margin-top: 18px;
    display: flex;
    gap: 10px;
}
</style>

<div class="reception-page">

    <h2 class="title">Chercher un courrier pour réception</h2>

    <form method="GET" action="{{ route('courriers.reception') }}">
        <div class="search-row">
            <label>N°ordre / Année :</label>

            <input type="text" name="numero_ordre" placeholder="N°" value="{{ request('numero_ordre') }}">
            <input type="text" name="annee" placeholder="Année" value="{{ request('annee') }}">

            <label>Date réception :</label>

            <input type="date" name="date_debut" value="{{ request('date_debut') }}">
            <span>→</span>
            <input type="date" name="date_fin" value="{{ request('date_fin') }}">

            <button type="submit" class="btn">Rechercher</button>
            <a href="{{ route('courriers.reception') }}" class="btn">Effacer</a>
        </div>
    </form>

    <div class="info-line">
        Unité structurelle : <strong>B.ORDRE</strong>
        - Nombre totale : <strong>{{ $courriers->count() }}</strong>
        -
        <a href="{{ route('courriers.reception.all') }}">
            Afficher tout mon courrier reçu
        </a>
    </div>

    <form method="POST" action="{{ route('courriers.confirm') }}">
        @csrf

        <div class="result-box">
            <table class="reception-table">
                <thead>
                    <tr>
                        <th></th>
                        <th>N° ordre</th>
                        <th>Année</th>
                        <th>Identifiant</th>
                        <th>RS</th>
                        <th>CIN</th>
                        <th>Adresse</th>
                        <th>Réception</th>
                        <th>Type</th>
                        <th>Source</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($courriers as $courrier)
                        <tr>
                            <td>
                                <input type="checkbox" name="ids[]" value="{{ $courrier->id }}">
                            </td>
                            <td>{{ $courrier->numero_ordre }}</td>
                            <td>{{ $courrier->annee }}</td>
                            <td>{{ $courrier->identifiant ?? 'NI' }}</td>
                            <td>{{ $courrier->contribuable }}</td>
                            <td>{{ $courrier->cin }}</td>
                            <td>{{ $courrier->adresse }}</td>
                            <td>{{ $courrier->date_reception }}</td>
                            <td>{{ $courrier->type_courrier }}</td>
                            <td>{{ $courrier->destination ?? 'B.ORDRE' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10">Aucun courrier trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="actions">
            <button type="submit" class="btn">Confirmer réception</button>
            <a href="{{ route('courriers.reception') }}" class="btn">Rétablir</a>
        </div>
    </form>

</div>

@endsection