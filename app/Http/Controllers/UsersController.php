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
}
