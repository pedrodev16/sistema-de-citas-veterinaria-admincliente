<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\AgendaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('citas.index'));

Route::middleware('guest')->group(function () {
    Route::get('/registro', [AuthController::class, 'create'])->name('register');
    Route::post('/registro', [AuthController::class, 'store'])->name('register.store');
    Route::get('/ingresar', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/ingresar', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/salir', [AuthController::class, 'logout'])->name('logout');
    Route::get('/horas-disponibles', [CitaController::class, 'availability'])->name('citas.availability');
    Route::resource('citas', CitaController::class)->except('show');
    Route::post('/citas/{cita}/cancelar', [CitaController::class, 'destroy'])->name('citas.cancelar');
    Route::resource('mascotas', MascotaController::class)->except('show');
    Route::get('/mascotas/{mascota}/historial', [MascotaController::class, 'history'])->name('mascotas.historial');
    Route::middleware('personal')->group(function () {
        Route::get('/agenda', [AgendaController::class, 'week'])->name('agenda.week');
        Route::patch('/citas/{cita}/estado', [CitaController::class, 'status'])->name('citas.estado');
    });
});
