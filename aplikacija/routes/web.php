<?php

use App\Http\Controllers\IgracController;
use App\Http\Controllers\IzvestajController;
use App\Http\Controllers\KlubController;
use App\Http\Controllers\MojNalogController;
use App\Http\Controllers\NalogAkcijaController;
use App\Http\Controllers\NalogController;
use App\Http\Controllers\OdlukaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth()->user()->jeDirektor()) {
        return redirect()->route('igraci.index');
    }

    return redirect()->route('moji-nalozi.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/moji-nalozi', [MojNalogController::class, 'index'])->name('moji-nalozi.index');
    Route::get('/moji-nalozi/{nalog}', [MojNalogController::class, 'edit'])->name('moji-nalozi.edit');
    Route::post('/moji-nalozi/{nalog}/nacrt', [MojNalogController::class, 'nacrt'])->name('moji-nalozi.nacrt');
    Route::post('/moji-nalozi/{nalog}/predaj', [MojNalogController::class, 'predaj'])->name('moji-nalozi.predaj');
    Route::get('/moji-nalozi/{nalog}/potvrda', [MojNalogController::class, 'potvrda'])->name('moji-nalozi.potvrda');

    Route::post('/igraci/{igrac}/nalozi', [NalogAkcijaController::class, 'store'])->name('igraci.nalozi.store');
    Route::post('/nalozi/{nalog}/otkazi', [NalogAkcijaController::class, 'otkazi'])->name('nalozi.otkazi');
    Route::post('/igraci/{igrac}/odluka', [OdlukaController::class, 'store'])->name('igraci.odluka');

    Route::resource('klubovi', KlubController::class)->parameters(['klubovi' => 'klub']);
    Route::resource('igraci', IgracController::class)->parameters(['igraci' => 'igrac']);
    Route::resource('nalozi', NalogController::class)->parameters(['nalozi' => 'nalog']);
    Route::resource('izvestaji', IzvestajController::class)->parameters(['izvestaji' => 'izvestaj']);
});
