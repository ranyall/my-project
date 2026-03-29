@extends('layouts.app')
@section('content')

<h1>Ajouter un site</h1>

<form action="{{ route('sites.store') }}" method="POST">
    @csrf

    <label>Nom du site :</label>
    <input type="text" name="nom_site" required><br><br>

    <label>Adresse :</label>
    <input type="text" name="adresse"><br><br>

    <label>Latitude :</label>
    <input type="text" name="latitude"><br><br>

    <label>Longitude :</label>
    <input type="text" name="longitude"><br><br>

    <label>Type de zone :</label>
    <input type="text" name="type_zone"><br><br>

    <label>Statut du site :</label>
    <input type="text" name="statut_site"><br><br>

    <button type="submit">Enregistrer</button>
</form>

<a href="{{ route('sites.index') }}">Retour</a>
@endsection