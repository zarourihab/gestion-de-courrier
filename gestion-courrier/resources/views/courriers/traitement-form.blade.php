@extends('layouts.app')

@section('content')

<style>
.box {
    max-width: 800px;
    margin: auto;
    font-family: "Times New Roman", serif;
    font-size: 16px;
}

.title {
    text-align: center;
    margin: 30px 0;
}

.info {
    background: #d8ecff;
    padding: 15px;
    margin-bottom: 20px;
}

.row {
    margin: 12px 0;
}

.btn {
    padding: 6px 30px;
    border: 1px solid #555;
    background: #ddd;
    cursor: pointer;
}

.rejet-box {
    display: none;
}

.docs {
    background: #d8ecff;
    padding: 10px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 6px;
    margin-top: 10px;
}
</style>

<div class="box">

    <h2 class="title">Chercher un courrier reçu.. - Traitement -</h2>

    <div class="info">
        <p><b>N°ordre/année :</b> {{ $courrier->numero_ordre }}/{{ $courrier->annee }}</p>
        <p><b>Nom ou RS :</b> {{ $courrier->contribuable }}</p>
        <p><b>Adresse :</b> {{ $courrier->adresse }}</p>
        <p><b>Type courrier :</b> {{ $courrier->type_courrier }}</p>
        <p><b>Date réception :</b> {{ $courrier->date_reception }}</p>
    </div>

    <form method="POST" action="{{ route('courriers.traitement.save') }}">
        @csrf

        <input type="hidden" name="id" value="{{ $courrier->id }}">

        <div class="row">
            <label>
                <input type="radio" name="decision" value="Rejeté" onclick="toggleDecision()">
                Rejet
            </label>

            <label>
                <input type="radio" name="decision" value="Traité" checked onclick="toggleDecision()">
                Traité
            </label>

            <button type="button" class="btn" onclick="toggleDecision()">Continuer</button>
        </div>

        <div id="traiteBox">
            <div class="row">
                <label>Date de traitement :</label>
                <input type="date" name="date_traitement" value="{{ date('Y-m-d') }}">
            </div>

            <div class="row">
                <label>Notes :</label>
                <input type="text" name="notes" style="width:350px;">
            </div>

            <div class="row">
                <label>Documents livrés:</label>

                <div class="docs">
                    <label><input type="checkbox" name="documents[]" value="Attestation" checked> Attestation</label>
                    <label><input type="checkbox" name="documents[]" value="ATTESTATION TP EXO"> ATTESTATION TP EXO</label>
                    <label><input type="checkbox" name="documents[]" value="ATTESTATION REVENU"> ATTESTATION REVENU</label>

                    <label><input type="checkbox" name="documents[]" value="Remise gracieuse"> Remise gracieuse</label>
                    <label><input type="checkbox" name="documents[]" value="Exonération"> Exonération</label>
                    <label><input type="checkbox" name="documents[]" value="Restitution"> Restitution</label>

                    <label><input type="checkbox" name="documents[]" value="Remboursement"> Remboursement</label>
                    <label><input type="checkbox" name="documents[]" value="Dégrèvement"> Dégrèvement</label>
                    <label><input type="checkbox" name="documents[]" value="PPA" checked> PPA</label>

                    <label><input type="checkbox" name="documents[]" value="CNI"> CNI</label>
                    <label><input type="checkbox" name="documents[]" value="ATTESTATION TP"> ATTESTATION TP</label>
                </div>
            </div>
        </div>

        <div id="rejetBox" class="rejet-box">
            <div class="row">
                <label>Motif du rejet :</label>

                <div class="docs">
                    <label><input type="checkbox" name="motif_rejet[]" value="INSUFFISANCE DE PAIEMENT"> INSUFFISANCE DE PAIEMENT</label>
                    <label><input type="checkbox" name="motif_rejet[]" value="ABSENCE DU DOSSIER PHYSIQUE"> ABSENCE DU DOSSIER PHYSIQUE</label>
                    <label><input type="checkbox" name="motif_rejet[]" value="MANQUE DE PIECES JUSTIFICATIVES"> MANQUE DE PIECES JUSTIFICATIVES</label>
                    <label><input type="checkbox" name="motif_rejet[]" value="DECLARATIONS MANQUENTES"> DECLARATIONS MANQUENTES</label>
                </div>
            </div>

            <div class="row">
                <label>Date rejet :</label>
                <input type="date" name="date_rejet" value="{{ date('Y-m-d') }}">
            </div>

            <div class="row">
                <label>Remarques :</label>
                <textarea name="remarque" style="width:300px;height:60px;"></textarea>
            </div>
        </div>

        <div class="row">
            <label><input type="radio" name="action_finale" value="Suspendre"> Suspendre</label>
            <label><input type="radio" name="action_finale" value="Envoyer" checked> Envoyer</label>

            <select name="destination_finale" style="width:300px;">
                <option value="B.ORDRE">B.ORDRE</option>
                <option value="Gestionnaire">Gestionnaire</option>
                <option value="Chef Section">Chef Section</option>
            </select>

            <button type="submit" class="btn">Validation..</button>
        </div>

    </form>

</div>

<script>
function toggleDecision() {
    const decision = document.querySelector('input[name="decision"]:checked').value;

    document.getElementById('traiteBox').style.display =
        decision === 'Traité' ? 'block' : 'none';

    document.getElementById('rejetBox').style.display =
        decision === 'Rejeté' ? 'block' : 'none';
}
</script>

@endsection