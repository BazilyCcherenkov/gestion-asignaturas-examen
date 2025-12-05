<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AsignaturaController;

Route::get('/asignaturas/crear', [AsignaturaController::class, 'crear']);
Route::get('/asignaturas/listar', [AsignaturaController::class, 'listar']);
Route::get('/asignaturas/vista', function () {
    return view('asignaturas');
});
Route::get('/', function () {
    return view('welcome');
});
