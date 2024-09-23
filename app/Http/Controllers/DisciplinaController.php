<?php

namespace App\Http\Controllers;

use App\Models\Disciplina;
use Illuminate\Http\Request;

class DisciplinaController extends Controller
{
    public function index()
    {
        $disciplinas = Disciplina::all();
        return response()->json($disciplinas);
    }

    public function store(Request $request)
    {
        $disciplina = Disciplina::create($request->all());
        return response()->json($disciplina, 201);
    }

    public function show($id)
    {
        $disciplina = Disciplina::findOrFail($id);
        return response()->json($disciplina);
    }

    public function update(Request $request, $id)
    {
        $disciplina = Disciplina::findOrFail($id);
        $disciplina->update($request->all());
        return response()->json($disciplina);
    }

    public function destroy($id)
    {
        Disciplina::destroy($id);
        return response()->json(null, 204);
    }
}
