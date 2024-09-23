<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function allUsers()
    {
        $users = User::all();
        return view('listarUtilizadores', compact('users'));
    }

    public function alterarEstado($id)
    {
        // Encontrar a sala pelo ID
        $sala = User::findOrFail($id);
        
        // Alternar o estado da sala
        if ($sala->estado == 'Activo') {
            $sala->estado = 'Desativo';
        } else {
            $sala->estado = 'Activo';
        }
    
        // Salvar a mudança
        $sala->save();
    
        // Redirecionar ou retornar uma resposta de sucesso
        return redirect()->route('listarUtilizadores')->with('success', 'Estado da sala alterado com sucesso.');
    }
}
