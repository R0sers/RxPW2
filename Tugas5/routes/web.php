<?php


use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookshelfController;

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
    Route::get('/book', [BookController::class, 'index'])->name('books.index');
    Route::get('/book/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/book/store', [BookController::class, 'store'])->name('books.store');
    Route::get('/book/{id}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/book/{id}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/book/delete/{id}', [BookController::class, 'destroy'])->name('books.destroy');
    Route::get('/book/print', [BookController::class, 'print'])->name('books.print');

    Route::get('/book/export', [BookController::class, 'export'])->name('books.export');
    Route::post('/book/import', [BookController::class, 'import'])->name('books.import');
});


Route::middleware('auth')->group(function () {
    Route::get('/bookshelf', [BookshelfController::class, 'index'])->name('bookshelves.index');
    Route::get('/bookshelf/create', [BookshelfController::class, 'create'])->name('bookshelves.create');
    Route::post('/bookshelf/store', [BookshelfController::class, 'store'])->name('bookshelves.store');
    Route::get('/bookshelf/{id}/edit', [BookshelfController::class, 'edit'])->name('bookshelves.edit');
    Route::put('/bookshelf/{id}', [BookshelfController::class, 'update'])->name('bookshelves.update');
    Route::delete('/bookshelf/delete/{id}', [BookshelfController::class, 'destroy'])->name('bookshelves.destroy');
    Route::get('/bookshelf/print', [BookshelfController::class, 'print'])->name('bookshelves.print');

    Route::get('/bookshelf/export', [BookshelfController::class, 'export'])->name('bookshelves.export');
    Route::post('/bookshelf/import', [BookshelfController::class, 'import'])->name('bookshelves.import');
});

require __DIR__.'/auth.php';


