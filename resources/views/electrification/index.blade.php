@extends('layouts.app')
@section('content')

<h1>Électrification</h1>

<a href="{{ route('electrification.create') }}">Ajouter une installation</a>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Site</th>
        <th>Type alimentation</th>
        <th>Puissance</th>
        <th>Statut</th>
        <th>Actions</th>
    </tr>

    @foreach($elect as $e)
    <tr>
        <td>{{ $e->id }}</td>
        <td>{{ $e->site->nom_site }}</td>
        <td>{{ $e->type_alimentation }}</td>
        <td>{{ $e->puissance }}</td>
        <td>{{ $e->statut }}</td>
        <td>
            <a href="{{ route('electrification.show', $e->id) }}">Voir</a> |
            <a href="{{ route('electrification.edit', $e->id) }}">Modifier</a> |
            <form action="{{ route('electrification.destroy', $e->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
