<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecetaController;
use App\Http\Controllers\TipoRecetaController;

/*
|--------------------------------------------------------------------------
| Rutas principales
|--------------------------------------------------------------------------
*/

// Página principal (opcional)
Route::get('/', function () {
    return redirect()->route('recetas.index');
});


// 🟢 CRUD TIPOS DE RECETAS
Route::resource('tipos', TipoRecetaController::class);


// 🟢 CRUD RECETAS
Route::resource('recetas', RecetaController::class);
