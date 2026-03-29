<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Tableau de bord')</title>

    <!-- Bootstrap CDN -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Gestion Projets</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav me-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('sites.index') }}">Sites</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('projets.index') }}">Projets</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contrats.index') }}">Contrats</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('genie-civil.index') }}">Génie Civil</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('equipements-radio.index') }}">Équipements Radio</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('electrification.index') }}">Électrification</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('historiques.index') }}">Historique</a>
                    </li>
                </ul>

                <!-- Zone utilisateur -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <span class="nav-link text-white">
                            {{ Auth::user()->name ?? 'Invité' }}
                        </span>
                    </li>

                    @auth
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="btn btn-sm btn-danger">Déconnexion</button>
                            </form>
                        </li>
                    @endauth
                </ul>

            </div>
        </div>
    </nav>

    <!-- CONTENU -->
    <div class="container">
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
