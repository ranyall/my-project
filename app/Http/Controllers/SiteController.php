<?php

namespace App\Http\Controllers;

use App\Models\Historique;
use App\Models\Site;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    // Afficher la liste des sites
    public function index()
    {
        $sites = Site::all();
        return view('sites.index', compact('sites'));
    }

    // Afficher le formulaire d'ajout
    public function create()
    {
        return view('sites.create');
    }

    // Enregistrer un nouveau site
    public function store(Request $request)
{
    $request->validate([
        'nom_site' => 'required',
    ]);

    // 1) Création du site
    $site = Site::create($request->all());

    // 2) Enregistrement dans l'historique
    Historique::create([
        'user_id' => auth()->id(),
        'table_concernee' => 'sites',
        'id_enregistrement' => $site->id,
        'action' => 'create',
        'details' => 'Création du site : ' . $site->nom_site,
    ]);

    return redirect()->route('sites.index');
}


    // Afficher un site
    public function show(Site $site)
    {
        return view('sites.show', compact('site'));
    }

    // Formulaire de modification
    public function edit(Site $site)
    {
        return view('sites.edit', compact('site'));
    }

    // Mettre à jour un site
    public function update(Request $request, Site $site)
    {
        $site->update($request->all());
        return redirect()->route('sites.index');
    }

    // Supprimer un site
    public function destroy(Site $site)
    {
        $site->delete();
        return redirect()->route('sites.index');
    }
}
