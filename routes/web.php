<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommuneController;
use App\Http\Controllers\HopitalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NouveauneController;
use App\Http\Controllers\DeclarationnaissanceController;

Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/texte', function () {
    return view('nav');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('declarations', DeclarationnaissanceController::class);
    Route::resource('communes', CommuneController::class);
    Route::resource('hopitaux', HopitalController::class);
    Route::resource('nouveaunes', NouveauneController::class);

// Route pour afficher l’extrait
Route::get('/extraits/{id}', [DeclarationnaissanceController::class, 'show'])->name('extraits.show');

});

require __DIR__.'/auth.php';
