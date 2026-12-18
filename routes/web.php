<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GestaoController;

// Página inicial
Route::get('/', function () {
    return view('welcome');
})->name('inicio');


Route::get('/formulario', function () {
    return view('formulario');
})->name('formulario');


Route::prefix('gestao')->name('gestao.')->controller(GestaoController::class)->group(function () {
    
    Route::get('/', 'index')->name('index');
    Route::post('/guardar', 'guardar')->name('guardar');

});