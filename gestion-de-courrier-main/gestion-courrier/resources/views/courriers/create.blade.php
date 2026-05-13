@extends('layouts.app')

@section('content')

<style>
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.form-group { margin-bottom: 14px; }
.form-group label { display: block; font-size: 13px; font-weight: bold; color: #003366; margin-bottom: 5px; }
.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #c0d4e8;
    border-radius: 4px;
    font-size: 13px;
    background: #f8fbff;
    font-family: Arial, sans-serif;
}
.form-group input:focus, .form-group select:focus, .form-group textarea:focus {
    outline: none; border-color: #003366; background: white;
}
.form-group textarea { height: 70px; resize: vertical; }
.section-head {
    background: #003366; color: white; padding: 8px 14px;
    font-size: 13px; font-weight: bold; border-radius: 4px 4px 0 0; margin-top: 20px;
}
.section-body {
    background: white; border: 1px solid #c0d4e8; border-top: none;
    padding: 16px; border-radius: 0 0 4px 4px; margin-bottom: 4px;
}
.checkbox-group { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin-top: 6px; }
.checkbox-group label { display: flex; align-items: center; gap: 6px; font-weight: normal; font-size: 13px; color: #333; }
.error-msg { color: #c00; font-size: 12px; margin-top: 3px; }
</style>

<div class="page-title">✉ Enregistrement d'un courrier arrivé</div>

@if ($errors->any())
    <div class="alert-error">Veuillez corriger les erreurs ci-dessous.</div>
@endif

<form method="POST" action="{{ route('courriers.store') }}">
@csrf

<div class="section-head">1. Identité du contribuable</div>
<div class="section-body">
    <div class="form-grid">
        <div class="form-group">
            <label>Nom & Prénom / Raison Sociale *</label>
            <input type="text" name="nom_prenom" value="{{ old('nom_prenom') }}" required placeholder="NOM Prénom ou Raison Sociale">
            @error('nom_prenom') <div class="error-msg">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label>N° CIN</label>
            <input type="text" name="cin" value="{{ old('cin') }}" placeholder="AB123456">
        </div>
        <div class="form-group">
            <label>Adresse</label>
            <input type="text" name="adresse" value="{{ old('adresse') }}" placeholder="Adresse complète">
        </div>
        <div class="form-group">
            <label>Ville</label>
            <input type="text" name="ville" value="{{ old('ville') }}" placeholder="MARRAKECH">
        </div>
    </div>
</div>

<div class="section-head">2. Nature du courrier</div>
<div class="section-body">
    <div class="form-grid">
        <div class="form-group">
            <label>Type de courrier *</label>
            <select name="type_courrier" id="typeCourrier" required onchange="toggleAttestation()">
                <option value="">-- Sélectionner --</option>
                @foreach($typesCourrier as $t)
                    <option value="{{ $t }}" {{ old('type_courrier') == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
            @error('type_courrier') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="form-group" id="typeAttBox" style="display:none;">
            <label>Type d'attestation</label>
            <select name="type_attestation">
                <option value="">-- Type d'attestation --</option>
                @foreach($typesAttestation as $ta)
                    <option value="{{ $ta }}" {{ old('type_attestation') == $ta ? 'selected' : '' }}>{{ $ta }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Destination *</label>
            <select name="destination" required>
                <option value="">-- Destination --</option>
                @foreach($destinations as $d)
                    <option value="{{ $d }}" {{ old('destination') == $d ? 'selected' : '' }}>{{ $d }}</option>
                @endforeach
            </select>
            @error('destination') <div class="error-msg">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Objet du courrier</label>
            <input type="text" name="objet" value="{{ old('objet') }}" placeholder="Objet...">
        </div>

        <div class="form-group">
            <label>En réponse au (N° courrier)</label>
            <input type="text" name="reponse_au" value="{{ old('reponse_au') }}" placeholder="Référence">
        </div>
    </div>

    <div class="form-group">
        <label>Impôts concernés</label>
        <div class="checkbox-group">
            @foreach($impots as $imp)
                <label>
                    <input type="checkbox" name="impots_concernes[]" value="{{ $imp }}"
                        {{ in_array($imp, old('impots_concernes', [])) ? 'checked' : '' }}>
                    {{ $imp }}
                </label>
            @endforeach
        </div>
    </div>

    <div class="form-group">
        <label>Années concernées</label>
        <div class="checkbox-group">
            @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                <label>
                    <input type="checkbox" name="annees_concernees[]" value="{{ $y }}"
                        {{ in_array($y, old('annees_concernees', [])) ? 'checked' : '' }}>
                    {{ $y }}
                </label>
            @endfor
        </div>
    </div>

    <div class="form-group">
        <label>Remarques</label>
        <textarea name="remarque" placeholder="Remarques éventuelles...">{{ old('remarque') }}</textarea>
    </div>
</div>

<div style="display:flex; gap:12px; justify-content:flex-end; margin-top:16px;">
    <a href="{{ route('dashboard') }}" class="btn">Annuler</a>
    <button type="submit" class="btn btn-success" style="font-size:14px; padding:10px 30px;">
        ✓ Enregistrer le courrier
    </button>
</div>

</form>

<script>
function toggleAttestation() {
    const val = document.getElementById('typeCourrier').value;
    document.getElementById('typeAttBox').style.display = val === 'ATTESTATION' ? 'block' : 'none';
}
document.addEventListener('DOMContentLoaded', toggleAttestation);
</script>

@endsection
