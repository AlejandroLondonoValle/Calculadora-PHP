<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculadoraController;

// Ruta para mostrar la vista de la calculadora
Route::get('/', [CalculadoraController::class, 'index'])->name('calculadora.index');

// Ruta para procesar el formulario de cálculo
Route::post('/calcular', [CalculadoraController::class, 'calcular'])->name('calculadora.calcular');

// Ruta para mostrar el historial de operaciones
Route::get('/historial', [CalculadoraController::class, 'historial'])->name('calculadora.historial');