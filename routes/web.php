<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MembreController;
use App\Http\Controllers\TontineController;
use App\Http\Controllers\CotisationController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\OrganisateurController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('organisateur.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    Route::get('/tontines', [AdminController::class, 'tontinesIndex'])->name('tontines.index');
    Route::get('/tontines/create', [AdminController::class, 'tontinesCreate'])->name('tontines.create');
    Route::post('/tontines', [AdminController::class, 'tontinesStore'])->name('tontines.store');
    Route::get('/tontines/{tontine}', [AdminController::class, 'tontinesShow'])->name('tontines.show');
    Route::get('/tontines/{tontine}/edit', [AdminController::class, 'tontinesEdit'])->name('tontines.edit');
    Route::put('/tontines/{tontine}', [AdminController::class, 'tontinesUpdate'])->name('tontines.update');
    Route::delete('/tontines/{tontine}', [AdminController::class, 'tontinesDestroy'])->name('tontines.destroy');
    
    Route::get('/membres', [AdminController::class, 'membresIndex'])->name('membres.index');
    Route::get('/membres/create', [AdminController::class, 'membresCreate'])->name('membres.create');
    Route::post('/membres', [AdminController::class, 'membresStore'])->name('membres.store');
    Route::get('/membres/{membre}', [AdminController::class, 'membresShow'])->name('membres.show');
    Route::get('/membres/{membre}/edit', [AdminController::class, 'membresEdit'])->name('membres.edit');
    Route::put('/membres/{membre}', [AdminController::class, 'membresUpdate'])->name('membres.update');
    Route::delete('/membres/{membre}', [AdminController::class, 'membresDestroy'])->name('membres.destroy');
    
    Route::get('/cotisations', [AdminController::class, 'cotisationsIndex'])->name('cotisations.index');
    Route::get('/cotisations/create', [AdminController::class, 'cotisationsCreate'])->name('cotisations.create');
    Route::post('/cotisations', [AdminController::class, 'cotisationsStore'])->name('cotisations.store');
    Route::get('/cotisations/{cotisation}', [AdminController::class, 'cotisationsShow'])->name('cotisations.show');
    Route::delete('/cotisations/{cotisation}', [AdminController::class, 'cotisationsDestroy'])->name('cotisations.destroy');
    
    Route::get('/tours', [AdminController::class, 'toursIndex'])->name('tours.index');
    Route::get('/tours/create', [AdminController::class, 'toursCreate'])->name('tours.create');
    Route::post('/tours', [AdminController::class, 'toursStore'])->name('tours.store');
    Route::get('/tours/{tour}', [AdminController::class, 'toursShow'])->name('tours.show');
    Route::delete('/tours/{tour}', [AdminController::class, 'toursDestroy'])->name('tours.destroy');
    
    Route::get('/organisateurs', [AdminController::class, 'organisateursIndex'])->name('organisateurs.index');
});

Route::middleware(['auth', 'role:organisateur'])->prefix('organisateur')->name('organisateur.')->group(function () {
    Route::get('/dashboard', [OrganisateurController::class, 'dashboard'])->name('dashboard');
    Route::resource('tontines', TontineController::class);
    Route::resource('membres', MembreController::class);
    Route::resource('cotisations', CotisationController::class);
    Route::resource('tours', TourController::class);
});

require __DIR__.'/auth.php';
