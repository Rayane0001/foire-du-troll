<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BoardgameController;

// Route pour la page d'accueil
Route::get('/', function () {
    return view('home');
});

// Route pour afficher la liste des jeux
Route::get('/games', [BoardgameController::class, 'index'])->name('games.index');

// Route pour afficher un jeu spécifique
Route::get('/games/{id}', [BoardgameController::class, 'show'])->name('games.show');

// Route pour afficher le formulaire de création d'un jeu
Route::get('/games/create', [BoardgameController::class, 'create'])->name('games.create');

// Route pour enregistrer un jeu
Route::post('/games', [BoardgameController::class, 'store'])->name('games.store');

// Route pour afficher le formulaire de modification d'un jeu
Route::get('/games/{id}/edit', [BoardgameController::class, 'edit'])->name('games.edit');

// Route pour mettre à jour un jeu
Route::put('/games/{id}', [BoardgameController::class, 'update'])->name('games.update');

// Route pour supprimer un jeu
Route::delete('/games/{id}', [BoardgameController::class, 'destroy'])->name('games.destroy');
