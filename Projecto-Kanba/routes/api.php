<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TableroController;
use App\Http\Controllers\TareaController;
use App\Http\Controllers\ColumnaController;

Route::apiResource('/tableros', TableroController::class);// tarda menos 
Route::apiResource('/tareas', TareaController::class);
Route::apiResource('/columnas', ColumnaController::class);

Route::get('/tableros/{id_tablero}', [TableroController::class, 'idex']);
Route::get('/columnas/{id_tablero}', [ColumnaController::class, 'show']);
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
