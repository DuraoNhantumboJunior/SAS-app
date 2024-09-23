<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use Illuminate\Http\Request;

class HorarioController extends Controller
{
    public function indexP()
    {
        $horarios = Horario::with('disciplina', 'sala')->get();
        return response()->json($horarios);
    }

    public function index(){
        view('horario');
    }

    public function store(Request $request)
    {
        $horario = Horario::create($request->all());
        return response()->json($horario, 201);
    }

    public function show($id)
    {
        $horario = Horario::with('disciplina', 'sala')->findOrFail($id);
        return response()->json($horario);
    }

    public function update(Request $request, $id)
    {
        $horario = Horario::findOrFail($id);
        $horario->update($request->all());
        return response()->json($horario);
    }

    public function destroy($id)
    {
        Horario::destroy($id);
        return response()->json(null, 204);
    }
}
