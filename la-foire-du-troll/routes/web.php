<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BoardgameController;

Route::get('/games', [BoardgameController::class, 'index']);
Route::get('/games/{id}', [BoardgameController::class, 'show']);

