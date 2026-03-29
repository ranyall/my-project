@extends('layouts.app')
@section('content')

<h1>Détails de l'action</h1>

<p><strong>ID :</strong> {{ $historique->id }}</p>
<p><strong>Utilisateur :</strong> {{ $historique->user->name }}</p>
<p><strong>Table concernée :</strong> {{ $historique->table_concernee }}</p>
<p><strong>ID enregistrement :</strong> {{ $historique->id_enregistrement }}</p>
<p><strong>Action :</strong> {{ $historique->action }}</p>
<p><strong>Détails :</strong> {{ $historique->details }}</p>
<p><strong>Date :</strong> {{ $historique->created_at }}</p>

<a href="{{ route('historiques.index') }}">Retour</a>

@endsection