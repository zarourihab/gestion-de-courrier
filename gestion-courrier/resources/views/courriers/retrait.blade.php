@extends('layouts.app')

@section('content')

<style>
.retrait-page {
    max-width: 900px;
    margin: 0 auto;
    font-family: "Times New Roman", serif;
    font-size: 14px;
}

.retrait-title {
    text-align: center;
    font-weight: bold;
    margin: 25px 0 20px;
}

.search-line {
    text-align: center;
    margin-bottom: 60px;
}

.search-line input {
    width: 100px;
    height: 22px;
}

.search-line select {
    height: 26px;
}

.btn {
    height: 28px;
    padding: 2px 20px;
    margin-left: 8px;
    cursor: pointer;
}

.info-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 18px;
    background: #d8ecff;
}

.info-table td,
.info-table th {
    border: 1px solid white;
    padding: 5px;
}

.info-table th {
    background: #eef7ff;
    text-align: center;
}

.blue-box {
    background: #d8ecff;
    padding: 8px 10px;
    margin-bottom: 18px;
}

.small-input {
    width: 130px;
    height: 22px;
}

.checkbox-line {
    margin: 18px 0;
    font-weight: bold;
}

.date-text {
    margin-left: 180px;
}

.obs-line {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 20px 0;
}

.obs-line textarea {
    flex: 1;
    height: 55px;
}

.success-box {
    width: 430px;
    margin: 70px auto;
    border: 1px solid #333;
    background: white;
    padding: 14px 20px;
    display: flex;
    align-items: center;
    gap: 20px;
    font-family: Arial, sans-serif;
}

.info-icon {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #dbeeff;
    color: #1b5ea8;
    border: 1px solid #8cb8df;
    font-size: 28px;
    font-weight: bold;
    text-align: center;
    line-height: 35px;
}
</style>

<div class="retrait-page">

    <h3 class="retrait-title">Suivi du courrier départ.</h3>

    <form method="POST" action="{{ route('courriers.retrait.confirm') }}">
        @csrf

        <input type="hidden" name="courrier_id" value="{{ $courriers->first()->id ?? '' }}">

        <div class="search-line">
            N° Courrier arrivée / Année :
            <input type="text" name="numero_ordre" value="{{ $courriers->first()->numero_ordre ?? '14714' }}">
            /
            <select name="annee">
                <option value="2026">2026</option>
                <option value="2025">2025</option>
                <option value="2024">2024</option>
                <option value="2023">2023</option>
                <option value="2022" selected>2022</option>
            </select>

            <button type="submit" class="btn">Valider</button>
            <button type="reset" class="btn">Annuler</button>
        </div>

        @if(session('success'))
            <div class="success-box">
                <div class="info-icon">i</div>
                <div>
                    <strong>Départ enregistré pour le courrier.</strong>
                    {{ session('courrier_numero') }}/{{ session('courrier_annee') }}
                    <br>
                    Numéro départ :
                    <strong>{{ session('numero_depart') }}</strong>
                </div>
            </div>
        @else

            <table class="info-table">
                <tr>
                    <td>Documents livrés :</td>
                    <td>Attestation , PPA ,</td>
                </tr>
                <tr>
                    <td>Traité par :</td>
                    <td>SECTEUR DES PART TARGA</td>
                </tr>
                <tr>
                    <td>N° DEPART :</td>
                    <td>
                        <input type="text" name="numero_depart" value="{{ $courriers->first()->numero_ordre ?? '14714' }}">
                        POUR L'ARRIVEE N° :
                        {{ $courriers->first()->numero_ordre ?? '14714' }}/{{ $courriers->first()->annee ?? '2022' }}
                    </td>
                </tr>
                <tr>
                    <td>Type courrier :</td>
                    <td>{{ $courriers->first()->type_courrier ?? 'ATTESTATION' }}</td>
                </tr>
                <tr>
                    <td>Type Attestation :</td>
                    <td>ATTESTATION IPPA</td>
                </tr>
            </table>

            <table class="info-table">
                <tr>
                    <td>Nom & Prénom/RS :</td>
                    <td>{{ $courriers->first()->contribuable ?? 'TEST TEST' }}</td>
                    <td>Identifiant :</td>
                    <td>NI</td>
                </tr>
                <tr>
                    <td>Adresse :</td>
                    <td colspan="3">{{ $courriers->first()->adresse ?? 'TARGA MARRAKECH' }}</td>
                </tr>
            </table>

            <div class="checkbox-line">
                <input type="checkbox" name="livree" value="1" checked>
                Livrée à l'intéressé lui même.
                <span class="date-text">Date de délivrance : 01/03/2022</span>
            </div>

            <div class="checkbox-line">
                <input type="checkbox" name="poste" value="1">
                Envoyé par poste.
            </div>

            <table class="info-table">
                <tr>
                    <th>Mandataire</th>
                    <th>CIN</th>
                    <th>Procuration</th>
                    <th>Délivrée</th>
                </tr>
                <tr>
                    <td><input type="text" name="mandataire" class="small-input"></td>
                    <td><input type="text" name="cin_mandataire" class="small-input"></td>
                    <td><input type="text" name="procuration" class="small-input"></td>
                    <td><input type="text" name="delivree" class="small-input"></td>
                </tr>
            </table>

            <div class="obs-line">
                <strong>Observations :</strong>
                <textarea name="observations"></textarea>
            </div>

            <button type="submit" class="btn">Enregistrer</button>
            <button type="reset" class="btn">Annuler</button>

        @endif

    </form>

</div>

@endsection