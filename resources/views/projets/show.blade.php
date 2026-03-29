@extends('layouts.app')
@section('content')
<h1>Détails du projet</h1>

<p><strong>ID :</strong> {{ $projet->id }}</p>
<p><strong>Nom :</strong> {{ $projet->nom_projet }}</p>
<p><strong>Site :</strong> {{ $projet->site->nom_site }}</p>
<p><strong>Date début :</strong> {{ $projet->date_debut }}</p>
<p><strong>Date fin prévue :</strong> {{ $projet->date_fin_prevue }}</p>
<p><strong>Date fin réelle :</strong> {{ $projet->date_fin_reelle }}</p>
<p><strong>Budget :</strong> {{ $projet->budget }}</p>
<p><strong>Statut :</strong> {{ $projet->statut_projet }}</p>

<a href="{{ route('projets.index') }}">Retour</a>
@endsection