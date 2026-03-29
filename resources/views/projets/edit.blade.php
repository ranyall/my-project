    @extends('layouts.app')
    @section('content')
    <h1>Modifier le projet</h1>

<form action="{{ route('projets.update', $projet->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nom du projet :</label>
    <input type="text" name="nom_projet" value="{{ $projet->nom_projet }}" required><br><br>

    <label>Site :</label>
    <select name="site_id">
        @foreach($sites as $site)
            <option value="{{ $site->id }}" {{ $site->id == $projet->site_id ? 'selected' : '' }}>
                {{ $site->nom_site }}
            </option>
        @endforeach
    </select><br><br>

    <label>Date début :</label>
    <input type="date" name="date_debut" value="{{ $projet->date_debut }}"><br><br>

    <label>Date fin prévue :</label>
    <input type="date" name="date_fin_prevue" value="{{ $projet->date_fin_prevue }}"><br><br>

    <label>Date fin réelle :</label>
    <input type="date" name="date_fin_reelle" value="{{ $projet->date_fin_reelle }}"><br><br>

    <label>Budget :</label>
    <input type="number" step="0.01" name="budget" value="{{ $projet->budget }}"><br><br>

    <label>Statut :</label>
    <input type="text" name="statut_projet" value="{{ $projet->statut_projet }}"><br><br>

    <button type="submit">Mettre à jour</button>
</form>

<a href="{{ route('projets.index') }}">Retour</a>
@endsection