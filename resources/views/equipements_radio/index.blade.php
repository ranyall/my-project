@extends('layouts.app')
@section('content')

<h1>Équipements Radio</h1>

<a href="{{ route('equipements-radio.create') }}">Ajouter un équipement</a>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Site</th>
        <th>Technologie</th>
        <th>Type</th>
        <th>Statut</th>
        <th>Actions</th>
    </tr>

    @foreach($equipements as $eq)
    <tr>
        <td>{{ $eq->id }}</td>
        <td>{{ $eq->site->nom_site }}</td>
        <td>{{ $eq->technologie }}</td>
        <td>{{ $eq->type_equipement }}</td>
        <td>{{ $eq->statut }}</td>
        <td>
            <a href="{{ route('equipements-radio.show', $eq->id) }}">Voir</a> |
            <a href="{{ route('equipements-radio.edit', $eq->id) }}">Modifier</a> |
            <form action="{{ route('equipements-radio.destroy', $eq->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection