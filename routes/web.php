<?php

use App\Http\Controllers\BibliotecaController;
use App\Http\Controllers\LibroController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('menu');
});


////// BIBLIOTECAS /////
Route::resource('bibliotecas', BibliotecaController::class);

////// LIBROS /////
Route::resource('libros', LibroController::class);


////// CENTROS /////
// Automatic (php artisan route:list)
// Route::resource('centros', CentroController::class)->middleware('auth');
// Manual 
// Route::get('/centros', [CentroController::class, 'index'])->middleware('auth')->name('centros.index');
// Route::get('/centros/create', [CentroController::class, 'create'])->middleware('auth')->name('centros.create');
// Route::post('/centros', [CentroController::class, 'store'])->middleware('auth')->name('centros.store');
// Route::get('/centros/{centro}', [CentroController::class, 'show'])->middleware('auth')->name('centros.show');
// Route::get('/centros/{centro}/edit', [CentroController::class, 'edit'])->middleware('auth')->name('centros.edit');
// Route::put('/centros/{centro}', [CentroController::class, 'update'])->middleware('auth')->name('centros.update');
// Route::delete('/centros/{centro}', [CentroController::class, 'destroy'])->middleware('auth')->name('centros.destroy');