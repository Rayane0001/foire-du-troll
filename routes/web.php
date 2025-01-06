<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BoardgameController;

// Route pour la page d'accueil
Route::get('/', function () {
    return view('home');
})->name('home') ;

// Route pour afficher la liste des jeux
Route::resource("/games", BoardgameController::class);
