<?php

namespace App\Http\Controllers;

use App\Models\Agendamentos;
use App\Http\Requests\StoreAgendamentosRequest;
use App\Http\Requests\UpdateAgendamentosRequest;
use App\Models\Salas;
use App\Models\User;
// use Illuminate\Container\Attributes\Auth;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use PHPUnit\Metadata\Uses;

class AgendamentosController extends Controller
{
    // **
    // * Show the page Agendamentos
    // **
    public function create()
    {
        $salas = Salas::all();
        return view('agendamento', compact('salas'));
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $agendamentos = Agendamentos::with('sala', 'usuario')->get();
        return view('listarAgendamento', compact('agendamentos'));
        $user = Auth::user();

        if ($user->Tipo == 'Administrador') {
            // Para administradores, obter todos os agendamentos com as relações de sala e usuário
            $agendamentos = Agendamentos::with('sala', 'usuario')->get();
        } else {
            // Para usuários normais, obter apenas os agendamentos que eles fizeram, com as relações
            $agendamentos = Agendamentos::with('sala', 'usuario')
                ->where('usuario_id', $user->id)
                ->get();
        }

        return view('listarAgendamentos', compact('agendamentos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {

            $fields = $request->validate([
                'sala_id' => ['required', 'integer', 'exists:salas,id'],
                'usuario_id' => ['required', 'integer', 'exists:users,id'],
                'tipo_evento' => ['required', 'string', 'max:255'],
                'data' => ['required', 'date'],
                'horario_inicio' => ['required', 'date_format:H:i'],
                'horario_termino' => ['required', 'date_format:H:i', 'after:horario_inicio'],
                'recorrente' => ['nullable', 'boolean'],
                'status' => ['nullable', 'string']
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
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Erro ao criar agendamento: ' . $th->getMessage()], 500);
        }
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
     * Mostrar um agendamento especifico para editar
     */

     public function edit($id)
{
    $agendamento = Agendamentos::findOrFail($id);
    $salas = Salas::all(); // Se você tiver um modelo de sala

    return view('editarAgendamento', compact('agendamento', 'salas'));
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
