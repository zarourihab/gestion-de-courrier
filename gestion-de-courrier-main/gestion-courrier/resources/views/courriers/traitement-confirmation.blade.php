@extends('layouts.app')

@section('content')

<style>
.confirm-doc {
    max-width: 820px;
    margin: auto;
    font-family: "Times New Roman", serif;
    font-size: 13px;
}

.doc-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border: 1px solid #999;
    padding: 10px 15px;
    background: white;
}

.doc-logo {
    text-align: center;
    font-size: 11px;
    line-height: 1.4;
    max-width: 160px;
}

.doc-logo img {
    width: 65px;
    height: auto;
    display: block;
    margin: 0 auto 4px;
}

.doc-logo-center {
    text-align: center;
}

.doc-logo-center img {
    width: 70px;
    display: block;
    margin: 0 auto 4px;
}

.doc-title-box {
    border: 1px solid #999;
    border-top: none;
    text-align: center;
    padding: 8px;
    font-size: 15px;
    font-weight: bold;
    background: #eef5ff;
    margin-bottom: 60px;
}

.confirm-box {
    border: 1px solid #9bbcff;
    padding: 20px 30px;
    text-align: center;
    font-size: 16px;
    background: #f0f7ff;
    border-radius: 4px;
    margin: 0 40px;
}

.confirm-icon {
    color: #1e90ff;
    font-size: 28px;
    margin-left: 10px;
}

.btn {
    display: inline-block;
    margin-top: 30px;
    padding: 8px 30px;
    border: 1px solid #555;
    background: #ddd;
    text-decoration: none;
    color: black;
    font-family: "Times New Roman", serif;
    font-size: 14px;
}

.btn:hover { background: #c8c8c8; }
</style>

<div class="confirm-doc">

    <!-- HEADER -->
    <div class="doc-header">
        <div class="doc-logo">
            <img src="{{ asset('images/logo-left.png') }}" onerror="this.style.display='none'">
            Direction Régionale des Impôts<br>de Marrakech
        </div>

        <div class="doc-logo-center">
            <img src="{{ asset('images/logo-center.png') }}" onerror="this.style.display='none'">
            <strong style="font-size:13px;">Royaume du Maroc</strong><br>
            <span style="font-size:11px;">Direction Générale des Impôts</span>
        </div>

        <div class="doc-logo">
            <img src="{{ asset('images/logo-right.png') }}" onerror="this.style.display='none'">
            Direction Générale<br>des Impôts
        </div>
    </div>

    <div class="doc-title-box">
        Chercher un courrier reçu.. - Traitement -
    </div>

    <div class="confirm-box">
        Courrier
        <strong>{{ $courrier->numero_ordre }} / {{ $courrier->annee }}</strong>
        {{ strtolower($courrier->statusLabel()) }}
        et envoyer au
        <strong>{{ $courrier->destination }}</strong>
        <span class="confirm-icon">✓</span>
    </div>

    <div style="text-align:center;">
        <a href="{{ route('traitement.index') }}" class="btn">← Retour à la liste</a>
    </div>

</div>

@endsection
