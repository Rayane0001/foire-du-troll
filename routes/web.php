<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BoardgameController;

// routes/web.php
Route::get('/', function () {
    return view('welcome'); // Affiche la vue par défaut 'welcome.blade.php'
});

Route::get('/games', [BoardgameController::class, 'index']);
Route::get('/games/{id}', [BoardgameController::class, 'show']);

