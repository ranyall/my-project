@extends('layouts.app')
@section('content')

<h1>Modifier le site</h1>

<form action="{{ route('sites.update', $site->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nom du site :</label>
    <input type="text" name="nom_site" value="{{ $site->nom_site }}" required><br><br>

    <label>Adresse :</label>
    <input type="text" name="adresse" value="{{ $site->adresse }}"><br><br>

    <label>Latitude :</label>
    <input type="text" name="latitude" value="{{ $site->latitude }}"><br><br>

    <label>Longitude :</label>
    <input type="text" name="longitude" value="{{ $site->longitude }}"><br><br>

    <label>Type de zone :</label>
    <input type="text" name="type_zone" value="{{ $site->type_zone }}"><br><br>

    <label>Statut du site :</label>
    <input type="text" name="statut_site" value="{{ $site->statut_site }}"><br><br>

    <button type="submit">Mettre à jour</button>
</form>

<a href="{{ route('sites.index') }}">Retour</a>
@endsection