<?php

namespace App\Http\Controllers;

use App\Models\Electrification;
use App\Models\Site;
use Illuminate\Http\Request;

class ElectrificationController extends Controller
{
    public function index()
    {
        $elect = Electrification::with('site')->get();
        return view('electrification.index', compact('elect'));
    }

    public function create()
    {
        $sites = Site::all();
        return view('electrification.create', compact('sites'));
    }

    public function store(Request $request)
    {
        Electrification::create($request->all());
        return redirect()->route('electrification.index');
    }

    public function show(Electrification $electrification)
    {
        return view('electrification.show', compact('electrification'));
    }

    public function edit(Electrification $electrification)
    {
        $sites = Site::all();
        return view('electrification.edit', compact('electrification', 'sites'));
    }

    public function update(Request $request, Electrification $electrification)
    {
        $electrification->update($request->all());
        return redirect()->route('electrification.index');
    }

    public function destroy(Electrification $electrification)
    {
        $electrification->delete();
        return redirect()->route('electrification.index');
    }
}
