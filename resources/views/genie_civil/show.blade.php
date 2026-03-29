@extends('layouts.app')
@section('content')

<h1>Détails du Génie Civil</h1>

<p><strong>ID :</strong> {{ $genieCivil->id }}</p>
<p><strong>Site :</strong> {{ $genieCivil->site->nom_site }}</p>
<p><strong>Type travaux :</strong> {{ $genieCivil->type_travaux }}</p>
<p><strong>Date début :</strong> {{ $genieCivil->date_debut }}</p>
<p><strong>Date fin :</strong> {{ $genieCivil->date_fin }}</p>
<p><strong>Responsable :</strong> {{ $genieCivil->responsable }}</p>
<p><strong>Statut :</strong> {{ $genieCivil->statut }}</p>
<p><strong>Remarques :</strong> {{ $genieCivil->remarques }}</p>

<a href="{{ route('genie-civil.index') }}">Retour</a>
@endsection