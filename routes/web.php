<?php

use App\Http\Controllers\AgendamentosController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalasController;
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

// Route::post('agendamento', [AgendamentosController::class,'store'])->middleware(['auth', 'verified'])->name('agendamento');

// Route::get('/listarAgendamento', function () {
//     return view('listarAgendamento');
// })->middleware(['auth', 'verified'])->name('listarAgendamento');

Route::get('/listarSalas', function () {
    return view('listarSalas');
})->middleware(['auth', 'verified'])->name('listarSalas');

Route::get('/registarSalas', function () {
    return view('registarSalas');
})->middleware(['auth', 'verified'])->name('registarSalas');

Route::get('/agendamento', [AgendamentosController::class, 'showAgendamento'])->middleware(['auth', 'verified'])->name('agendamento');
//Grupo de Rotas para Salas 
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/listarSalas', [SalasController::class, 'index'])
        ->name('listarSalas');
    // Route::get('registarSalas',[SalasController::class,'create'])
    //     ->name('registarSalas'); 
    Route::post('/registarSalas',[SalasController::class,'store']);   
});

//Rotas de Agendamntos 
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/agendamento', [AgendamentosController::class, 'create'])
        ->name('agendamento');
    Route::post('/agendamento', [AgendamentosController::class, 'store']);

    Route::get('/listarAgendamento', [AgendamentosController::class, 'index'])
        ->name('listarAgendamento');
});

require __DIR__ . '/auth.php';
