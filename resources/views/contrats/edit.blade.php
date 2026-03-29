@extends('layouts.app')
@section('content')
<h1>Modifier un contrat</h1>

<form action="{{ route('contrats.update', $contrat->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nom du contrat :</label>
    <input type="text" name="nom" value="{{ $contrat->nom }}" required><br><br>

    <label>Fournisseur :</label>
    <input type="text" name="fournisseur" value="{{ $contrat->fournisseur }}"><br><br>

    <label>Date de signature :</label>
    <input type="date" name="date_signature" value="{{ $contrat->date_signature }}"><br><br>

    <label>Date d'expiration :</label>
    <input type="date" name="date_expiration" value="{{ $contrat->date_expiration }}"><br><br>

    <label>Montant :</label>
    <input type="number" step="0.01" name="montant" value="{{ $contrat->montant }}"><br><br>

    <label>Projet associé :</label>
    <select name="projet_id">
        @foreach($projets as $projet)
            <option value="{{ $projet->id }}" {{ $projet->id == $contrat->projet_id ? 'selected' : '' }}>
                {{ $projet->nom_projet }}
            </option>
        @endforeach
    </select><br><br>

    <button type="submit">Mettre à jour</button>
</form>

<a href="{{ route('contrats.index') }}">Retour</a>
@endsection