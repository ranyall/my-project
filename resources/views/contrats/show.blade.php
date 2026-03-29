@extends('layouts.app')
@section('content')

<h1>Détails du contrat</h1>

<p><strong>ID :</strong> {{ $contrat->id }}</p>
<p><strong>Nom :</strong> {{ $contrat->nom }}</p>
<p><strong>Fournisseur :</strong> {{ $contrat->fournisseur }}</p>
<p><strong>Date signature :</strong> {{ $contrat->date_signature }}</p>
<p><strong>Date expiration :</strong> {{ $contrat->date_expiration }}</p>
<p><strong>Montant :</strong> {{ $contrat->montant }}</p>
<p><strong>Projet associé :</strong> {{ $contrat->projet->nom_projet }}</p>

<a href="{{ route('contrats.index') }}">Retour</a>
@endsection