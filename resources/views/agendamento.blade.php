<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-500 dark:text-blue-700 leading-tight">
            | {{ __('Marcar Agendamento') }}
        </h2>
    </x-slot>

    <div class="pt-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                {{-- popup --}}
                <div id="popup" class="hidden fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-50">
                    <div class="relative bg-white px-6 pt-10 pb-8 shadow-xl ring-1 ring-gray-900/5 sm:mx-auto sm:max-w-lg sm:rounded-lg sm:px-10">
                        <div class="mx-auto max-w-md">
                            <div class="divide-y divide-gray-300/50">
                                <div class="space-y-6 py-8 text-base leading-7 text-gray-600 text-center">
                                    <p class="text-green-600 font-semibold text-lg">Agendamento Marcado com Sucesso!</p>
                                    <svg class="h-12 w-12 mx-auto fill-green-100 stroke-green-500 stroke-2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="11" />
                                        <path d="m8 13 2.165 2.165a1 1 0 0 0 1.521-.126L16 9" fill="none" />
                                    </svg>
                                    <p class="text-gray-500">Seu agendamento foi registrado com sucesso.</p>
                                </div>
                                <div class="pt-8 text-center">
                                    <button id="closeButton" class="inline-block w-full px-4 py-2 bg-blue-600 text-white rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        Fechar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- /popup --}}
                <div class="p- text-blue-900 dark:text-white">
                    <!-- Main -->
                    <main class="flex-1 p-4 md:p-6 2xl:p-10">
                        <div class="max-w-md mx-auto dark:bg-blue-400 p-8 rounded-lg shadow-lg">
                            <h2 class="text-2xl font-bold mb-6 text-gray-700 dark:text-yellow-300">Marcar Agendamentos</h2>
                            <form id="agendamentoForm" method="POST" action="{{ route('agendamento') }}">
                                @csrf

                                <div class="mb-4">
                                    <label for="sala" class="block text-gray-700 dark:text-white">Nome da Sala:</label>
                                    <select id="sala" name="sala" class="dark:text-gray-300 focus:border-blue-100 focus:ring-indigo-100 rounded-md mt-1 block w-full px-3 py-2 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 shadow-sm" onchange="atualizarTipoSala()">
                                        <option value="">Selecione</option>
                                        @foreach($salas as $sala)
                                        @if($sala->estado == 'Activa')
                                        <option value="{{ $sala->id }}" data-tipo="{{ $sala->tipo }}" data-capacidade="{{ $sala->capacidade }}" data-salaId="{{ $sala->id}}">{{ $sala->nome }}</option>
                                        @endif
                                        @endforeach
                                    </select>
                                    
                                </div>

                                <div class="flex hidden">
                                    <input id="sala_id" name="sala_id" type="text" readonly>
                                    <input type="text" name="usuario_id" id="usuario_id" value="{{Auth::user()->id }}">
                                </div>

                                <div class="mb-4">
                                <label for="lugares" class="block text-gray-700 dark:text-white">Lugares</label>
                                <input type="text" id="lugares" name="lugares" class="dark:text-gray-300 focus:border-blue-100 focus:ring-indigo-100 rounded-md mt-1 block w-full px-3 py-2 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 shadow-sm" readonly>
                                </div>

                                <div class="mb-4">
                                    <label for="tipo" class="block text-gray-700 dark:text-white">Tipo de sala</label>
                                    <input type="text" id="tipo" name="tipo" class="dark:text-gray-300 focus:border-blue-100 focus:ring-indigo-100 rounded-md mt-1 block w-full px-3 py-2 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 shadow-sm" readonly>
                                </div>

                                <div class="mb-4">
                                    <label for="tipo" class="block text-gray-700 dark:text-white">Tipo Evento</label>
                                    <select id="tipo_evento" name="tipo_evento" class=" dark:text-gray-300 focus:border-blue-100 focus:ring-indigo-100 dark:focus:ring-yellow-400 rounded-md mt-1 block w-full px-3 py-2  dark:bg-gray-800 border border-gray-300 dark:border-gray-700 shadow-sm">
                                        <option>Selecione</option>
                                        <option value="Aula">Aulas</option>
                                        <option value="Palestra">Palestras</option>
                                        <option value="Workshop">Workshops</option>
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label for="data" class="block text-gray-700 dark:text-white">Data:</label>
                                    <input type="date" id="data" name="data" class="mt-1 block w-full px-3 py-2  dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-md focus:ring-blue-500 dark:focus:ring-yellow-400">
                                </div>
                                <div class="mb-4">
                                    <label for="horario_inicio" class="block text-gray-700 dark:text-white">Horário de Início</label>
                                    <input type="time" id="horario_inicio" name="horario_inicio" class="mt-1 block w-full px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-md focus:ring-blue-500 dark:focus:ring-yellow-400">
                                </div>
                                <div class="mb-4">
                                    <label for="horario_termino" class="block text-gray-700 dark:text-white">Horário de Fim</label>
                                    <input type="time" id="horario_termino" name="horario_termino" class="mt-1 block w-full px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-md focus:ring-blue-500 dark:focus:ring-yellow-400">
                                </div>
                                @if(Auth::user()->Tipo == 'Administrador')
                                <div class="flex items-center mb-4">
                                    <input id="default-checkbox" type="checkbox" value="" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                    <label for="default-checkbox" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Recorrente</label>
                                </div>
                                @endif
                                <div>
                                    <button type="submit" id="btn" class="w-full px-4 py-2 bg-blue-600 dark:bg-yellow-500 text-white rounded-md shadow-sm hover:bg-blue-700 dark:hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:focus:ring-yellow-600">
                                        Marcar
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
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <script>
        const submit_btn = document.getElementById('btn');
        const popup = document.getElementById('popup');
        const closeButton = document.getElementById('closeButton');

        submit_btn.addEventListener('click', () => {
           popup.classList.remove('hidden');
        });

        closeButton.addEventListener('click', (event) => {
            popup.classList.add('hidden');
        });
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