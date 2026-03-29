@extends('layouts.app')
@section('content')

<h1>Modifier une installation électrique</h1>

<form action="{{ route('electrification.update', $electrification->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Site :</label>
    <select name="site_id">
        @foreach($sites as $site)
            <option value="{{ $site->id }}" {{ $site->id == $electrification->site_id ? 'selected' : '' }}>
                {{ $site->nom_site }}
            </option>
        @endforeach
    </select><br><br>

    <label>Type alimentation :</label>
    <input type="text" name="type_alimentation" value="{{ $electrification->type_alimentation }}"><br><br>

    <label>Puissance :</label>
    <input type="text" name="puissance" value="{{ $electrification->puissance }}"><br><br>

    <label>Nombre de batteries :</label>
    <input type="number" name="nb_batteries" value="{{ $electrification->nb_batteries }}"><br><br>

    <label>Groupe de secours :</label>
    <select name="a_groupe_secours">
        <option value="1" {{ $electrification->a_groupe_secours ? 'selected' : '' }}>Oui</option>
        <option value="0" {{ !$electrification->a_groupe_secours ? 'selected' : '' }}>Non</option>
    </select><br><br>

    <label>Date installation :</label>
    <input type="date" name="date_installation" value="{{ $electrification->date_installation }}"><br><br>

    <label>Statut :</label>
    <input type="text" name="statut" value="{{ $electrification->statut }}"><br><br>

    <button type="submit">Mettre à jour</button>
</form>

<a href="{{ route('electrification.index') }}">Retour</a>
@endsection