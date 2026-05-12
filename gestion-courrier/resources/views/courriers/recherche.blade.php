@extends('layout')

@section('content')

<h2>Recherche courrier</h2>

<form method="GET" action="/courriers/recherche" style="background:white; padding:20px; border-radius:10px; margin-bottom:20px;">
    <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:15px;">
        <div>
            <label>Nom / Prénom</label><br>
            <input type="text" name="nom_prenom" value="{{ request('nom_prenom') }}" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
        </div>
        <div>
            <label>N° CIN</label><br>
            <input type="text" name="cin" value="{{ request('cin') }}" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
        </div>
        <div>
            <label>N° Ordre</label><br>
            <input type="text" name="numero_ordre" value="{{ request('numero_ordre') }}" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
        </div>
        <div>
            <label>Statut</label><br>
            <select name="status" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                <option value="">-- Tous --</option>
                <option value="en_attente"  {{ request('status')=='en_attente'  ? 'selected':'' }}>En attente</option>
                <option value="reçu"        {{ request('status')=='reçu'        ? 'selected':'' }}>Reçu</option>
                <option value="validé"      {{ request('status')=='validé'      ? 'selected':'' }}>Validé</option>
                <option value="réaffecté"   {{ request('status')=='réaffecté'   ? 'selected':'' }}>Réaffecté</option>
                <option value="traité"      {{ request('status')=='traité'      ? 'selected':'' }}>Traité</option>
                <option value="retiré"      {{ request('status')=='retiré'      ? 'selected':'' }}>Retiré</option>
                <option value="clôturé"     {{ request('status')=='clôturé'     ? 'selected':'' }}>Clôturé</option>
            </select>
        </div>
        <div>
            <label>Type courrier</label><br>
            <select name="type_courrier" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:6px;">
                <option value="">-- Tous --</option>
                <option value="ATTESTATION" {{ request('type_courrier')=='ATTESTATION' ? 'selected':'' }}>Attestation</option>
                <option value="RÉCLAMATION" {{ request('type_courrier')=='RÉCLAMATION' ? 'selected':'' }}>Réclamation</option>
                <option value="DEMANDE"     {{ request('type_courrier')=='DEMANDE'     ? 'selected':'' }}>Demande</option>
            </select>
        </div>
    </div>
    <br>
    <button type="submit" class="btn">🔍 Rechercher</button>
    <a href="/courriers/recherche" class="btn btn-secondary">Réinitialiser</a>
</form>

<table border="1" cellpadding="10" style="width:100%; border-collapse:collapse;">
    <tr style="background:#dbeafe;">
        <th>N°</th>
        <th>Année</th>
        <th>Nom</th>
        <th>CIN</th>
        <th>Type</th>
        <th>Statut</th>
        <th>Actions</th>
    </tr>

    @forelse($courriers as $c)
    <tr>
        <td>{{ $c->numero_ordre }}</td>
        <td>{{ $c->annee }}</td>
        <td>{{ $c->nom_prenom }}</td>
        <td>{{ $c->cin }}</td>
        <td>{{ $c->type_courrier }}</td>
        <td><b>{{ $c->status }}</b></td>
        <td>
            <a href="/courriers/{{ $c->id }}/recu-impression">Reçu</a> |
            <a href="/courriers/{{ $c->id }}/suivi">Suivi</a>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="7" style="text-align:center; color:#888;">Aucun résultat trouvé.</td>
    </tr>
    @endforelse
</table>

<br>
{{ $courriers->appends(request()->query())->links() }}

@endsection