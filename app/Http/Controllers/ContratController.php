<?php

namespace App\Http\Controllers;

use App\Models\Contrat;
use App\Models\Project;
use Illuminate\Http\Request;

class ContratController extends Controller
{
    public function index()
    {
        $contrats = Contrat::with('projet')->get();
        return view('contrats.index', compact('contrats'));
    }

    public function create()
    {
        $projets = Project::all();
        return view('contrats.create', compact('projets'));
    }

    public function store(Request $request)
    {
        Contrat::create($request->all());
        return redirect()->route('contrats.index');
    }

    public function show(Contrat $contrat)
    {
        return view('contrats.show', compact('contrat'));
    }

    public function edit(Contrat $contrat)
    {
        $projets = Project::all();
        return view('contrats.edit', compact('contrat', 'projets'));
    }

    public function update(Request $request, Contrat $contrat)
    {
        $contrat->update($request->all());
        return redirect()->route('contrats.index');
    }

    public function destroy(Contrat $contrat)
    {
        $contrat->delete();
        return redirect()->route('contrats.index');
    }
}
