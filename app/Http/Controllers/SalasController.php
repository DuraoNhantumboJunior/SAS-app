<?php

namespace App\Http\Controllers;

use App\Models\Salas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SalasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $salas = Salas::all();
        
        return view('listarSalas', compact('salas'));
    }

    /**
     * Display a listing of the resource.
     */
    public function create()
    {
        return view('registarSalas');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // Validação dos campos
    $fields = $request->validate([
        'nome' => 'required|string|max:255',
        'tipo' => 'required|string|max:255',
        'capacidade' => 'required|integer',
        'registado_por' => 'required|exists:users,id'
    ]);

    // Verificar se já existe uma sala com o mesmo nome e tipo
    $salaExistente = Salas::where('nome', $fields['nome'])
                          ->where('tipo', $fields['tipo'])
                          ->first();

    // Se a sala já existir, retornar uma resposta de erro
    if ($salaExistente) {
        return response()->json(['message' => 'Sala já existe'], 409); // 409 Conflict
    }

    // Criar nova sala se não existir
    $sala = Salas::create($fields);
    
    return response()->json(['message' => 'Sala criada com sucesso'], 201);
}


    /**
     * Display the specified resource.
     */
    public function show(Salas $salas, $id)
    {
        $salas = Salas::find($id);

        return response()->json($salas, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(Request $request, Salas $salas)
    // {
    //     $fields = $request->validate([
    //         'nome' => 'required|string|max:255',
    //         'tipo' => 'required|string|max:255',
    //         'capacidade' => 'required|integer',
    //         'registado_por' => 'required|exists:users,id'
    //     ]);

    //     $salas->update($fields);
    //     return response()->json(['message' => 'Sala actualizada com sucesso'], 200);
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Salas $salas)
    {
        $salas->delete();
        return response()->json(['message' => 'Sala excluída com sucesso'], 200);
    }

    public function alterarEstado($id)
{
    // Encontrar a sala pelo ID
    $sala = Salas::findOrFail($id);
    
    // Alternar o estado da sala
    if ($sala->estado == 'Activa') {
        $sala->estado = 'Desativa';
    } else {
        $sala->estado = 'Activa';
    }

    // Salvar a mudança
    $sala->save();

    // Redirecionar ou retornar uma resposta de sucesso
    return redirect()->route('listarSalas')->with('success', 'Estado da sala alterado com sucesso.');
}

public function edit($id)
{
    // Encontrar a sala pelo ID
    $sala = Salas::findOrFail($id);

    // Exibir o formulário de edição com os dados da sala
    return view('editarSala', compact('sala'));
}

public function update(Request $request, $id): RedirectResponse
{
    try {
        // Validação dos campos
        $fields = $request->validate([
            'nome' => 'required|string|max:255',
            'tipo' => 'required|string|max:255',
            'capacidade' => 'required|integer',
            'estado' => 'required|string|in:Activa,Desativa',
            'registado_por' => 'required|exists:users,id'
        ]);

        // Encontrar a sala pelo ID
        $sala = Salas::findOrFail($id);

        // Atualizar os dados da sala
        $sala->update($fields);

        // Redirecionar após a atualização com uma mensagem de sucesso
        return redirect()->route('listarSalas')->with('status', 'Sala atualizada com sucesso.');

    } catch (\Exception $e) {
        // Capturar qualquer exceção que ocorra e redirecionar de volta com a mensagem de erro
        return redirect()->back()->withErrors(['error' => 'Erro ao atualizar a sala: ' . $e->getMessage()]);
    }
}


}
