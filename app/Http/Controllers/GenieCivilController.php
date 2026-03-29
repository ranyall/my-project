<?php

namespace App\Http\Controllers;

use App\Models\GenieCivil;
use App\Models\Site;
use Illuminate\Http\Request;

class GenieCivilController extends Controller
{
    public function index()
    {
        $genie = GenieCivil::with('site')->get();
        return view('genie_civil.index', compact('genie'));
    }

    public function create()
    {
        $sites = Site::all();
        return view('genie_civil.create', compact('sites'));
    }

    public function store(Request $request)
    {
        GenieCivil::create($request->all());
        return redirect()->route('genie-civil.index');
    }

    public function show(GenieCivil $genieCivil)
    {
        return view('genie_civil.show', compact('genieCivil'));
    }

    public function edit(GenieCivil $genieCivil)
    {
        $sites = Site::all();
        return view('genie_civil.edit', compact('genieCivil', 'sites'));
    }

    public function update(Request $request, GenieCivil $genieCivil)
    {
        $genieCivil->update($request->all());
        return redirect()->route('genie-civil.index');
    }

    public function destroy(GenieCivil $genieCivil)
    {
        $genieCivil->delete();
        return redirect()->route('genie-civil.index');
    }
}
