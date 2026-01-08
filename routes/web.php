<?php

use App\Http\Controllers\PeliculasController;
use App\Http\Controllers\ProfileController;
use App\Models\Pelicula;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $peliculas= Pelicula::all();
    return view('dashboard',compact('peliculas'));

})->middleware(['auth', 'verified'])->name('dashboard');

Route::resource('peliculas', PeliculasController::class)->middleware(['auth', 'verified']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
