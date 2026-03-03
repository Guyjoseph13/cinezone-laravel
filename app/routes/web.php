<?php

use App\Http\Controllers\FilmController;
use App\Http\Controllers\ProjectionController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SalleController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', function () {
        return view('profile.edit');
    })->name('profile.edit');
});


use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

Route::get('/', [PublicController::class, 'home'])->name('home');

  Route::get('/log', function () {
      return view('welcome');
  });

if (file_exists(__DIR__ . '/auth.php')) {
    require __DIR__ . '/auth.php';
}

Route::resource('salles', SalleController::class);
Route::resource('films', FilmController::class);
Route::resource('projections', ProjectionController::class);



Route::middleware(['auth'])->group(function () {
    Route::resource('categories', CategorieController::class)->parameters([
        'categories' => 'categorie',
    ]);
    Route::resource('tags', TagController::class);
});



Route::get('/films/{id}', [FilmController::class, 'show'])->name('films.show');





Route::get('/seances', [App\Http\Controllers\PublicController::class, 'projections'])->name('public.projections');






Route::get('/salles-disponibles', [PublicController::class, 'salles'])->name('public.salles');

Route::get('/salles-disponibles/{salle}', [PublicController::class, 'filmsParSalle'])->name('public.salles.films');

Route::get('/', [PublicController::class, 'home'])->name('public.home');



Route::get('films/{id}', [FilmController::class, 'show'])->name('films.show');

Route::get('/films/{film}', [PublicController::class, 'show'])->name('public.show');

