<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;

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

Route::middleware('auth')->group(function () {
    Route::get('/car', [CarController::class, 'index'])->name('cars.index');
    Route::get('/car/create', [CarController::class, 'create'])->name('cars.create');
    Route::post('/car', [CarController::class, 'store'])->name('cars.store');
    Route::get('/car/{id}/edit', [CarController::class, 'edit'])->name('cars.edit');
    Route::put('/car/{id}', [CarController::class, 'update'])->name('cars.update');
    Route::delete('/car/delete/{id}', [CarController::class, 'destroy'])->name('cars.destroy');
    Route::get('/car/print', [CarController::class, 'print'])->name('cars.print');
});

require __DIR__.'/auth.php';
