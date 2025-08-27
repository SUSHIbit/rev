<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CafeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Cafe Routes
Route::get('/cafes', [CafeController::class, 'index'])->name('cafes.index');
Route::get('/cafes/create', [CafeController::class, 'create'])->middleware(['auth', 'verified'])->name('cafes.create');
Route::post('/cafes', [CafeController::class, 'store'])->middleware(['auth', 'verified'])->name('cafes.store');
Route::get('/cafes/{cafe}', [CafeController::class, 'show'])->name('cafes.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';