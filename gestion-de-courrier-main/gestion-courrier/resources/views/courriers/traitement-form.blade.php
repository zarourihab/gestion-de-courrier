@extends('layouts.app')

@section('content')

<div class="page-title">📋 Traitement du courrier N° {{ $courrier->numero_ordre }}/{{ $courrier->annee }}</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert-error">{{ session('error') }}</div>
@endif

<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px;">

    <!-- INFOS COURRIER -->
    <div class="card">
        <h3 style="color:#003366; font-size:14px; margin-bottom:14px; padding-bottom:8px; border-bottom:2px solid #e0eeff;">
            📄 Informations du courrier
        </h3>
        <table style="width:100%; font-size:13px; border-collapse:collapse;">
            <tr>
                <td style="padding:5px 8px; font-weight:bold; color:#555; width:45%;">N° ordre / Année :</td>
                <td style="padding:5px 8px;"><strong>{{ $courrier->numero_ordre }} / {{ $courrier->annee }}</strong></td>
            </tr>
            <tr style="background:#f5f9ff;">
                <td style="padding:5px 8px; font-weight:bold; color:#555;">Nom / RS :</td>
                <td style="padding:5px 8px;">{{ $courrier->nom_prenom }}</td>
            </tr>
            <tr>
                <td style="padding:5px 8px; font-weight:bold; color:#555;">CIN :</td>
                <td style="padding:5px 8px;">{{ $courrier->cin ?: '—' }}</td>
            </tr>
            <tr style="background:#f5f9ff;">
                <td style="padding:5px 8px; font-weight:bold; color:#555;">Adresse :</td>
                <td style="padding:5px 8px;">{{ $courrier->adresse ?: '—' }}</td>
            </tr>
            <tr>
                <td style="padding:5px 8px; font-weight:bold; color:#555;">Type courrier :</td>
                <td style="padding:5px 8px;">{{ $courrier->type_courrier }}</td>
            </tr>
            <tr style="background:#f5f9ff;">
                <td style="padding:5px 8px; font-weight:bold; color:#555;">Date réception :</td>
                <td style="padding:5px 8px;">{{ $courrier->date_reception?->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td style="padding:5px 8px; font-weight:bold; color:#555;">Impôts concernés :</td>
                <td style="padding:5px 8px;">
                    {{ is_array($courrier->impots_concernes) ? implode(', ', $courrier->impots_concernes) : ($courrier->impots_concernes ?: '—') }}
                </td>
            </tr>
            <tr style="background:#f5f9ff;">
                <td style="padding:5px 8px; font-weight:bold; color:#555;">Statut actuel :</td>
                <td style="padding:5px 8px;">
                    <span class="badge {{ $courrier->statusBadgeClass() }}">{{ $courrier->statusLabel() }}</span>
                </td>
            </tr>
        </table>
    </div>

    <!-- FORMULAIRE DE TRAITEMENT -->
    <div class="card">
        <h3 style="color:#003366; font-size:14px; margin-bottom:14px; padding-bottom:8px; border-bottom:2px solid #e0eeff;">
            ⚙️ Décision de traitement
        </h3>

        <form method="POST" action="{{ route('traitement.store', $courrier->id) }}">
        @csrf

        <!-- DÉCISION -->
        <div style="margin-bottom:16px; display:flex; gap:20px;">
            <label style="display:flex; align-items:center; gap:8px; font-size:14px; cursor:pointer; padding:8px 16px; border:2px solid #28a745; border-radius:4px; background:#f0fff4;">
                <input type="radio" name="decision" value="traite" checked onchange="toggleDecision()">
                <span style="color:#155724; font-weight:bold;">✅ Traité</span>
            </label>
            <label style="display:flex; align-items:center; gap:8px; font-size:14px; cursor:pointer; padding:8px 16px; border:2px solid #dc3545; border-radius:4px; background:#fff5f5;">
                <input type="radio" name="decision" value="rejete" onchange="toggleDecision()">
                <span style="color:#721c24; font-weight:bold;">❌ Rejeté</span>
            </label>
        </div>

        <!-- SECTION TRAITÉ -->
        <div id="traiteSection">
            <div style="margin-bottom:12px;">
                <label style="display:block; font-weight:bold; color:#003366; font-size:12px; margin-bottom:4px;">Date de traitement :</label>
                <input type="date" name="date_traitement" value="{{ date('Y-m-d') }}"
                    style="width:100%; padding:7px 10px; border:1px solid #c0d4e8; border-radius:4px; font-size:13px;">
            </div>
            <div style="margin-bottom:12px;">
                <label style="display:block; font-weight:bold; color:#003366; font-size:12px; margin-bottom:4px;">Notes :</label>
                <input type="text" name="notes" placeholder="Observations..."
                    style="width:100%; padding:7px 10px; border:1px solid #c0d4e8; border-radius:4px; font-size:13px;">
            </div>
            <div style="margin-bottom:12px;">
                <label style="display:block; font-weight:bold; color:#003366; font-size:12px; margin-bottom:6px;">Documents livrés :</label>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:6px; background:#f0f7ff; padding:10px; border-radius:4px; border:1px solid #c0d4e8;">
                    @foreach($docsLivres as $doc)
                        <label style="display:flex; align-items:center; gap:6px; font-size:12px; cursor:pointer;">
                            <input type="checkbox" name="documents_livres[]" value="{{ $doc }}"
                                {{ in_array($doc, ['Attestation', 'PPA']) ? 'checked' : '' }}>
                            {{ $doc }}
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- SECTION REJETÉ -->
        <div id="rejetSection" style="display:none;">
            <div style="margin-bottom:12px;">
                <label style="display:block; font-weight:bold; color:#003366; font-size:12px; margin-bottom:6px;">Motif(s) du rejet :</label>
                <div style="background:#fff5f5; padding:10px; border-radius:4px; border:1px solid #f0c0c0;">
                    @foreach($motifsRejet as $motif)
                        <label style="display:flex; align-items:center; gap:6px; font-size:12px; margin-bottom:6px; cursor:pointer;">
                            <input type="checkbox" name="motifs_rejet[]" value="{{ $motif }}">
                            {{ $motif }}
                        </label>
                    @endforeach
                </div>
            </div>
            <div style="margin-bottom:12px;">
                <label style="display:block; font-weight:bold; color:#003366; font-size:12px; margin-bottom:4px;">Date du rejet :</label>
                <input type="date" name="date_rejet" value="{{ date('Y-m-d') }}"
                    style="width:100%; padding:7px 10px; border:1px solid #c0d4e8; border-radius:4px; font-size:13px;">
            </div>
            <div style="margin-bottom:12px;">
                <label style="display:block; font-weight:bold; color:#003366; font-size:12px; margin-bottom:4px;">Remarques :</label>
                <textarea name="remarques_rejet" rows="3" placeholder="Détails du rejet..."
                    style="width:100%; padding:7px 10px; border:1px solid #c0d4e8; border-radius:4px; font-size:13px; resize:vertical;"></textarea>
            </div>
        </div>

        <!-- DESTINATION -->
        <div style="margin-bottom:16px;">
            <label style="display:block; font-weight:bold; color:#003366; font-size:12px; margin-bottom:4px;">Envoyer vers :</label>
            <select name="envoyer_a" style="width:100%; padding:7px 10px; border:1px solid #c0d4e8; border-radius:4px; font-size:13px;">
                @foreach($destinations as $dest)
                    <option value="{{ $dest }}" {{ $courrier->destination === $dest ? 'selected' : '' }}>{{ $dest }}</option>
                @endforeach
            </select>
        </div>

        <!-- BOUTONS -->
        <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:20px;">
            <a href="{{ route('traitement.index') }}" class="btn">✕ Annuler</a>
            <button type="submit" class="btn btn-success" style="font-size:14px; padding:10px 24px;">
                ✓ Valider le traitement
            </button>
        </div>

        </form>
    </div>
</div>

<script>
function toggleDecision() {
    const val = document.querySelector('input[name="decision"]:checked').value;
    document.getElementById('traiteSection').style.display = val === 'traite' ? 'block' : 'none';
    document.getElementById('rejetSection').style.display  = val === 'rejete' ? 'block' : 'none';
}
</script>

@endsection
