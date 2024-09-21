<?php

namespace App\Http\Controllers;

use App\Models\Agendamentos;
use App\Http\Requests\StoreAgendamentosRequest;
use App\Http\Requests\UpdateAgendamentosRequest;
use Illuminate\Http\Request;

class AgendamentosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Agendamentos::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Verificar se já existe agendamento em conflito
        $fields = $request->validate([
            'sala_id' => 'required|integer|exists:salas,id',
            'usuario_id' => 'required|integer|exists:users,id',
            'tipo_evento' => 'required|string|max:255',
            'data' => 'required|date',
            'horario_inicio' => 'required|date_format:H:i',
            'horario_termino' => 'required|date_format:H:i|after:horario_inicio',
            'recorrente' => 'nullable|boolean',
            'status' => 'nullable|string'
        ]);
        $conflito = Agendamentos::where('sala_id', $request->sala_id)
            ->where('data', $request->data)
            ->where(function ($query) use ($request) {
                $query->whereBetween('horario_inicio', [$request->horario_inicio, $request->horario_termino])
                    ->orWhereBetween('horario_termino', [$request->horario_inicio, $request->horario_termino])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('horario_inicio', '<=', $request->horario_inicio)
                            ->where('horario_termino', '>=', $request->horario_termino);
                    });
            })
            ->exists();

        if ($conflito) {
            return response()->json(['message' => 'Conflito de agendamento!'], 400);
        }

        // Criar novo agendamento
        Agendamentos::create($fields);

        return response()->json(['message' => 'Agendamento criado com sucesso!'], 200);

    }

    /**
     * Display the specified resource.
     */
    public function show(Agendamentos $agendamentos, $id)
    {
        $agendamentos = Agendamentos::findOrFail($id);
        return response($agendamentos, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Agendamentos $agendamentos)
    {
        $fields = $request->validate([
            'sala_id' => 'required|integer|exists:salas,id',
            'usuario_id' => 'required|integer|exists:users,id',
            'tipo_evento' => 'required|string|max:255',
            'data' => 'required|date',
            'horario_inicio' => 'required|date_format:H:i',
            'horario_termino' => 'required|date_format:H:i|after:horario_inicio',
            'recorrente' => 'nullable|boolean',
            'status' => 'nullable|string'
        ]);
        $conflito = Agendamentos::where('sala_id', $request->sala_id)
            ->where('data', $request->data)
            ->where(function ($query) use ($request) {
                $query->whereBetween('horario_inicio', [$request->horario_inicio, $request->horario_termino])
                    ->orWhereBetween('horario_termino', [$request->horario_inicio, $request->horario_termino])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('horario_inicio', '<=', $request->horario_inicio)
                            ->where('horario_termino', '>=', $request->horario_termino);
                    });
            })
            ->exists();

        if ($conflito) {
            return response()->json(['message' => 'Conflito de agendamento!'], 400);
        }

        $agendamentos->update($fields);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Agendamentos $agendamentos, $id)
    {
        $agendamento = Agendamentos::findOrFail($id);

        $agendamento->delete();

        return response()->json(['message' => 'Eliminado com sucesso'], 200);
    }
}
