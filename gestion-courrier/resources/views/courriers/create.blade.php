@extends('layouts.app')

@section('content')

<style>
.courrier-page {
    max-width: 1100px;
    margin: auto;
    font-family: Arial;
    font-size: 14px;
}

.form-title {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 15px;
}

.form-box {
    border: 1px solid #d6eaff;
}

.section-title {
    background: #fff;
    padding: 5px;
    border-bottom: 1px solid #d6eaff;
}

.section-title span {
    color: red;
}

.form-row {
    display: grid;
    grid-template-columns: 180px 1fr 150px 250px;
    align-items: center;
    background: #d8ecff;
    border-bottom: 1px solid white;
    padding: 5px 0;
}

.form-row.simple {
    grid-template-columns: 180px 1fr;
}

.form-row label {
    padding-left: 10px;
}

input, select {
    height: 25px;
    width: 95%;
}

textarea {
    width: 95%;
    height: 60px;
}

.checks {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.checks label {
    display: flex;
    align-items: center;
    gap: 5px;
}

.checks input {
    width: 16px;
    height: 16px;
}

.actions {
    background: #fff;
    padding: 10px;
}
</style>

<div class="courrier-page">

<div class="form-title">Nouveau courrier..</div>

@if(session('success'))
<div style="color:green">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('courriers.store') }}">
@csrf

<!-- 🔥 HEADER TOP -->
<div class="form-row" style="background:#fff; padding:10px; border-bottom:1px solid #ccc; margin-bottom:10px;">
    <label>Identifiant :</label>
    <input type="text" name="identifiant" style="width:120px;">

    <label>Impôt :</label>
    <select name="impot" style="width:150px;">
        <option value="">Non identifié</option>
        <option value="IS">IS</option>
        <option value="TVA">TVA</option>
        <option value="IR">IR</option>
        <option value="TP">TP</option>
    </select>

    <label>Destination :</label>
    <select name="destination_top" style="width:150px;">
        <option value="subdivision">subdivision</option>
        <option value="service">service</option>
    </select>

    <button type="button">Chercher / Continuer</button>
    <button type="reset">Effacer</button>
</div>

<div class="form-box">

<div class="section-title">
Informations contribuable.. <span>(saisie manuelle)</span>
</div>

<div class="form-row simple">
<label>Nom & Prénom / RS :</label>
<input type="text" name="contribuable" required>
</div>

<div class="form-row simple">
<label>N° CIN :</label>
<input type="text" name="cin">
</div>

<div class="form-row simple">
<label>Adresse :</label>
<input type="text" name="adresse">
</div>

<div class="form-row simple">
<label>Ville :</label>
<input type="text" name="ville" value="Marrakech">
</div>

<div class="section-title">Informations courrier..</div>

<div class="form-row simple">
<label>Destination :</label>
<select name="destination">
<option value="SUB PART GUELIZ-TARGA-HM">SUB PART GUELIZ-TARGA-HM</option>
<option value="Service A">Service A</option>
</select>
</div>

<div class="form-row simple">
<label>Type courrier :</label>
<select name="type_courrier">
<option value="ATTESTATION">ATTESTATION</option>
<option value="Réclamation">Réclamation</option>
</select>
</div>

<div class="form-row simple">
<label>Type attestation :</label>
<select name="type_attestation">
<option value="ATTESTATION IPPA">ATTESTATION IPPA</option>
</select>
</div>

<div class="form-row">
<label>Impôts concernés :</label>

<div class="checks">
<label><input type="checkbox" name="impots[]" value="IS"> IS</label>
<label><input type="checkbox" name="impots[]" value="TVA"> TVA</label>
<label><input type="checkbox" name="impots[]" value="IR"> IR</label>
<label><input type="checkbox" name="impots[]" value="TP"> TP</label>
<label><input type="checkbox" name="impots[]" value="TSC/TH" checked> TSC/TH</label>
</div>

<label>Autres impôts :</label>
<select name="autres_impots">
<option value=""></option>
<option value="IS">IS</option>
<option value="TVA">TVA</option>
<option value="IR">IR</option>
</select>
</div>

<div class="form-row">
<label>Années concernées :</label>

<div class="checks">
<label><input type="checkbox" name="annees[]" value="2026" checked> 2026</label>
<label><input type="checkbox" name="annees[]" value="2025" checked> 2025</label>
<label><input type="checkbox" name="annees[]" value="2024" checked> 2024</label>
<label><input type="checkbox" name="annees[]" value="2023"> 2023</label>
</div>

<label>Autres années :</label>
<input type="text" name="autres_annees">
</div>

<div class="form-row simple">
<label>Objet :</label>
<textarea name="objet">VENTE IMMOBILIÈRE</textarea>
</div>

<div class="form-row simple">
<label>Remarque :</label>
<input type="text" name="remarque">
</div>

<div class="form-row simple">
<label>N° ordre :</label>
<input type="text" name="numero_ordre" required>
</div>

<div class="form-row simple">
<label>Année :</label>
<input type="number" name="annee" value="{{ date('Y') }}">
</div>

<div class="form-row simple">
<label>Date réception :</label>
<input type="date" name="date_reception" value="{{ date('Y-m-d') }}">
</div>

<div class="actions">
<button type="submit">Enregistrer</button>
<a href="{{ route('courriers.index') }}">Annuler</a>
</div>

</div>
</form>

</div>

@endsection