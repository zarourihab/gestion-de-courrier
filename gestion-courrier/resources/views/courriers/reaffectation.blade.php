@extends('layouts.app')

@section('content')

<style>
.page {
    max-width: 1100px;
    margin: auto;
    font-family: Arial;
}

.title {
    text-align: center;
    font-size: 22px;
    margin-bottom: 20px;
}

.search-box {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
    align-items: center;
}

.search-box input {
    height: 28px;
    padding: 3px;
}

.info {
    margin-bottom: 10px;
    font-size: 14px;
}

.table-box {
    background: #d8ecff;
    padding: 10px;
    border-radius: 6px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    border: 1px solid #bcd;
    padding: 8px;
    text-align: center;
    font-size: 13px;
}

th {
    background: #e6f2ff;
}

.reaffect-box {
    margin-top: 15px;
    padding: 12px;
    background: white;
    border-radius: 6px;
}

select {
    height: 30px;
    padding: 4px;
    min-width: 260px;
}

.actions {
    margin-top: 15px;
}

button, .btn-retour {
    padding: 6px 20px;
    border: 1px solid #777;
    background: #ddd;
    cursor: pointer;
    text-decoration: none;
    color: black;
}

button:hover, .btn-retour:hover {
    background: #ccc;
}
</style>

<div class="page">

    <div class="title">Chercher un courrier pour réaffectation</div>

    <div class="search-box">
        <label>N°ordre / Année :</label>
        <input type="text" placeholder="N°">
        <input type="text" placeholder="Année">

        <label>Date réception :</label>
        <input type="date">
        <span>→</span>
        <input type="date">

        <button type="button">Rechercher</button>
        <button type="reset">Effacer</button>
    </div>

    <div class="info">
        Unité structurelle :
        <strong>SUB PART GUELIZ-TARGA-HM</strong>
        - Nombre totale :
        <strong>{{ $courriers->count() }}</strong>
    </div>

    <form method="POST" action="{{ route('courriers.reaffectation.confirm') }}">
        @csrf

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th></th>
                        <th>Ordre</th>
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
                    @forelse($courriers as $c)
                        <tr>
                            <td>
                                <input type="checkbox" name="ids[]" value="{{ $c->id }}">
                            </td>
                            <td>{{ $c->numero_ordre }}</td>
                            <td>{{ $c->annee }}</td>
                            <td>NI</td>
                            <td>{{ $c->contribuable }}</td>
                            <td>{{ $c->cin }}</td>
                            <td>{{ $c->adresse }}</td>
                            <td>{{ $c->date_reception }}</td>
                            <td>{{ $c->type_courrier }}</td>
                            <td>B.ORDRE</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10">Aucun courrier trouvé</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="reaffect-box">
            <label><strong>Réaffecter vers :</strong></label>

            <select name="destination" required>
                <option value="SECTEUR DES PART TARGA">SECTEUR DES PART TARGA</option>
                <option value="SUB PART GUELIZ-TARGA-HM">SUB PART GUELIZ-TARGA-HM</option>
                <option value="Chef service">Chef service</option>
                <option value="Chef section">Chef section</option>
                <option value="Gestionnaire">Gestionnaire</option>
                <option value="B.ORDRE">B.ORDRE</option>
            </select>
        </div>

        <div class="actions">
            <button type="submit">Envoyer</button>
            <button type="reset">Rétablir</button>
            <a href="{{ route('courriers.index') }}" class="btn-retour">Retour</a>
        </div>

    </form>

</div>

@endsection