<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculadoraController;


Route::get('/calculadora-continua', [CalculadoraController::class, 'indexContinua']);
Route::post('/calcular-continua', [CalculadoraController::class, 'calcularContinua']);
Route::post('/calculadora-continua/limpar', [CalculadoraController::class, 'limparContinua']);
Route::get('/', function () {
    return view('welcome');
});
