@extends('layouts.app')
@section('content')

<h1>Ajouter un équipement radio</h1>

<form action="{{ route('equipements-radio.store') }}" method="POST">
    @csrf

    <label>Site :</label>
    <select name="site_id">
        @foreach($sites as $site)
            <option value="{{ $site->id }}">{{ $site->nom_site }}</option>
        @endforeach
    </select><br><br>

    <label>Technologie :</label>
    <input type="text" name="technologie"><br><br>

    <label>Type équipement :</label>
    <input type="text" name="type_equipement"><br><br>

    <label>Fournisseur :</label>
    <input type="text" name="fournisseur"><br><br>

    <label>Modèle :</label>
    <input type="text" name="modele"><br><br>

    <label>Date installation :</label>
    <input type="date" name="date_installation"><br><br>

    <label>Statut :</label>
    <input type="text" name="statut"><br><br>

    <button type="submit">Enregistrer</button>
</form>

<a href="{{ route('equipements-radio.index') }}">Retour</a>
@endsection