<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Film;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\FilmAVenirController;
use App\Http\Controllers\ProjectionController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SalleController;
use App\Http\Controllers\ReservationController;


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

Route::middleware(['auth'])->group(function () {
    Route::resource('films', FilmController::class);
    Route::resource('categories', CategorieController::class);
    Route::resource('salles', SalleController::class);
    Route::resource('projections', ProjectionController::class);
    Route::resource('films-avenir', FilmAVenirController::class);
});


Route::get('/accueil', [PublicController::class, 'accueil'])->name('accueil');


Route::get('public/films/{film}', [PublicController::class, 'showFilm'])->name('showFilm');



// formulaire de réservation
Route::get('/reservations/create/{projection}', [ReservationController::class, 'create'])->name('reservations.create');

// envoi du formulaire
Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');

// Page de remerciement après réservation
Route::get('/reservations/thankyou/{reservation}', [ReservationController::class, 'thankyou'])->name('reservations.thankyou');

// Téléchargement du ticket PDF
Route::get('/reservations/download-ticket/{reservation}', [ReservationController::class, 'downloadTicket'])->name('reservations.downloadTicket');




Route::get('/salles/{salle}/projections', [PublicController::class, 'projectionsParSalle'])->name('projections.par.salle');


Route::get('public/projections/index', [PublicController::class, 'projections'])->name('public.projections.index');



Route::get('public/tarifs', [PublicController::class, 'tarifs'])->name('public.tarifs');





require __DIR__.'/auth.php';

Route::get('/test', function () {
    return view('test');
});

Route::get('hometest', function () {
    return view('hometest');
})->name('hometest');

