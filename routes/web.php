<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\EquipementRadioController;
use App\Http\Controllers\ElectrificationController;
use App\Http\Controllers\TacheController;
use App\Http\Controllers\HistoriqueController;
use App\Http\Controllers\ContratController;
use App\Http\Controllers\GenieCivilController;

Route::get('/', function () {
    return view('dashboard');
});
Route::resource('sites', SiteController::class);
Route::resource('projets', ProjetController::class);
Route::resource('genie-civil', GenieCivilController::class);
Route::resource('equipements-radio', EquipementRadioController::class);
Route::resource('electrification', ElectrificationController::class);
Route::resource('taches', TacheController::class);
Route::resource('historiques', HistoriqueController::class)->only(['index', 'show']);
Route::resource('contrats', ContratController::class);

