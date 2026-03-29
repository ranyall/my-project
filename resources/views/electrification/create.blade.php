@extends('layouts.app')
@section('content')

<h1>Ajouter une installation électrique</h1>

<form action="{{ route('electrification.store') }}" method="POST">
    @csrf

    <label>Site :</label>
    <select name="site_id">
        @foreach($sites as $site)
            <option value="{{ $site->id }}">{{ $site->nom_site }}</option>
        @endforeach
    </select><br><br>

    <label>Type alimentation :</label>
    <input type="text" name="type_alimentation"><br><br>

    <label>Puissance :</label>
    <input type="text" name="puissance"><br><br>

    <label>Nombre de batteries :</label>
    <input type="number" name="nb_batteries"><br><br>

    <label>Groupe de secours :</label>
    <select name="a_groupe_secours">
        <option value="1">Oui</option>
        <option value="0">Non</option>
    </select><br><br>

    <label>Date installation :</label>
    <input type="date" name="date_installation"><br><br>

    <label>Statut :</label>
    <input type="text" name="statut"><br><br>

    <button type="submit">Enregistrer</button>
</form>

<a href="{{ route('electrification.index') }}">Retour</a>
@endsection