<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PetitionController;

// Controladores de Admin
use App\Http\Controllers\AdminPetitionController;
use App\Http\Controllers\AdminCategoriesController;
use App\Http\Controllers\AdminUsersController;

use App\Http\Middleware\Admin;

// 1. PÁGINA DE INICIO (HOME)
Route::get('/', [PetitionController::class, 'index'])->name('home');

// 2. RUTAS DE USUARIO
Route::middleware('auth')->group(function () {

    // --- Gestión de Peticiones ---
    Route::get('/petitions/create', [PetitionController::class, 'create'])->name('petitions.create');
    Route::post('/petitions', [PetitionController::class, 'store'])->name('petitions.store');

    Route::get('/petitions/mine', [PetitionController::class, 'listMine'])->name('petitions.mine');
    Route::get('/petitions/signed', [PetitionController::class, 'listSigned'])->name('petitions.signed');

    Route::get('/petitions/{id}/edit', [PetitionController::class, 'edit'])->name('petitions.edit');
    Route::put('/petitions/{id}', [PetitionController::class, 'update'])->name('petitions.update');
    Route::delete('/petitions/{id}', [PetitionController::class, 'destroy'])->name('petitions.destroy');

    Route::post('/petitions/{id}/sign', [PetitionController::class, 'sign'])->name('petitions.sign');

    // --- Perfil ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 3. RUTAS DE ADMIN
Route::middleware(['auth', Admin::class])->group(function () {

    Route::get('/admin', [AdminPetitionController::class, 'index'])->name('admin.home');

    // Admin Peticiones
    Route::controller(AdminPetitionController::class)->group(function() {
        Route::get('admin/petitions', 'index')->name('adminpetitions.index');
        Route::get('admin/petitions/add', 'create')->name('adminpetitions.create');
        Route::post('admin/petitions', 'store')->name('adminpetitions.store'); // Esta es la del formulario
        Route::get('admin/petitions/edit/{id}', 'edit')->name('adminpetitions.edit');
        Route::put('admin/petitions/{id}', 'update')->name('adminpetitions.update'); // Esta es la de editar
        Route::delete('admin/petitions/{id}', 'delete', [AdminPetitionController::class, 'delete'])->name('adminpetitions.delete');
        Route::put('admin/petitions/status/{id}', [AdminPetitionController::class,'cambiarEstado'])->name('adminpetitions.estado');
        Route::get('admin/petitions/{id}', 'show')->name('adminpetitions.show');
    });

    // Admin Categorías
    Route::controller(AdminCategoriesController::class)->group(function() {
        Route::get('admin/categories', [AdminCategoriesController::class, 'index'])->name('admincategories.index');
        Route::get('admin/categories/create', [AdminCategoriesController::class, 'create'])->name('admincategories.create');
        Route::post('admin/categories', [AdminCategoriesController::class, 'store'])->name('admincategories.store');
        Route::get('admin/categories/{id}/edit', [AdminCategoriesController::class, 'edit'])->name('admincategories.edit');
        Route::put('admin/categories/{id}', [AdminCategoriesController::class, 'update'])->name('admincategories.update');
        Route::delete('admin/categories/{id}', [AdminCategoriesController::class, 'delete'])->name('admincategories.delete');
    });



    // Admin Usuarios
    Route::controller(AdminUsersController::class)->group(function() {
        Route::get('admin/users', [AdminUsersController::class, 'index'])->name('adminusers.index');
        Route::get('admin/users/{id}/edit', [AdminUsersController::class, 'edit'])->name('adminusers.edit');
        Route::put('admin/users/{id}', [AdminUsersController::class, 'update'])->name('adminusers.update');
        Route::delete('admin/users/{id}', [AdminUsersController::class, 'delete'])->name('adminusers.delete');
    });
});

// 4. RUTA COMODÍN
// Esta ruta captura cualquier cosa que parezca "/petitions/algo".
// Si la pones arriba, bloquea "create", "mine", etc.
Route::get('/petitions/{id}', [PetitionController::class, 'show'])->name('petitions.show');

require __DIR__.'/auth.php';
