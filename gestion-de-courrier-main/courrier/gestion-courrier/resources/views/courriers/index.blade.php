@extends('layout')

@section('content')

<h2>Liste des courriers</h2>

<a class="btn" href="/courriers/create">Ajouter courrier</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>N°</th>
        <th>Année</th>
        <th>Nom</th>
        <th>CIN</th>
        <th>Destination</th>
        <th>Type</th>
        <th>Statut</th>
        <th>Actions</th>
    </tr>

    @foreach($courriers as $c)
    <tr>
        <td>{{ $c->numero_ordre }}</td>
        <td>{{ $c->annee }}</td>
        <td>{{ $c->nom_prenom }}</td>
        <td>{{ $c->cin }}</td>
        <td>{{ $c->destination }}</td>
        <td>{{ $c->type_courrier }}</td>
        <td><b>{{ $c->status }}</b></td>

        <td>

            <!-- actions générales -->
            <a href="/courriers/{{ $c->id }}/recu-impression">Reçu</a> |
            <a href="/courriers/{{ $c->id }}/recu">Recevoir</a> |

            <!-- workflow حسب role -->
            @if($c->destination == 'Chef subdivision')
                <a href="/courriers/{{ $c->id }}/valider">Valider</a> |
            @endif

            @if($c->destination == 'Chef service')
                <a href="/courriers/{{ $c->id }}/reaffectation">Réaffecter</a> |
            @endif

            @if($c->destination == 'Chef section')
                <a href="/courriers/{{ $c->id }}/traitement">Traiter</a> |
            @endif

            @if($c->destination == 'Gestionnaire')
                <a href="/courriers/{{ $c->id }}/cloturer">Clôturer</a> |
            @endif

            <!-- باقي actions -->
            <a href="/courriers/{{ $c->id }}/retrait">Retrait</a> |
            <a href="/courriers/{{ $c->id }}/suivi">Suivi</a>

        </td>
    </tr>
    @endforeach

</table>

@endsection