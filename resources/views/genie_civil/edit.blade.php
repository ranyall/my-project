@extends('layouts.app')
@section('content')

<h1>Modifier un travail de Génie Civil</h1>

<form action="{{ route('genie-civil.update', $genieCivil->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Site :</label>
    <select name="site_id">
        @foreach($sites as $site)
            <option value="{{ $site->id }}" {{ $site->id == $genieCivil->site_id ? 'selected' : '' }}>
                {{ $site->nom_site }}
            </option>
        @endforeach
    </select><br><br>

    <label>Type travaux :</label>
    <input type="text" name="type_travaux" value="{{ $genieCivil->type_travaux }}"><br><br>

    <label>Date début :</label>
    <input type="date" name="date_debut" value="{{ $genieCivil->date_debut }}"><br><br>

    <label>Date fin :</label>
    <input type="date" name="date_fin" value="{{ $genieCivil->date_fin }}"><br><br>

    <label>Responsable :</label>
    <input type="text" name="responsable" value="{{ $genieCivil->responsable }}"><br><br>

    <label>Statut :</label>
    <input type="text" name="statut" value="{{ $genieCivil->statut }}"><br><br>

    <label>Remarques :</label>
    <textarea name="remarques">{{ $genieCivil->remarques }}</textarea><br><br>

    <button type="submit">Mettre à jour</button>
</form>

<a href="{{ route('genie-civil.index') }}">Retour</a>
@endsection