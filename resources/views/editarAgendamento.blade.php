<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-500 dark:text-white leading-tight">
            {{ __('Editar Agendamento') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <main class="flex-1 p-4 md:p-6 2xl:p-10">
                        <div class="max-w-md mx-auto dark:bg-blue-400 p-8 rounded-lg shadow-lg">
                            <h2 class="text-2xl font-bold mb-6 text-gray-700 dark:text-yellow-300">Editar Agendamento</h2>
                            <form id="agendamentoForm" method="POST" action="{{ route('agendamentos.update', $agendamento->id) }}">
                                @csrf
                                @method('PUT')

                                <div class="mb-4">
                                    <label for="sala" class="block text-gray-700 dark:text-white">Nome da Sala:</label>
                                    <select id="sala" name="sala_id" class="dark:text-gray-300 focus:border-blue-100 focus:ring-indigo-100 rounded-md mt-1 block w-full px-3 py-2 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 shadow-sm">
                                        <option value="">Selecione</option>
                                        @foreach($salas as $sala)
                                        @if($sala->estado == 'Activa')
                                        <option value="{{ $sala->id }}" {{ $sala->id == $agendamento->sala_id ? 'selected' : '' }}>{{ $sala->nome }}</option>
                                        @endif
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label for="lugares" class="block text-gray-700 dark:text-white">Lugares</label>
                                    <input type="text" id="lugares" name="lugares" value="{{ $sala->lugares }}" class="dark:text-gray-300 focus:border-blue-100 focus:ring-indigo-100 rounded-md mt-1 block w-full px-3 py-2 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 shadow-sm" readonly>
                                </div>

                                <div class="mb-4">
                                    <label for="tipo" class="block text-gray-700 dark:text-white">Tipo de sala</label>
                                    <input type="text" id="tipo" name="tipo" value="{{ $agendamento->tipo }}" class="dark:text-gray-300 focus:border-blue-100 focus:ring-indigo-100 rounded-md mt-1 block w-full px-3 py-2 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 shadow-sm" readonly>
                                </div>

                                <div class="mb-4">
                                    <label for="tipo_evento" class="block text-gray-700 dark:text-white">Tipo Evento</label>
                                    <select id="tipo_evento" name="tipo_evento" class="dark:text-gray-300 focus:border-blue-100 focus:ring-indigo-100 dark:focus:ring-yellow-400 rounded-md mt-1 block w-full px-3 py-2 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 shadow-sm">
                                        <option value="">Selecione</option>
                                        <option value="Aula" {{ $agendamento->tipo_evento == 'Aula' ? 'selected' : '' }}>Aulas</option>
                                        <option value="Palestra" {{ $agendamento->tipo_evento == 'Palestra' ? 'selected' : '' }}>Palestras</option>
                                        <option value="Workshop" {{ $agendamento->tipo_evento == 'Workshop' ? 'selected' : '' }}>Workshops</option>
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label for="data" class="block text-gray-700 dark:text-white">Data:</label>
                                    <input type="date" id="data" name="data" value="{{ $agendamento->data }}" class="mt-1 block w-full px-3 py-2 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-md focus:ring-blue-500 dark:focus:ring-yellow-400" required>
                                </div>

                                <div class="mb-4">
                                    <label for="horario_inicio" class="block text-gray-700 dark:text-white">Horário de Início</label>
                                    <input type="time" id="horario_inicio" name="horario_inicio" value="{{ $agendamento->horario_inicio }}" class="mt-1 block w-full px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-md focus:ring-blue-500 dark:focus:ring-yellow-400" required>
                                </div>

                                <div class="mb-4">
                                    <label for="horario_termino" class="block text-gray-700 dark:text-white">Horário de Término</label>
                                    <input type="time" id="horario_termino" name="horario_termino" value="{{ $agendamento->horario_termino }}" class="mt-1 block w-full px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-md focus:ring-blue-500 dark:focus:ring-yellow-400" required>
                                </div>
                                <div>
                                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 dark:bg-yellow-500 text-white rounded-md shadow-sm hover:bg-blue-700 dark:hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:focus:ring-yellow-600">
                                        Atualizar
                                    </button>
                                    <div id="mensagemErro" class="text-red-500"></div>
                                </div>
                            </form>
                        </div>
                    </main>

                </div>
            </div>
        </div>
    </div>
    <script>

function atualizarTipoSala() {
    const salaSelect = document.getElementById('sala');
    const salaLugares = document.getElementById('lugares');
    const salaId = document.getElementById('sala_id');
    const tipoInput = document.getElementById('tipo');

    const selectedOption = salaSelect.options[salaSelect.selectedIndex];
    
    if (selectedOption.value) {
        tipoInput.value = selectedOption.getAttribute('data-tipo');
        salaLugares.value = selectedOption.getAttribute('data-capacidade');
        salaId.value= selectedOption.getAttribute('data-salaID');
    } else {
        tipoInput.value = '';
        salaLugares.value= '';
        salaId.value='';
    }
}

        document.getElementById('agendamentoForm').addEventListener('submit', function(event) {
            const data = document.getElementById('data').value;
            const horario_inicio = document.getElementById('horario_inicio').value;
            const horario_termino = document.getElementById('horario_termino').value;

            // Limpar mensagem de erro
            document.getElementById('mensagemErro').innerText = '';

            // Validação básica para garantir que os horários sejam preenchidos corretamente
            if (new Date(`${data}T${horario_termino}`) <= new Date(`${data}T${horario_inicio}`)) {
                document.getElementById('mensagemErro').innerText = 'O horário de término deve ser maior que o horário de início.';
                event.preventDefault(); // Evitar o envio do formulário
                return;
            }
        });
    </script>
</x-app-layout>