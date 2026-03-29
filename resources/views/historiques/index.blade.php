    @extends('layouts.app')
    @section('content')

<h1>Historique des actions</h1>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Utilisateur</th>
        <th>Table concernée</th>
        <th>ID enregistrement</th>
        <th>Action</th>
        <th>Date</th>
        <th>Détails</th>
    </tr>

    @foreach($historiques as $h)
    <tr>
        <td>{{ $h->id }}</td>
        <td>{{ $h->user->name }}</td>
        <td>{{ $h->table_concernee }}</td>
        <td>{{ $h->id_enregistrement }}</td>
        <td>{{ $h->action }}</td>
        <td>{{ $h->created_at }}</td>
        <td>
            <a href="{{ route('historiques.show', $h->id) }}">Voir</a>
        </td>
    </tr>
    @endforeach
</table>
@endsection