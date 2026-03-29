@extends('layouts.app')
@section('content')

<h1>Ajouter un travail de Génie Civil</h1>

<form action="{{ route('genie-civil.store') }}" method="POST">
    @csrf

    <label>Site :</label>
    <select name="site_id">
        @foreach($sites as $site)
            <option value="{{ $site->id }}">{{ $site->nom_site }}</option>
        @endforeach
    </select><br><br>

    <label>Type travaux :</label>
    <input type="text" name="type_travaux"><br><br>

    <label>Date début :</label>
    <input type="date" name="date_debut"><br><br>

    <label>Date fin :</label>
    <input type="date" name="date_fin"><br><br>

    <label>Responsable :</label>
    <input type="text" name="responsable"><br><br>

    <label>Statut :</label>
    <input type="text" name="statut"><br><br>

    <label>Remarques :</label>
    <textarea name="remarques"></textarea><br><br>

    <button type="submit">Enregistrer</button>
</form>

<a href="{{ route('genie-civil.index') }}">Retour</a>
@endsection