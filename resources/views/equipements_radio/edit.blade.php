@extends('layouts.app')
@section('content')

<h1>Modifier un équipement radio</h1>

<form action="{{ route('equipements-radio.update', $equipementRadio->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Site :</label>
    <select name="site_id">
        @foreach($sites as $site)
            <option value="{{ $site->id }}" {{ $site->id == $equipementRadio->site_id ? 'selected' : '' }}>
                {{ $site->nom_site }}
            </option>
        @endforeach
    </select><br><br>

    <label>Technologie :</label>
    <input type="text" name="technologie" value="{{ $equipementRadio->technologie }}"><br><br>

    <label>Type équipement :</label>
    <input type="text" name="type_equipement" value="{{ $equipementRadio->type_equipement }}"><br><br>

    <label>Fournisseur :</label>
    <input type="text" name="fournisseur" value="{{ $equipementRadio->fournisseur }}"><br><br>

    <label>Modèle :</label>
    <input type="text" name="modele" value="{{ $equipementRadio->modele }}"><br><br>

    <label>Date installation :</label>
    <input type="date" name="date_installation" value="{{ $equipementRadio->date_installation }}"><br><br>

    <label>Statut :</label>
    <input type="text" name="statut" value="{{ $equipementRadio->statut }}"><br><br>

    <button type="submit">Mettre à jour</button>
</form>

<a href="{{ route('equipements-radio.index') }}">Retour</a>
@endsection