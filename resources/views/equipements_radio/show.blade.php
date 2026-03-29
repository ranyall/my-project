@extends('layouts.app')
@section('content')

<h1>Détails de l'équipement radio</h1>

<p><strong>ID :</strong> {{ $equipementRadio->id }}</p>
<p><strong>Site :</strong> {{ $equipementRadio->site->nom_site }}</p>
<p><strong>Technologie :</strong> {{ $equipementRadio->technologie }}</p>
<p><strong>Type équipement :</strong> {{ $equipementRadio->type_equipement }}</p>
<p><strong>Fournisseur :</strong> {{ $equipementRadio->fournisseur }}</p>
<p><strong>Modèle :</strong> {{ $equipementRadio->modele }}</p>
<p><strong>Date installation :</strong> {{ $equipementRadio->date_installation }}</p>
<p><strong>Statut :</strong> {{ $equipementRadio->statut }}</p>

<a href="{{ route('equipements-radio.index') }}">Retour</a>
@endsection