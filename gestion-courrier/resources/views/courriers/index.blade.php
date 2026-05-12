@extends('layout')

@section('content')

<h2>Liste des courriers</h2>

<a class="btn" href="/courriers/create">+ Ajouter courrier</a>
<br><br>

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

<table border="1" cellpadding="10" style="width:100%; border-collapse:collapse;">
    <tr style="background:#dbeafe;">
        <th>N°</th>
        <th>Année</th>
        <th>Nom</th>
        <th>CIN</th>
        <th>Destination</th>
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
        <td>{{ $c->destination }}</td>
        <td>{{ $c->type_courrier }}</td>
        <td><b>{{ $c->status }}</b></td>
        <td>
            <a href="/courriers/{{ $c->id }}/recu-impression">Reçu</a> |
            <a href="/courriers/{{ $c->id }}/suivi">Suivi</a> |
            <a href="/courriers/{{ $c->id }}/retrait">Retrait</a>

            @if($c->destination == 'Chef subdivision')
                | <a href="/courriers/{{ $c->id }}/valider">Valider</a>
            @endif

            @if($c->destination == 'Chef service')
                | <a href="/courriers/{{ $c->id }}/reaffectation">Réaffecter</a>
            @endif

            @if($c->destination == 'Chef section')
                | <a href="/courriers/{{ $c->id }}/traitement">Traiter</a>
            @endif

            @if($c->destination == 'Gestionnaire')
                | <a href="/courriers/{{ $c->id }}/cloturer">Clôturer</a>
            @endif
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="8" style="text-align:center; color:#888;">Aucun courrier trouvé.</td>
    </tr>
    @endforelse
</table>

<br>
{{ $courriers->links() }}

@endsection