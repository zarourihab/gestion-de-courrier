@extends('layout')

@section('content')

<style>
    .logos-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        background: white;
        padding: 15px 25px;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,.08);
        max-width: 900px;
    }

    .logo-left,
    .logo-right {
        height: 80px;
        max-width: 180px;
    }

    .logo-center {
        height: 110px;
        max-width: 260px;
    }

    .page-title {
        margin-bottom: 25px;
        color: #0f4c81;
    }

    .form-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 3px 12px rgba(0,0,0,.08);
        max-width: 900px;
    }

    .section-title {
        background: #dbeafe;
        color: #0f4c81;
        padding: 10px 15px;
        border-radius: 8px;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 180px 1fr;
        gap: 15px 20px;
        align-items: center;
    }

    .form-grid input,
    .form-grid select,
    .form-grid textarea {
        width: 100%;
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #cbd5e1;
    }

    .actions {
        margin-top: 25px;
        display: flex;
        gap: 10px;
    }

    .btn {
        padding: 10px 18px;
        border-radius: 6px;
        border: none;
        background: #2d89ef;
        color: white;
        cursor: pointer;
    }

    .btn-secondary {
        background: #6b7280;
    }
</style>

<!-- ✅ LOGOS (غير مرة وحدة) -->
<div class="logos-header">
    <img src="{{ asset('images/logo-left.png') }}" class="logo-left">
    <img src="{{ asset('images/logo-center.png') }}" class="logo-center">
    <img src="{{ asset('images/logo-right.png') }}" class="logo-right">
</div>

<h2 class="page-title">Nouveau courrier arrivé</h2>

<form method="POST" action="{{ url('/courriers') }}">
    @csrf

    <div class="form-card">
        <div class="section-title">Recherche / Identification</div>

        <div class="form-grid">
            <label>N° ordre</label>
            <input type="text" name="numero_ordre" required>

            <label>Année</label>
            <input type="number" name="annee" value="{{ date('Y') }}" required>

            <label>Impôt</label>
            <select name="impot">
                <option>Non Identifié</option>
                <option>IS</option>
                <option>TVA</option>
                <option>IR</option>
            </select>

            <!-- ✅ DESTINATION -->
            <label>Destination</label>
            <select name="destination" required>
                <option value="Chef subdivision">Chef subdivision</option>
                <option value="Chef service">Chef service</option>
                <option value="Chef section">Chef section</option>
                <option value="Gestionnaire">Gestionnaire</option>
            </select>
        </div>
    </div>

    <div class="form-card">
        <div class="section-title">Informations contribuable</div>

        <div class="form-grid">
            <label>Nom & Prénom / RS</label>
            <input type="text" name="nom_prenom" required>

            <label>N° CIN</label>
            <input type="text" name="cin">

            <label>Adresse</label>
            <input type="text" name="adresse">

            <label>Ville</label>
            <input type="text" name="ville" value="Marrakech">
        </div>
    </div>

    <div class="form-card">
        <div class="section-title">Informations courrier</div>

        <div class="form-grid">
            <label>Type courrier</label>
            <select name="type_courrier">
                <option>ATTESTATION</option>
                <option>RÉCLAMATION</option>
                <option>DEMANDE</option>
            </select>

            <label>Date réception</label>
            <input type="date" name="date_reception" required>

            <label>Objet</label>
            <textarea name="objet"></textarea>
        </div>

        <div class="actions">
            <button class="btn">Enregistrer</button>
            <button type="reset" class="btn btn-secondary">Annuler</button>
        </div>
    </div>

</form>

@endsection