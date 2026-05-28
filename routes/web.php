<?php

use App\Http\Controllers\ChampionshipController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ChampionshipController::class, 'index']);

Route::get('/championships/create', [ChampionshipController::class, 'create']);
Route::post('/championships', [ChampionshipController::class, 'store']);

Route::post('/championships/{id}/delete', [ChampionshipController::class, 'delete']);

Route::get('/championships/{id}', [ChampionshipController::class, 'show']);

Route::get('/estadisticas', [ChampionshipController::class, 'estadisticas']);