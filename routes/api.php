<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\VideojocController;
use App\Http\Controllers\Api\EmpresaController;
use App\Http\Controllers\Api\PlataformaController;
use App\Http\Controllers\Api\PersonatgeController;



Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Get all
Route::get('/videojocs', [VideojocController::class, 'index']);

// Get one
Route::get('/videojocs/{id}', [VideojocController::class, 'show']);

// Create
Route::post('/videojocs', [VideojocController::class, 'store']);

// Update
Route::put('/videojocs/{id}', [VideojocController::class, 'update']);

// Delete
Route::delete('/videojocs/{id}', [VideojocController::class, 'destroy']);

Route::apiResource('videojocs', VideojocController::class, );

// EMPRESES
Route::get('/empreses', [EmpresaController::class, 'index']);
Route::post('/empreses', [EmpresaController::class, 'store']);
Route::get('/empreses/{id}', [EmpresaController::class, 'show']);
Route::put('/empreses/{id}', [EmpresaController::class, 'update']);
Route::delete('/empreses/{id}', [EmpresaController::class, 'destroy']);

// VIDEOJOCS
Route::get('/videojocs', [VideojocController::class, 'index']);
Route::get('/videojocs/{id}', [VideojocController::class, 'show']);
Route::post('/videojocs', [VideojocController::class, 'store']);
Route::put('/videojocs/{id}', [VideojocController::class, 'update']);
Route::delete('/videojocs/{id}', [VideojocController::class, 'destroy']);

// RELATION ROUTE
Route::patch('/videojocs/{id}/assignar-empresa', [VideojocController::class, 'assignarEmpresa']);


// Plataformes
Route::get('/plataformes', [PlataformaController::class, 'index']);
Route::post('/plataformes', [PlataformaController::class, 'store']);
Route::delete('/plataformes/{id}', [PlataformaController::class, 'destroy']);

// Assign M-N
Route::post('/videojocs/{id}/plataformes', [VideojocController::class, 'assignarPlataformes']);

Route::get('/videojocs/recents',
    [VideojocController::class, 'recents']
);

Route::get('/videojocs/{id}',
    [VideojocController::class, 'show']
);

Route::get('/videojocs-join',
    [VideojocController::class, 'videojocsAmbEmpresa']
);

Route::get('/personatges', [PersonatgeController::class, 'index']);
Route::get('/personatges/{id}', [PersonatgeController::class, 'show']);
Route::post('/personatges', [PersonatgeController::class, 'store']);
Route::put('/personatges/{id}', [PersonatgeController::class, 'update']);
Route::delete('/personatges/{id}', [PersonatgeController::class, 'destroy']);
