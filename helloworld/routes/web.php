<?php

use App\Http\Controllers\HolaController;

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SalutacioController;

use App\Http\Controllers\AlumneController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/hola', function () {
	return "Hola món! Aquest és el meu primer Laravel";
});



Route::get('/salutacio', [HolaController::class, 'saludar']);

Route::get('/salutacio-dinamica', [SalutacioController::class, 'saludar']);


Route::get('/alumnes', [AlumneController::class, 'llistat']);
