<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\VeterinarioController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\RecetaController;

// ── Admin ──────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::resource('veterinarios', VeterinarioController::class)->except(['show']);
    Route::resource('consultas', ConsultaController::class)
        ->only(['index', 'show', 'destroy'])
        ->names('admin.consultas');
});

// ── Veterinario ────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:veterinario'])->prefix('veterinario')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'veterinario'])->name('veterinario.dashboard');
    Route::resource('consultas', ConsultaController::class)
        ->only(['index', 'show', 'edit', 'update'])
        ->names('veterinario.consultas');
    Route::get('/consultas/{consulta}/receta/crear', [RecetaController::class, 'create'])->name('recetas.create');
    Route::post('/recetas', [RecetaController::class, 'store'])->name('recetas.store');
    Route::get('/recetas/{receta}', [RecetaController::class, 'show'])->name('recetas.show');
});

// ── Dueño ──────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:dueno'])->prefix('dueno')->name('dueno.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dueno'])->name('dashboard');
    Route::resource('mascotas', MascotaController::class);
    Route::resource('consultas', ConsultaController::class)
        ->only(['index', 'create', 'store', 'show', 'destroy']);
});

// ── Rutas generales ────────────────────────────────────────────────────────
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';