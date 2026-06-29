<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/* Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum'); */

// Ruta de prueba para saber si la api funciona. Devuelve 'la API funciona' en un json
Route::get('/test', function () {
    return response()->json(['message' => 'la API funciona']);
});

// Crear un nuevo usuario y mostrarlo
Route::post('/user', function (Request $request) {
    return response()->json(User::create($request->all()));
});

// Mostrar un usuario
Route::get('/user/{id}', function ($id) {
    return response()->json(User::find($id));
});
