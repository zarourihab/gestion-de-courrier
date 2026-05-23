@extends('layouts.app')

@section('content')

<div class="page-title">⚙️ Traitement du courrier</div>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

{{-- ── BARRE DE RECHERCHE ── --}}
<div class="search-bar" style="width:100%; box-sizing:border-box;">
    <form method="GET" action="{{ route('traitement.index') }}"
          style="display:flex; flex-wrap:wrap; gap:10px; align-items:center; width:100%;">
        <label>N°ordre / Année :</label>
        <input type="text" name="numero_ordre" value="{{ request('numero_ordre') }}"
               style="width:80px;" placeholder="N°">
        <span style="color:#888;">/</span>
        <input type="text" name="annee" value="{{ request('annee') }}"
               style="width:70px;" placeholder="Année">
        <label>Date réception du :</label>
        <input type="date" name="date_debut" value="{{ request('date_debut') }}">
        <label>Au :</label>
        <input type="date" name="date_fin" value="{{ request('date_fin') }}">
        <button type="submit" class="btn btn-primary">🔍 Chercher</button>
        <a href="{{ route('traitement.index') }}" class="btn">✕ Effacer</a>
    </form>
</div>

{{-- COURRIER NON TROUVÉ --}}
@if($notFound)
<div class="alert-error">
    ⚠️ Aucun courrier trouvé avec ce numéro / cette année. Vérifiez que le courrier a bien été réceptionné.
</div>
@endif

{{-- COURRIER TROUVÉ --}}
@if($courrier)

<div style="display:grid; grid-template-columns:1fr 1.6fr; gap:20px; width:100%;">

    {{-- ── IDENTIFICATION ── --}}
    <div class="card" style="align-self:start;">
        <h3 style="font-size:14px; color:#0277BD; margin-bottom:14px;
                   padding-bottom:8px; border-bottom:2px solid #E1F5FE;
                   display:flex; align-items:center; gap:8px;">
            📄 Identification du courrier
        </h3>
        <table class="tbl" style="font-size:13px;">
            <tr>
                <td style="font-weight:bold; color:#0277BD; width:45%; text-align:left; padding:6px 10px;">N°ordre / Année</td>
                <td style="text-align:left; padding:6px 10px;"><strong>{{ $courrier->numero_ordre }} / {{ $courrier->annee }}</strong></td>
            </tr>
            <tr>
                <td style="font-weight:bold; color:#0277BD; text-align:left; padding:6px 10px;">Nom ou RS</td>
                <td style="text-align:left; padding:6px 10px;">{{ $courrier->nom_prenom }}</td>
            </tr>
            <tr>
                <td style="font-weight:bold; color:#0277BD; text-align:left; padding:6px 10px;">Adresse</td>
                <td style="text-align:left; padding:6px 10px;">{{ $courrier->adresse ?: '—' }}</td>
            </tr>
            <tr>
                <td style="font-weight:bold; color:#0277BD; text-align:left; padding:6px 10px;">Type courrier</td>
                <td style="text-align:left; padding:6px 10px;">{{ $courrier->type_courrier }}</td>
            </tr>
            <tr>
                <td style="font-weight:bold; color:#0277BD; text-align:left; padding:6px 10px;">Années concernées</td>
                <td style="text-align:left; padding:6px 10px;">
                    @if($courrier->annees_concernees)
                        {{ implode(', ', (array)$courrier->annees_concernees) }}
                    @else
                        {{ $courrier->annee }}
                    @endif
                </td>
            </tr>
            <tr>
                <td style="font-weight:bold; color:#0277BD; text-align:left; padding:6px 10px;">Date réception</td>
                <td style="text-align:left; padding:6px 10px;">{{ $courrier->date_reception?->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td style="font-weight:bold; color:#0277BD; text-align:left; padding:6px 10px;">Statut actuel</td>
                <td style="text-align:left; padding:6px 10px;">
                    <span class="badge {{ $courrier->statusBadgeClass() }}">{{ $courrier->statusLabel() }}</span>
                </td>
            </tr>
        </table>
    </div>

    {{-- ── FORMULAIRE DE DÉCISION ── --}}
    <div class="card">
        <h3 style="font-size:14px; color:#0277BD; margin-bottom:14px;
                   padding-bottom:8px; border-bottom:2px solid #E1F5FE;
                   display:flex; align-items:center; gap:8px;">
            ⚙️ Décision de traitement
        </h3>

        <form method="POST" action="{{ route('traitement.store', $courrier->id) }}">
        @csrf

        {{-- DÉCISION --}}
        <div style="display:flex; gap:12px; margin-bottom:18px; align-items:center; flex-wrap:wrap;">
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;
                          padding:8px 16px; border:2px solid #dc3545; border-radius:5px;
                          background:#fff5f5; font-size:13px; font-weight:bold; color:#721c24;">
                <input type="radio" name="decision" value="rejete"
                       onchange="switchDecision()"
                       {{ old('decision') == 'rejete' ? 'checked' : '' }}>
                ❌ Rejet
            </label>
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;
                          padding:8px 16px; border:2px solid #28a745; border-radius:5px;
                          background:#f0fff4; font-size:13px; font-weight:bold; color:#155724;">
                <input type="radio" name="decision" value="traite"
                       onchange="switchDecision()"
                       {{ old('decision') == 'traite' ? 'checked' : '' }}>
                ✅ Traité
            </label>
            <button type="button" onclick="switchDecision()"
                    class="btn btn-primary" style="font-size:12px; padding:6px 16px;">
                Continuer
            </button>
        </div>

        {{-- SECTION REJET --}}
        <div id="sectionRejet" style="display:none;">
            <div style="margin-bottom:12px;">
                <label style="display:block; font-weight:bold; color:#0277BD;
                               font-size:12px; margin-bottom:6px;">Motif du rejet :</label>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:6px;
                            background:#fff5f5; padding:10px; border-radius:4px;
                            border:1px solid #f5c6cb;">
                    @foreach($motifsRejet as $motif)
                        <label style="display:flex; align-items:center; gap:6px;
                                      font-size:12px; cursor:pointer; font-weight:normal;">
                            <input type="checkbox" name="motifs_rejet[]" value="{{ $motif }}">
                            {{ $motif }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div style="margin-bottom:12px;">
                <label style="display:block; font-weight:bold; color:#0277BD;
                               font-size:12px; margin-bottom:4px;">Date rejet :</label>
                <input type="date" name="date_rejet" value="{{ date('Y-m-d') }}"
                       style="width:100%; height:34px; padding:4px 10px;
                              border:1px solid #B3E5FC; border-radius:4px;
                              font-size:13px; background:#F0F9FF;">
            </div>

            <div style="margin-bottom:12px;">
                <label style="display:block; font-weight:bold; color:#0277BD;
                               font-size:12px; margin-bottom:4px;">Remarques :</label>
                <div style="display:flex; gap:8px; align-items:flex-start;">
                    <textarea name="remarques_rejet" rows="3"
                              style="flex:1; padding:7px 10px; border:1px solid #B3E5FC;
                                     border-radius:4px; font-size:13px; resize:vertical;
                                     background:#F0F9FF;"></textarea>
                    <button type="button"
                            onclick="document.querySelector('[name=remarques_rejet]').value=''"
                            class="btn" style="font-size:12px; padding:6px 12px;">
                        Rétablir
                    </button>
                </div>
            </div>
        </div>

        {{-- SECTION TRAITÉ --}}
        <div id="sectionTraite" style="display:none;">
            <div style="margin-bottom:12px;">
                <label style="display:block; font-weight:bold; color:#0277BD;
                               font-size:12px; margin-bottom:4px;">Date de traitement :</label>
                <input type="date" name="date_traitement" value="{{ date('Y-m-d') }}"
                       style="width:100%; height:34px; padding:4px 10px;
                              border:1px solid #B3E5FC; border-radius:4px;
                              font-size:13px; background:#F0F9FF;">
            </div>
            <div style="margin-bottom:12px;">
                <label style="display:block; font-weight:bold; color:#0277BD;
                               font-size:12px; margin-bottom:4px;">Notes :</label>
                <textarea name="notes" rows="3" placeholder="Observations..."
                       style="width:100%; padding:7px 10px;
                              border:1px solid #B3E5FC; border-radius:4px;
                              font-size:13px; background:#F0F9FF; resize:vertical;"></textarea>
            </div>
            <div style="margin-bottom:12px;">
                <label style="display:block; font-weight:bold; color:#0277BD;
                               font-size:12px; margin-bottom:6px;">Documents livrés :</label>
                <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:6px;
                            background:#F0F9FF; padding:10px; border-radius:4px;
                            border:1px solid #B3E5FC;">
                    @foreach($docsLivres as $doc)
                        <label style="display:flex; align-items:center; gap:6px;
                                      font-size:12px; cursor:pointer; font-weight:normal;">
                            <input type="checkbox" name="documents_livres[]" value="{{ $doc }}"
                                {{ in_array($doc, ['Attestation','PPA']) ? 'checked' : '' }}>
                            {{ $doc }}
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- BAS : Suspendre / Envoyer + Destination --}}
        <div style="margin-top:18px; padding-top:14px; border-top:1px solid #E1F5FE;">
            <div style="display:flex; align-items:center; gap:16px; flex-wrap:wrap;">
                <label style="display:flex; align-items:center; gap:6px; cursor:pointer; font-size:13px; font-weight:bold; color:#0277BD;">
                    <input type="radio" name="action_finale" value="suspendre"> Suspendre
                </label>
                <label style="display:flex; align-items:center; gap:6px; cursor:pointer; font-size:13px; font-weight:bold; color:#0277BD;">
                    <input type="radio" name="action_finale" value="envoyer" checked> Envoyer
                </label>
                <select name="envoyer_a"
                        style="height:34px; padding:4px 10px; border:1px solid #B3E5FC;
                               border-radius:4px; font-size:13px; background:#F0F9FF; flex:1; min-width:180px;">
                    @foreach($destinations as $dest)
                        <option value="{{ $dest }}" {{ $courrier->destination === $dest ? 'selected' : '' }}>
                            {{ $dest }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex; gap:10px; margin-top:14px; justify-content:flex-end;">
                <a href="{{ route('traitement.index') }}" class="btn">✕ Annuler</a>
                <button type="submit" class="btn btn-success" style="font-size:13px; padding:8px 24px;">
                    ✓ Validation
                </button>
            </div>
        </div>

        </form>
    </div>

</div>

@endif

<script>
function switchDecision() {
    const dec = document.querySelector('input[name="decision"]:checked')?.value;
    document.getElementById('sectionRejet').style.display  = (dec === 'rejete') ? 'block' : 'none';
    document.getElementById('sectionTraite').style.display = (dec === 'traite') ? 'block' : 'none';
}
document.addEventListener('DOMContentLoaded', switchDecision);
</script>

@endsection
