    @extends('layouts.app')
    @section('content')<h1>Liste des projets</h1>

<a href="{{ route('projets.create') }}">Ajouter un projet</a>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nom du projet</th>
        <th>Site</th>
        <th>Statut</th>
        <th>Actions</th>
    </tr>

    @foreach($projets as $projet)
    <tr>
        <td>{{ $projet->id }}</td>
        <td>{{ $projet->nom_projet }}</td>
        <td>{{ $projet->site->nom_site }}</td>
        <td>{{ $projet->statut_projet }}</td>
        <td>
            <a href="{{ route('projets.show', $projet->id) }}">Voir</a> |
            <a href="{{ route('projets.edit', $projet->id) }}">Modifier</a> |
            <form action="{{ route('projets.destroy', $projet->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection