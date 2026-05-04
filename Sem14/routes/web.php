<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NuevoController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/DAOZ', [NuevoController::class, 'index']);


Route::get('/catalogo', [NuevoController::class, 'catalogo']);