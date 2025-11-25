<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutenticacionController;
use App\Http\Controllers\PokemonController;
use App\Http\Controllers\FavoritosController;

Route::prefix('auth')->group(function () {
    Route::post('registrar', [AutenticacionController::class, 'registrar']);
    Route::post('iniciar-sesion', [AutenticacionController::class, 'iniciar_sesion']);

    Route::middleware('auth:api')->group(function () {
        Route::post('cerrar-sesion', [AutenticacionController::class, 'cerrar_sesion']);
        Route::post('refrescar', [AutenticacionController::class, 'refrescar']);
        Route::get('yo', [AutenticacionController::class, 'yo']);
    });
});

Route::middleware('auth:api')->group(function () {
    Route::get('pokemon', [PokemonController::class, 'index']);
    Route::get('pokemon/{id}', [PokemonController::class, 'mostrar']);

    Route::prefix('favoritos')->group(function () {
        Route::get('/', [FavoritosController::class, 'index']);
        Route::post('/', [FavoritosController::class, 'guardar']);
        Route::post('/editar', [FavoritosController::class, 'editar']);
        Route::delete('/{id_externo}', [FavoritosController::class, 'eliminar']);
    });
});
