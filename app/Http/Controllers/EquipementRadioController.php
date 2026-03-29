<?php

namespace App\Http\Controllers;

use App\Models\EquipementRadio;
use App\Models\Site;
use Illuminate\Http\Request;

class EquipementRadioController extends Controller
{
    public function index()
    {
        $equipements = EquipementRadio::with('site')->get();
        return view('equipements_radio.index', compact('equipements'));
    }

    public function create()
    {
        $sites = Site::all();
        return view('equipements_radio.create', compact('sites'));
    }

    public function store(Request $request)
    {
        EquipementRadio::create($request->all());
        return redirect()->route('equipements-radio.index');
    }

    public function show(EquipementRadio $equipementRadio)
    {
        return view('equipements_radio.show', compact('equipementRadio'));
    }

    public function edit(EquipementRadio $equipementRadio)
    {
        $sites = Site::all();
        return view('equipements_radio.edit', compact('equipementRadio', 'sites'));
    }

    public function update(Request $request, EquipementRadio $equipementRadio)
    {
        $equipementRadio->update($request->all());
        return redirect()->route('equipements-radio.index');
    }

    public function destroy(EquipementRadio $equipementRadio)
    {
        $equipementRadio->delete();
        return redirect()->route('equipements-radio.index');
    }
}
