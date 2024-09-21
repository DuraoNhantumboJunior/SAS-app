<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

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
    // Route::get('/listarUtilizadores',[UsersController::class, 'allUsers']);
});

Route::get('/listarUtilizadores', [UsersController::class, 'allUsers'])->middleware(['auth', 'verified'])->name('listarUtilizadores');

Route::get('/listarAgendamento', function () {
    return view('listarAgendamento');
})->middleware(['auth', 'verified'])->name('listarAgendamento');

Route::get('/listarSalas', function () {
    return view('listarSalas');
})->middleware(['auth', 'verified'])->name('listarSalas');

Route::get('/registarSalas', function () {
    return view('registarSalas');
})->middleware(['auth', 'verified'])->name('registarSalas');

Route::get('/agendamento', function () {
    return view('agendamento');
})->middleware(['auth', 'verified'])->name('agendamento');



require __DIR__ . '/auth.php';
