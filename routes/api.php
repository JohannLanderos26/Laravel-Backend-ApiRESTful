<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;

Route::get('/clientes', [ClienteController::class, 'index']);   // Listar
Route::post('/clientes', [ClienteController::class, 'store']);  // Crear
Route::put('/clientes/{id}', [ClienteController::class, 'update']); // Editar
Route::delete('/clientes/{id}', [ClienteController::class, 'destroy']); // Eliminar

// http://127.0.0.1:8000/api/clientes