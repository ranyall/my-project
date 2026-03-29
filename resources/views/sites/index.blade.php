@extends('layouts.app')
@section('content')

<h1>Liste des sites</h1>

<a href="{{ route('sites.create') }}">Ajouter un site</a>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nom du site</th>
        <th>Adresse</th>
        <th>Actions</th>
    </tr>

    @foreach($sites as $site)
    <tr>
        <td>{{ $site->id }}</td>
        <td>{{ $site->nom_site }}</td>
        <td>{{ $site->adresse }}</td>
        <td>
            <a href="{{ route('sites.show', $site->id) }}">Voir</a> |
            <a href="{{ route('sites.edit', $site->id) }}">Modifier</a> |
            <form action="{{ route('sites.destroy', $site->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection