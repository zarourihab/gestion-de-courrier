<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Reçu courrier</title>

<style>
body {
    font-family: "Times New Roman", serif;
    font-size: 12px;
    margin: 0;
    zoom: 85%;
}

.page {
    width: 800px;
    margin: auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    width: 150px;
    text-align: center;
    font-size: 10px;
}

.logo img {
    width: 70px;
}

.center {
    text-align: center;
}

.recu {
    height: 48%;
}

.recu-box {
    border: 3px double black;
    width: 320px;
    margin: 10px auto;
    text-align: center;
    padding: 5px;
    font-weight: bold;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 8px;
}

td {
    border: 1px solid #777;
    padding: 4px;
}

.label {
    width: 180px;
    font-weight: bold;
}

.info {
    margin-top: 8px;
    line-height: 1.4;
}

.signature {
    text-align: right;
    margin-top: 10px;
}

.separator {
    border-top: 1px dashed black;
    margin: 15px 0;
}

.print-btn {
    margin: 20px;
    padding: 10px;
}

@media print {
    .print-btn {
        display: none;
    }

    body {
        page-break-inside: avoid;
    }

    .page {
        width: 100%;
        page-break-inside: avoid;
    }
}
</style>

</head>
<body>

<button onclick="window.print()" class="print-btn">Imprimer / PDF</button>

<div class="page">

@for($i = 0; $i < 2; $i++)

<div class="recu">

<!-- HEADER -->
<div class="header">
    <div class="logo">
        <img src="{{ asset('images/logo-left.png') }}">
        Direction Régionale des Impôts de Marrakech
    </div>

    <div class="center">
        <img src="{{ asset('images/logo-center.png') }}" width="60"><br>
        <strong>Royaume du Maroc</strong><br>
        Impôts
    </div>

    <div class="logo">
        <img src="{{ asset('images/logo-right.png') }}">
        Direction Générale des Impôts
    </div>
</div>

<!-- BOX -->
<div class="recu-box">
    REÇU N° : {{ $courrier->numero_ordre }}/{{ $courrier->annee }}
    DU {{ \Carbon\Carbon::parse($courrier->date_reception)->format('d/m/Y') }}
</div>

<!-- INFO -->
<div class="info">
    Type de courrier : <strong>{{ strtoupper($courrier->type_courrier) }}</strong><br>
    Impôts : <strong>TSC/TH</strong><br>
    Année : <strong>{{ $courrier->annee }}</strong>
</div>

<!-- TABLE -->
<table>
    <tr>
        <td class="label">Identifiant</td>
        <td>NI</td>
    </tr>
    <tr>
        <td class="label">Nom & Prénom / RS</td>
        <td>{{ $courrier->contribuable }}</td>
    </tr>
    <tr>
        <td class="label">N° CIN</td>
        <td>{{ $courrier->cin }}</td>
    </tr>
    <tr>
        <td class="label">Adresse</td>
        <td>{{ $courrier->adresse }}</td>
    </tr>
    <tr>
        <td class="label">Subdivision</td>
        <td>{{ $courrier->destination }}</td>
    </tr>
    <tr>
        <td class="label">Secteur</td>
        <td></td>
    </tr>
</table>

<!-- EXTRA -->
<div class="info">
    Objet : <strong>{{ $courrier->objet }}</strong><br>
    Destination : <strong>{{ $courrier->destination }}</strong><br>
    Retrait dans : ☐ 24H &nbsp;&nbsp; ☐ 48H<br>
    Le reste à recouvrer :
</div>

<!-- SIGNATURE -->
<div class="signature">
    A MARRAKECH<br>
    le : {{ \Carbon\Carbon::parse($courrier->date_reception)->format('d/m/Y') }}<br>
    <strong>Bureau d'Accueil</strong>
</div>

</div>

@if($i == 0)
    <div class="separator"></div>
@endif

@endfor

</div>

</body>
</html>