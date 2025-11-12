<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('doctores', App\Http\Controllers\DoctorController::class)
     ->parameters(['doctores' => 'doctor']);

    Route::resource('pacientes', PacienteController::class);
    Route::resource('citas', CitaController::class);

    Route::get('/doctores-pdf', [DoctorController::class, 'reportePDF'])->name('doctores.pdf');
});

require __DIR__.'/auth.php';
