<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsPortalController;
use App\Http\Controllers\Editor\ProposalController;
use App\Http\Controllers\Admin\ReviewController;

Route::get('/', function () {
    return view('welcome');
});


// Reemplazar la ruta por defecto del dashboard por la asignación al controlador
Route::get('/dashboard', [NewsPortalController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth', 'role:editor'])->prefix('editor')->name('editor.')->group(function () {
    Route::get('/proposals', [ProposalController::class, 'index'])->name('index');
    Route::get('/proposals/create', [ProposalController::class, 'create'])->name('create');
    Route::post('/proposals', [ProposalController::class, 'store'])->name('store');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/reviews', [ReviewController::class, 'index'])->name('index');
    Route::post('/reviews/{idContent}', [ReviewController::class, 'review'])->name('review');
});

require __DIR__.'/auth.php';
