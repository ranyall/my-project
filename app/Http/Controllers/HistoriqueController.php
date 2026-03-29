<?php

namespace App\Http\Controllers;

use App\Models\Historique;
use Illuminate\Http\Request;

class HistoriqueController extends Controller
{
    public function index()
    {
        $historiques = Historique::with('user')->get();
        return view('historiques.index', compact('historiques'));
    }

    public function show(Historique $historique)
    {
        return view('historiques.show', compact('historique'));
    }
}
