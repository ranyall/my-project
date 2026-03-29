
@extends('layouts.app')
@section('content')
<h1>Ajouter un contrat</h1>

<form action="{{ route('contrats.store') }}" method="POST">
    @csrf

    <label>Nom du contrat :</label>
    <input type="text" name="nom" required><br><br>

    <label>Fournisseur :</label>
    <input type="text" name="fournisseur"><br><br>

    <label>Date de signature :</label>
    <input type="date" name="date_signature"><br><br>

    <label>Date d'expiration :</label>
    <input type="date" name="date_expiration"><br><br>

    <label>Montant :</label>
    <input type="number" step="0.01" name="montant"><br><br>

    <label>Projet associé :</label>
    <select name="projet_id">
        @foreach($projets as $projet)
            <option value="{{ $projet->id }}">{{ $projet->nom_projet }}</option>
        @endforeach
    </select><br><br>

    <button type="submit">Enregistrer</button>
</form>

<a href="{{ route('contrats.index') }}">Retour</a>
@endsection
