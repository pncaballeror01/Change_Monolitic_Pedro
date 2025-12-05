<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PetitionController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

if (!file_exists(public_path('storage'))) {
    Artisan::call('storage:link');
}


Route::get('/', [PetitionController::class, 'index'])->name('home');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::delete('/admin/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::patch('/admin/petitions/{id}/status', [AdminController::class, 'changeStatus'])->name('admin.petitions.status');


    Route::get('/admin/categories', [\App\Http\Controllers\CategoryController::class, 'index'])->name('admin.categories.index');
    Route::post('/admin/categories', [\App\Http\Controllers\CategoryController::class, 'store'])->name('admin.categories.store');
    Route::delete('/admin/categories/{id}', [\App\Http\Controllers\CategoryController::class, 'destroy'])->name('admin.categories.destroy');
});



Route::middleware('auth')->group(function () {

    // Crear y guardar
    Route::get('/petitions/create', [PetitionController::class, 'create'])->name('petitions.create');
    Route::post('/petitions', [PetitionController::class, 'store'])->name('petitions.store');

    // Editar y Borrar
    Route::get('/petitions/{id}/edit', [PetitionController::class, 'edit'])->name('petitions.edit');
    Route::put('/petitions/{id}', [PetitionController::class, 'update'])->name('petitions.update');
    Route::delete('/petitions/{id}', [PetitionController::class, 'destroy'])->name('petitions.destroy');

    // Mis peticiones y Firmas
    Route::get('/my-petitions', [PetitionController::class, 'listMine'])->name('petitions.mine');
    Route::get('/petitions/signed', [PetitionController::class, 'listSigned'])->name('petitions.signed');
    Route::post('/petitions/{id}/sign', [PetitionController::class, 'sign'])->name('petitions.sign');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['verified'])->name('dashboard');
});


Route::controller(PetitionController::class)->group(function () {
    Route::get('/petitions', 'index')->name('petitions.index');
    Route::get('/petitions/{id}', 'show')->name('petitions.show');
});


require __DIR__.'/auth.php';
