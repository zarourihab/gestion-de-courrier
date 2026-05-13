@extends('layouts.app')

@section('content')

<style>
.trt-page { max-width: 900px; }
.trt-search { display:flex; flex-wrap:wrap; gap:8px; align-items:center; margin-bottom:20px; font-size:13px; font-family:"Times New Roman",serif; }
.trt-search label { font-weight:bold; }
.trt-search input { height:26px; padding:2px 6px; border:1px solid #aaa; font-size:13px; }
.trt-search button, .trt-search a {
    padding:4px 16px; border:1px solid #777; background:#e0e0e0; cursor:pointer;
    font-size:13px; text-decoration:none; color:black; font-family:"Times New Roman",serif;
}
.trt-search button:hover, .trt-search a:hover { background:#ccc; }

.id-box {
    background:#E1F5FE;
    border:1px solid #B3E5FC;
    padding:12px 16px;
    margin-bottom:16px;
    font-size:13px;
    font-family:"Times New Roman",serif;
}
.id-box table { border-collapse:collapse; width:100%; }
.id-box td { padding:3px 8px; }
.id-box td:first-child { font-weight:bold; width:160px; }

.trt-form { font-family:"Times New Roman",serif; font-size:13px; }
.trt-row { margin:8px 0; display:flex; align-items:flex-start; gap:10px; }
.trt-row label { font-weight:bold; min-width:140px; padding-top:2px; }

.motif-grid {
    display:grid; grid-template-columns:1fr 1fr;
    gap:4px; background:#E1F5FE; padding:8px;
    border:1px solid #B3E5FC;
}
.motif-grid label { display:flex; align-items:center; gap:6px; font-weight:normal; cursor:pointer; }

.trt-bottom {
    margin-top:20px;
    display:flex;
    align-items:center;
    gap:12px;
    flex-wrap:wrap;
}
.btn-validation {
    padding:5px 20px; border:1px solid #555; background:#BAE6FD;
    font-size:13px; font-family:"Times New Roman",serif; cursor:pointer;
    font-weight:bold;
}
.btn-validation:hover { background:#7EC8E3; }

.not-found-box {
    background:#fef3cd; border:1px solid #ffc107;
    padding:12px 16px; font-size:13px; border-radius:4px; margin-bottom:16px;
}

.docs-grid {
    display:grid; grid-template-columns:repeat(3,1fr);
    gap:4px; background:#E1F5FE; padding:8px; border:1px solid #B3E5FC;
}
.docs-grid label { display:flex; align-items:center; gap:6px; font-weight:normal; cursor:pointer; font-size:12px; }
</style>

<p style="font-weight:bold; font-family:'Times New Roman',serif; font-size:15px; margin-bottom:16px;">
    Chercher un courrier reçu.. - Traitement -
</p>

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

{{-- BARRE DE RECHERCHE --}}
<form method="GET" action="{{ route('traitement.index') }}" class="trt-search">
    <label>N°ordre/Année :</label>
    <input type="text" name="numero_ordre" value="{{ request('numero_ordre') }}" style="width:80px;" placeholder="N°">
    /
    <input type="text" name="annee" value="{{ request('annee') }}" style="width:70px;" placeholder="Année">

    <label>Date réception du :</label>
    <input type="date" name="date_debut" value="{{ request('date_debut') }}">
    <label>Au :</label>
    <input type="date" name="date_fin" value="{{ request('date_fin') }}">

    <button type="submit">Chercher..</button>
    <a href="{{ route('traitement.index') }}">Effacer</a>
</form>

{{-- COURRIER NON TROUVÉ --}}
@if($notFound)
<div class="not-found-box">
    ⚠️ Aucun courrier trouvé avec ce numéro / cette année. Vérifiez que le courrier a bien été réceptionné.
</div>
@endif

{{-- COURRIER TROUVÉ --}}
@if($courrier)

{{-- IDENTIFICATION --}}
<div class="id-box">
    <strong>Identification :</strong>
    <table>
        <tr>
            <td>N°ordre/année</td>
            <td><strong>{{ $courrier->numero_ordre }}/{{ $courrier->annee }}</strong></td>
        </tr>
        <tr>
            <td>Nom ou RS</td>
            <td>{{ $courrier->nom_prenom }}</td>
        </tr>
        <tr>
            <td>Adresse</td>
            <td>{{ $courrier->adresse ?: '—' }}</td>
        </tr>
        <tr>
            <td>Type courrier</td>
            <td>{{ $courrier->type_courrier }}</td>
        </tr>
        <tr>
            <td>Années</td>
            <td>
                @if($courrier->annees_concernees)
                    {{ implode(' ', (array)$courrier->annees_concernees) }}
                @else
                    {{ $courrier->annee }}
                @endif
            </td>
        </tr>
        <tr>
            <td>Date réception</td>
            <td>{{ $courrier->date_reception?->format('d/m/Y') }}</td>
        </tr>
    </table>
</div>

{{-- FORMULAIRE TRAITEMENT --}}
<form method="POST" action="{{ route('traitement.store', $courrier->id) }}" class="trt-form">
@csrf

{{-- DÉCISION --}}
<div class="trt-row" style="margin-bottom:12px;">
    <label style="min-width:0; padding-top:4px;">Décision :</label>
    <div style="display:flex; gap:24px; align-items:center;">
        <label style="font-weight:normal; cursor:pointer; display:flex; align-items:center; gap:6px;">
            <input type="radio" name="decision" value="rejete" onchange="switchDecision()" {{ old('decision','rejete')=='rejete'?'checked':'' }}>
            <span style="color:#c00; font-weight:bold;">Rejet</span>
        </label>
        <label style="font-weight:normal; cursor:pointer; display:flex; align-items:center; gap:6px;">
            <input type="radio" name="decision" value="traite" onchange="switchDecision()" {{ old('decision')=='traite'?'checked':'' }}>
            <span style="color:#155724; font-weight:bold;">Traité</span>
        </label>
        <button type="button" onclick="switchDecision()" style="padding:3px 14px; border:1px solid #777; background:#ddd; font-size:12px; cursor:pointer;">Continuer</button>
    </div>
</div>

{{-- SECTION REJET --}}
<div id="sectionRejet">
    <div class="trt-row">
        <label>Motif du rejet :</label>
        <div class="motif-grid" style="flex:1;">
            @foreach($motifsRejet as $motif)
                <label>
                    <input type="checkbox" name="motifs_rejet[]" value="{{ $motif }}">
                    {{ $motif }}
                </label>
            @endforeach
        </div>
    </div>

    <div class="trt-row" style="margin-top:10px;">
        <label>Date rejet :</label>
        <input type="date" name="date_rejet" value="{{ date('Y-m-d') }}" style="height:26px; padding:2px 6px; border:1px solid #aaa;">
    </div>

    <div class="trt-row" style="margin-top:8px; align-items:flex-start;">
        <label style="padding-top:4px;">Remarques :</label>
        <div style="display:flex; gap:8px; align-items:flex-start;">
            <textarea name="remarques_rejet" rows="3"
                style="width:280px; border:1px solid #aaa; font-size:13px; font-family:'Times New Roman',serif; padding:4px;"></textarea>
            <button type="button" onclick="document.querySelector('[name=remarques_rejet]').value=''"
                style="padding:4px 12px; border:1px solid #777; background:#ddd; font-size:12px; cursor:pointer;">Rétablir</button>
        </div>
    </div>
</div>

{{-- SECTION TRAITÉ --}}
<div id="sectionTraite" style="display:none;">
    <div class="trt-row">
        <label>Date traitement :</label>
        <input type="date" name="date_traitement" value="{{ date('Y-m-d') }}" style="height:26px; padding:2px 6px; border:1px solid #aaa;">
    </div>
    <div class="trt-row">
        <label>Notes :</label>
        <input type="text" name="notes" style="width:300px; height:26px; padding:2px 6px; border:1px solid #aaa;" placeholder="Observations...">
    </div>
    <div class="trt-row" style="align-items:flex-start;">
        <label style="padding-top:4px;">Documents livrés :</label>
        <div class="docs-grid" style="flex:1;">
            @foreach($docsLivres as $doc)
                <label>
                    <input type="checkbox" name="documents_livres[]" value="{{ $doc }}"
                        {{ in_array($doc, ['Attestation','PPA']) ? 'checked' : '' }}>
                    {{ $doc }}
                </label>
            @endforeach
        </div>
    </div>
</div>

{{-- BAS DE PAGE : Suspendre / Envoyer / Validation --}}
<div class="trt-bottom">
    <label style="display:flex; align-items:center; gap:5px; cursor:pointer;">
        <input type="radio" name="action_finale" value="suspendre"> Suspendre
    </label>
    <label style="display:flex; align-items:center; gap:5px; cursor:pointer;">
        <input type="radio" name="action_finale" value="envoyer" checked> Envoyer
    </label>

    <select name="envoyer_a"
        style="height:28px; padding:2px 8px; border:1px solid #aaa; font-size:13px; min-width:220px;">
        @foreach($destinations as $dest)
            <option value="{{ $dest }}" {{ $courrier->destination === $dest ? 'selected' : '' }}>
                {{ $dest }}
            </option>
        @endforeach
    </select>

    <button type="submit" class="btn-validation">Validation..</button>
    <a href="{{ route('traitement.index') }}" style="padding:5px 16px; border:1px solid #777; background:#ddd; text-decoration:none; color:black; font-size:13px;">Annuler</a>
</div>

</form>

@endif

<script>
function switchDecision() {
    const dec = document.querySelector('input[name="decision"]:checked')?.value;
    document.getElementById('sectionRejet').style.display  = (dec === 'rejete' || !dec) ? 'block' : 'none';
    document.getElementById('sectionTraite').style.display = dec === 'traite' ? 'block' : 'none';
}
document.addEventListener('DOMContentLoaded', switchDecision);
</script>

@endsection
