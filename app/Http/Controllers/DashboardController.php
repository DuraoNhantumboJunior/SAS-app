<?php
namespace App\Http\Controllers;

use App\Models\Agendamentos;
use App\Models\Salas;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Puxando dados dos modelos
        $salas = Salas::all(); // Obtém todas as salas
        $agendamentos = Agendamentos::all(); // Obtém todos os agendamentos
        $users = User::all(); // Obtém todos os usuários

        // Obtém os agendamentos por mês
        $agendamentosPorMes = $this->agendamentosPorMes();

        // Passar os dados para a view do dashboard
        return view('dashboard', compact('salas', 'agendamentos', 'users', 'agendamentosPorMes'));
    }

    public function agendamentosPorMes()
    {
        $anoAtual = date('Y');

        // Contar agendamentos por mês
        $agendamentosPorMes = Agendamentos::selectRaw('MONTH(data) as mes, COUNT(*) as total')
            ->whereYear('data', $anoAtual)
            ->groupBy('mes')
            ->orderBy('mes')
            ->pluck('total', 'mes')
            ->toArray();

        // Criar um objeto para os resultados
        $resultados = new \stdClass();
        $meses = [
            1 => 'Janeiro',
            2 => 'Fevereiro',
            3 => 'Março',
            4 => 'Abril',
            5 => 'Maio',
            6 => 'Junho',
            7 => 'Julho',
            8 => 'Agosto',
            9 => 'Setembro',
            10 => 'Outubro',
            11 => 'Novembro',
            12 => 'Dezembro'
        ];

        // Preencher o objeto com os totais
        foreach ($meses as $mes => $nome) {
            $resultados->$nome = isset($agendamentosPorMes[$mes]) ? $agendamentosPorMes[$mes] : 0;
        }

        return $resultados; // Retornar o objeto ao invés de JSON
    }
}
