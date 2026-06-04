<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;

Route::get('/', function () {
    return view('welcome');
});


// react
// http://127.0.0.1:8000/clientes
// Route::get('/clientes', [ClienteController::class, 'index']);
// Route::post('/clientes', [ClienteController::class, 'store']);
