<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientsController;

Route::get('/', function () {
    return view('welcome');
});
Route::apiResource('/clientes', ClientsController::class);
