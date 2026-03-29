@extends('layouts.app')
@section('content')
<h1>Liste des contrats</h1>

<a href="{{ route('contrats.create') }}">Ajouter un contrat</a>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Fournisseur</th>
        <th>Projet</th>
        <th>Montant</th>
        <th>Actions</th>
    </tr>

    @foreach($contrats as $c)
    <tr>
        <td>{{ $c->id }}</td>
        <td>{{ $c->nom }}</td>
        <td>{{ $c->fournisseur }}</td>
        <td>{{ $c->projet->nom_projet }}</td>
        <td>{{ $c->montant }}</td>
        <td>
            <a href="{{ route('contrats.show', $c->id) }}">Voir</a> |
            <a href="{{ route('contrats.edit', $c->id) }}">Modifier</a> |
            <form action="{{ route('contrats.destroy', $c->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection