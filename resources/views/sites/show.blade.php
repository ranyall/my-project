<h1>Détails du site</h1>

<p><strong>ID :</strong> {{ $site->id }}</p>
<p><strong>Nom :</strong> {{ $site->nom_site }}</p>
<p><strong>Adresse :</strong> {{ $site->adresse }}</p>
<p><strong>Latitude :</strong> {{ $site->latitude }}</p>
<p><strong>Longitude :</strong> {{ $site->longitude }}</p>
<p><strong>Type de zone :</strong> {{ $site->type_zone }}</p>
<p><strong>Statut :</strong> {{ $site->statut_site }}</p>

<a href="{{ route('sites.index') }}">Retour</a>
