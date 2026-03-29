<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Site;
use Illuminate\Http\Request;

class ProjetController extends Controller
{
    public function index()
    {
        $projets = Project::with('site')->get();
        return view('projets.index', compact('projets'));
    }

    public function create()
    {
        $sites = Site::all();
        return view('projets.create', compact('sites'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_projet' => 'required',
            'site_id' => 'required',
        ]);

        Project::create($request->all());
        return redirect()->route('projets.index');
    }

    public function show(Project $projet)
    {
        return view('projets.show', compact('projet'));
    }

    public function edit(Project $projet)
    {
        $sites = Site::all();
        return view('projets.edit', compact('projet', 'sites'));
    }

    public function update(Request $request, Project $projet)
    {
        $projet->update($request->all());
        return redirect()->route('projets.index');
    }

    public function destroy(Project $projet)
    {
        $projet->delete();
        return redirect()->route('projets.index');
    }
}
