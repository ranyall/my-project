@extends('layouts.app')
@section('content')

<h1>Travaux de Génie Civil</h1>

<a href="{{ route('genie-civil.create') }}">Ajouter un travail</a>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Site</th>
        <th>Type travaux</th>
        <th>Statut</th>
        <th>Actions</th>
    </tr>

    @foreach($genie as $g)
    <tr>
        <td>{{ $g->id }}</td>
        <td>{{ $g->site->nom_site }}</td>
        <td>{{ $g->type_travaux }}</td>
        <td>{{ $g->statut }}</td>
        <td>
            <a href="{{ route('genie-civil.show', $g->id) }}">Voir</a> |
            <a href="{{ route('genie-civil.edit', $g->id) }}">Modifier</a> |
            <form action="{{ route('genie-civil.destroy', $g->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection