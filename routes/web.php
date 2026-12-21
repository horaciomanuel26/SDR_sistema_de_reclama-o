<?php

use Illuminate\Support\Facades\Route;

// CONTROLLERS
use App\Http\Controllers\HomeController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\DuvidaController;
use App\Http\Controllers\admin\AtendimentoController;
use App\Http\Controllers\admin\AnaliseIaController;
use App\Http\Controllers\admin\CategoriaController;
use App\Http\Controllers\admin\UserController;


// ROTAS PÚBLICAS
Route::get('/', [HomeController::class, 'index'])->name('home');


// ROTAS PRIVADAS
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->prefix('dashboard')->name('dashboard.')->group(function () {

    // INÍCIO
    Route::get('/', [DashboardController::class, 'index'])->name('index');

    // UTILIZADORES
    // Descomenta ->middleware('admin') depois de criares o middleware que verifica users.tipo = 'admin'.
    Route::prefix('utilizadores')->name('users.')->controller(UserController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/criar', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{user}', 'show')->name('show');
        Route::get('/{user}/editar', 'edit')->name('edit');
        Route::put('/{user}', 'update')->name('update');
        Route::delete('/{user}', 'destroy')->name('destroy');
        Route::patch('/{user}/estado', 'alternarEstado')->name('estado');
    });//->middleware('admin');

    // DÚVIDAS
    Route::prefix('duvidas')->name('duvidas.')->controller(DuvidaController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/criar', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{duvida}', 'show')->name('show');
        Route::get('/{duvida}/editar', 'edit')->name('edit');
        Route::put('/{duvida}', 'update')->name('update');
        Route::delete('/{duvida}', 'destroy')->name('destroy');
    });


    // ATENDIMENTOS
    Route::prefix('atendimentos')->name('atendimentos.')->controller(AtendimentoController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/criar', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{atendimento}', 'show')->name('show');
        Route::get('/{atendimento}/editar', 'edit')->name('edit');
        Route::put('/{atendimento}', 'update')->name('update');
        Route::delete('/{atendimento}', 'destroy')->name('destroy');
    }); 


    // ANÁLISES DA IA (normalmente só leitura + reanálise)
    Route::prefix('analises-ia')->name('analises-ia.')->controller(AnaliseIaController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{analiseIa}', 'show')->name('show');
        Route::post('/{analiseIa}/reanalisar', 'reanalisar')->name('reanalisar');
        Route::delete('/{analiseIa}', 'destroy')->name('destroy');
    });


    // CATEGORIAS
    Route::prefix('categorias')->name('categorias.')->controller(CategoriaController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/criar', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{categoria}', 'show')->name('show');
        Route::get('/{categoria}/editar', 'edit')->name('edit');
        Route::put('/{categoria}', 'update')->name('update');
        Route::delete('/{categoria}', 'destroy')->name('destroy');
        Route::patch('/{categoria}/estado', 'alternarEstado')->name('estado');
    });


});