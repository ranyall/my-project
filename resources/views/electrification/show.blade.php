@extends('layouts.app')
@section('content')

<h1>Détails de l'installation électrique</h1>

<p><strong>ID :</strong> {{ $electrification->id }}</p>
<p><strong>Site :</strong> {{ $electrification->site->nom_site }}</p>
<p><strong>Type alimentation :</strong> {{ $electrification->type_alimentation }}</p>
<p><strong>Puissance :</strong> {{ $electrification->puissance }}</p>
<p><strong>Nombre de batteries :</strong> {{ $electrification->nb_batteries }}</p>
<p><strong>Groupe de secours :</strong> {{ $electrification->a_groupe_secours ? 'Oui' : 'Non' }}</p>
<p><strong>Date installation :</strong> {{ $electrification->date_installation }}</p>
<p><strong>Statut :</strong> {{ $electrification->statut }}</p>

<a href="{{ route('electrification.index') }}">Retour</a>
@endsection