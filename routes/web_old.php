<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PetitionController;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. RUTAS PÚBLICAS
// ==========================================

// Página de inicio
Route::get('/', [PetitionController::class, 'index'])->name('home');

// ==========================================
// 2. RUTAS DE USUARIO (Requieren Login)
// ==========================================
Route::middleware('auth')->group(function () {

    // --- Gestión de Peticiones ---

    // Formulario de crear (GET)
    Route::get('/petitions/create', [PetitionController::class, 'create'])->name('petitions.create');

    // Guardar petición (POST)
    // NOTA: Si tienes una carpeta "public/petitions", esta ruta fallará con 404.
    Route::post('/petitions', [PetitionController::class, 'store'])->name('petitions.store');

    // Listados propios
    Route::get('/petitions/mine', [PetitionController::class, 'listMine'])->name('petitions.mine');
    Route::get('/petitions/signed', [PetitionController::class, 'listSigned'])->name('petitions.signed');

    // Editar y Actualizar
    Route::get('/petitions/{id}/edit', [PetitionController::class, 'edit'])->name('petitions.edit');
    Route::put('/petitions/{id}', [PetitionController::class, 'update'])->name('petitions.update');

    // Borrar
    Route::delete('/petitions/{id}', [PetitionController::class, 'destroy'])->name('petitions.destroy');

    // Firmar
    Route::post('/petitions/{id}/sign', [PetitionController::class, 'sign'])->name('petitions.sign');

    // --- Perfil de Usuario ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ==========================================
// 3. RUTA COMODÍN (SIEMPRE AL FINAL)
// ==========================================
// Si la pones arriba, bloqueará "create", "mine", etc.
Route::get('/petitions/{id}', [PetitionController::class, 'show'])->name('petitions.show');


// Carga las rutas de autenticación (login, register, etc.)
require __DIR__.'/auth.php';
