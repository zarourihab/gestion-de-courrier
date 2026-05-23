<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Reçu — N° {{ $courrier->numero_ordre }}/{{ $courrier->annee }}</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<style>
body {
    font-family: "Times New Roman", serif;
    font-size: 12px;
    margin: 0;
    background: #f5f5f5;
}

/* ─── Barre boutons ─────────────────────────────────────────── */
.action-bar {
    display: flex;
    gap: 12px;
    padding: 14px 24px;
    background: #0277BD;
    align-items: center;
}

.action-bar span {
    color: #B3E5FC;
    font-size: 13px;
    font-family: Arial, sans-serif;
    flex: 1;
}

.btn-pdf {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 9px 22px;
    background: #dc3545;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
    font-family: Arial, sans-serif;
    transition: background 0.2s;
}
.btn-pdf:hover { background: #b02a37; }

.btn-print {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 9px 22px;
    background: #28a745;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
    font-family: Arial, sans-serif;
    transition: background 0.2s;
}
.btn-print:hover { background: #1e7e34; }

.btn-back {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 9px 18px;
    background: rgba(255,255,255,0.15);
    color: white;
    border: 1px solid rgba(255,255,255,0.4);
    border-radius: 5px;
    font-size: 13px;
    cursor: pointer;
    font-family: Arial, sans-serif;
    text-decoration: none;
    transition: background 0.2s;
}
.btn-back:hover { background: rgba(255,255,255,0.25); }

/* ─── Spinner PDF ───────────────────────────────────────────── */
.pdf-spinner {
    display: none;
    align-items: center;
    gap: 8px;
    padding: 9px 22px;
    background: #6c757d;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 13px;
    font-family: Arial, sans-serif;
}

/* ─── Page reçu ─────────────────────────────────────────────── */
.page-wrap {
    padding: 20px;
    display: flex;
    justify-content: center;
}

.page {
    width: 800px;
    background: white;
    padding: 20px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.12);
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

.logo img { width: 70px; }

.center { text-align: center; }

.recu { min-height: 340px; }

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

td { border: 1px solid #777; padding: 4px; }

.label { width: 180px; font-weight: bold; }

.info { margin-top: 8px; line-height: 1.6; }

.signature { text-align: right; margin-top: 10px; }

.separator { border-top: 1px dashed black; margin: 20px 0; }

/* ─── Impression ────────────────────────────────────────────── */
@media print {
    .action-bar { display: none !important; }
    body { background: white; }
    .page-wrap { padding: 0; }
    .page { box-shadow: none; width: 100%; padding: 10px; }
    .recu { page-break-inside: avoid; }
}
</style>
</head>
<body>

<!-- ══ BARRE BOUTONS ══ -->
<div class="action-bar no-print">
    <a href="javascript:history.back()" class="btn-back">← Retour</a>
    <span>Reçu N° {{ $courrier->numero_ordre }}/{{ $courrier->annee }} — {{ $courrier->nom_prenom }}</span>

    <!-- Bouton PDF -->
    <button class="btn-pdf" id="btnPdf" onclick="savePDF()">
        📄 Enregistrer en PDF
    </button>
    <span class="pdf-spinner" id="pdfSpinner">
        ⏳ Génération du PDF…
    </span>

    <!-- Bouton Imprimer -->
    <button class="btn-print" onclick="window.print()">
        🖨️ Imprimer
    </button>
</div>

<!-- ══ CONTENU REÇU ══ -->
<div class="page-wrap">
<div class="page" id="recuContent">

@for($i = 0; $i < 2; $i++)

<div class="recu">

<!-- HEADER -->
<div class="header">
    <div class="logo">
        <img src="{{ asset('images/logo-left.png') }}">
        <br>Direction Régionale<br>des Impôts de Marrakech
    </div>

    <div class="center">
        <img src="{{ asset('images/logo-center.png') }}" width="65"><br>
        <strong>Royaume du Maroc</strong><br>
        Ministère de l'Économie et des Finances<br>
        Direction Générale des Impôts
    </div>

    <div class="logo">
        <img src="{{ asset('images/logo-right.png') }}">
        <br>Direction Générale<br>des Impôts
    </div>
</div>

<!-- BOX REÇU -->
<div class="recu-box">
    REÇU N° : {{ $courrier->numero_ordre }}/{{ $courrier->annee }}<br>
    DU {{ \Carbon\Carbon::parse($courrier->date_reception)->format('d/m/Y') }}
</div>

<!-- INFO COURRIER -->
<div class="info">
    Type de courrier : <strong>{{ strtoupper($courrier->type_courrier) }}</strong><br>
    @if($courrier->impots_concernes && count($courrier->impots_concernes))
        Impôts : <strong>{{ implode(', ', $courrier->impots_concernes) }}</strong><br>
    @endif
    @if($courrier->annees_concernees && count($courrier->annees_concernees))
        Années : <strong>{{ implode(', ', $courrier->annees_concernees) }}</strong><br>
    @endif
</div>

<!-- TABLE -->
<table>
    <tr>
        <td class="label">Identifiant</td>
        <td>{{ $courrier->identifiant ?: 'NI' }}</td>
    </tr>
    <tr>
        <td class="label">Nom & Prénom / RS</td>
        <td>{{ $courrier->nom_prenom }}</td>
    </tr>
    <tr>
        <td class="label">N° CIN</td>
        <td>{{ $courrier->cin ?: '—' }}</td>
    </tr>
    <tr>
        <td class="label">Adresse</td>
        <td>{{ $courrier->adresse ?: '—' }}</td>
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
    @if($courrier->objet)
        Objet : <strong>{{ $courrier->objet }}</strong><br>
    @endif
    Destination : <strong>{{ $courrier->destination }}</strong><br>
    Retrait dans : ☐ 24H &nbsp;&nbsp; ☐ 48H<br>
    Le reste à recouvrer :
</div>

<!-- SIGNATURE -->
<div class="signature">
    A MARRAKECH, le {{ \Carbon\Carbon::parse($courrier->date_reception)->format('d/m/Y') }}<br><br>
    <strong>Bureau d'Accueil</strong>
</div>

</div>{{-- fin .recu --}}

@if($i == 0)
    <div class="separator"></div>
@endif

@endfor

</div>{{-- fin .page --}}
</div>{{-- fin .page-wrap --}}

<script>
function savePDF() {
    const btn     = document.getElementById('btnPdf');
    const spinner = document.getElementById('pdfSpinner');

    // Afficher le spinner, cacher le bouton
    btn.style.display     = 'none';
    spinner.style.display = 'flex';

    const element = document.getElementById('recuContent');

    const options = {
        margin:      [8, 8, 8, 8],
        filename:    'recu-{{ $courrier->numero_ordre }}-{{ $courrier->annee }}-{{ Str::slug($courrier->nom_prenom) }}.pdf',
        image:       { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true, logging: false },
        jsPDF:       { unit: 'mm', format: 'a4', orientation: 'portrait' }
    };

    html2pdf()
        .set(options)
        .from(element)
        .save()
        .then(function() {
            // Remettre le bouton
            btn.style.display     = 'flex';
            spinner.style.display = 'none';
        });
}
</script>

</body>
</html>
