<?php

use App\Http\Controllers\AgendamentosController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalasController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::get('/listarUtilizadores', [UsersController::class, 'allUsers'])
    ->middleware(['auth', 'verified'])
    ->name('listarUtilizadores');
    // Mudar o estado da sala 
    Route::patch('/user/{id}/estado', [UsersController::class, 'alterarEstado'])
        ->name('user.estado');


Route::get('/listarSalas', function () {
    return view('listarSalas');
})->middleware(['auth', 'verified'])->name('listarSalas');

Route::get('/registarSalas', function () {
    return view('registarSalas');
})->middleware(['auth', 'verified'])->name('registarSalas');

Route::get('/agendamento', [AgendamentosController::class, 'showAgendamento'])->middleware(['auth', 'verified'])->name('agendamento');


//Grupo de Rotas para Salas 
Route::middleware(['auth', 'verified'])->group(function () {

    // Listar as salas do sistema 
    Route::get('/listarSalas', [SalasController::class, 'index'])
        ->name('listarSalas');

    // Armazenar uma sala 
    Route::post('/registarSalas', [SalasController::class, 'store']);

    // Mudar o estado da sala 
    Route::patch('/salas/{id}/estado', [SalasController::class, 'alterarEstado'])
        ->name('sala.estado');

    // Busacar a sala especiifica para editar 
    Route::get('/salas/{id}/edit', [SalasController::class, 'edit'])
        ->name('salas.edit');

    // Editar a sala selecionada 
    Route::put('/salas/{id}', [SalasController::class, 'update'])
        ->name('salas.update');
});

//Rotas de Agendamntos 
Route::middleware(['auth', 'verified'])->group(function () {

    // Criar um agendamento 
    Route::get('/agendamento', [AgendamentosController::class, 'create'])
        ->name('agendamento');

    // Armazenar um agendamento
    Route::post('/agendamento', [AgendamentosController::class, 'store']);

    // Listar os agendamentos
    Route::get('/listarAgendamento', [AgendamentosController::class, 'index'])
        ->name('listarAgendamento');

    // Buscar o agendamento para editar 
    Route::get('/agendamentos/{id}/edit', [AgendamentosController::class, 'edit'])
        ->name('agendamentos.edit');

    // Editar o agendamento 
    Route::put('/agendamentos/{id}', [AgendamentosController::class, 'update'])
        ->name('agendamentos.update');
});

//Rotas de Hoarario 
Route::middleware(['auth', 'verified'])->group(function () {
// Mostrar horarios
Route::get('/horario', [HorarioController::class, 'index'])
->name('horario');
    
});

//Rotas de DashBoard
Route::middleware(['auth', 'verified'])->group(function () {
    // Mostrar dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');
        
    });


require __DIR__ . '/auth.php';
