    @extends('layouts.app')
    @section('content')
    <h1>Ajouter un projet</h1>

<form action="{{ route('projets.store') }}" method="POST">
    @csrf

    <label>Nom du projet :</label>
    <input type="text" name="nom_projet" required><br><br>

    <label>Site :</label>
    <select name="site_id" required>
        @foreach($sites as $site)
            <option value="{{ $site->id }}">{{ $site->nom_site }}</option>
        @endforeach
    </select><br><br>

    <label>Date début :</label>
    <input type="date" name="date_debut"><br><br>

    <label>Date fin prévue :</label>
    <input type="date" name="date_fin_prevue"><br><br>

    <label>Date fin réelle :</label>
    <input type="date" name="date_fin_reelle"><br><br>

    <label>Budget :</label>
    <input type="number" step="0.01" name="budget"><br><br>

    <label>Statut :</label>
    <input type="text" name="statut_projet"><br><br>

    <button type="submit">Enregistrer</button>
</form>

<a href="{{ route('projets.index') }}">Retour</a>
@endsection