@if(Auth::user()->Tipo == 'Administrador')
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-700 dark:text-gray-200 leading-tight">
            | {{ __('Registar Salas') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                {{-- popup --}}
                <div id="popup" class="hidden fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-50">
                    <div class="relative bg-white px-6 pt-10 pb-8 shadow-xl ring-1 ring-gray-900/5 sm:mx-auto sm:max-w-lg sm:rounded-lg sm:px-10">
                        <div class="mx-auto max-w-md">
                            <div class="divide-y divide-gray-300/50">
                                <div class="space-y-6 py-8 text-base leading-7 text-gray-600 text-center">
                                    <p class="text-green-600 font-semibold text-lg">Sala Registrado com Sucesso!</p>
                                    <svg class="h-12 w-12 mx-auto fill-green-100 stroke-green-500 stroke-2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="11" />
                                        <path d="m8 13 2.165 2.165a1 1 0 0 0 1.521-.126L16 9" fill="none" />
                                    </svg>
                                    <p class="text-gray-500">A Para Fazer Agendamentos Active a Sala na lista de salas.</p>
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

                {{-- Popup de Conflito --}}
                <div id="conflictPopup" class="hidden fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-50">
                    <div class="relative bg-white px-6 pt-10 pb-8 shadow-xl ring-1 ring-gray-900/5 sm:mx-auto sm:max-w-lg sm:rounded-lg sm:px-10">
                        <div class="mx-auto max-w-md">
                            <div class="divide-y divide-gray-300/50">
                                <div class="space-y-6 py-8 text-base leading-7 text-gray-600 text-center">
                                    <p class="text-red-600 font-semibold text-lg">A sala já foi registada!</p>
                                    <p class="text-gray-500">Por Favor, verifique a lista de Salas.</p>
                                </div>
                                <div class="pt-8 text-center">
                                    <button id="conflictCloseButton" class="inline-block w-full px-4 py-2 bg-blue-600 text-white rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        Fechar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- /Popup de Conflito --}}
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <main class="w-full ">
                        <div class="mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10">
                            <div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow-lg">
                                <h2 class="text-2xl font-bold mb-6 text-gray-800">Registar Salas</h2>
                                <form method="post" action="{{ route('registarSalas')}}">
                                    @csrf
                                    <div class="mb-2">
                                        <label fAor="nome" class="block text-gray-700">Nome</label>
                                        <input type="text" id="nome" name="nome" placeholder="Dige o nome da sala" class="dark:text-black mt-1 block w-full px-3 py-2  border  rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                                    </div>
                                    <div class="mb-2">
                                        <label for="tipo" class="block text-gray-700">Tipo</label>
                                        <select id="tipo" name="tipo" class="mt-1 block w-full px-3 py-2 dark:text-black border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                                            <option class="dark:text-black" value="">Selecione</option>
                                            <option class="dark:text-black" value="Sala">Sala de aulas</option>
                                            <option class="dark:text-black" value="Anfiteatro">Anfiteatro</option>
                                            <option class="dark:text-black" value="Ginásio">Ginásio</option>
                                        </select>
                                    </div>
                                    <div class="flex hidden">
                                        <input value="{{Auth::user()->id }}" type="text" id="registado_por" name="registado_por" class="mt-1 block w-full px-3 py-2 dark:text-black  bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    </div>

                                    <div class="mb-2">
                                        <label for="capacidade" class="block text-gray-700">Capacidade</label>
                                        <input type="number" id="capacidade" name="capacidade" class="mt-1 block w-full px-3 py-2 dark:text-black  bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                                    </div>
                                    <!-- <div class="mb-2">
                                <label for="descricao" class="block text-gray-700">Descrição</label>
                                <textarea id="descricao" name="descricao" class="mt-1 block w-full px-3 py-2 dark:text-black border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" rows="3" required></textarea>
                            </div> -->
                                    <div>
                                        <button type="submit" class="w-full px-4 py-2 bg-blue-500 text-white rounded-md shadow-sm hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                                            Registar Sala
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </main>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const submitButton = document.querySelector('button[type="submit"]');
        const popup = document.getElementById('popup');
        const conflictPopup = document.getElementById('conflictPopup');
        const closeButton = document.getElementById('closeButton');
        const conflictCloseButton = document.getElementById('conflictCloseButton');

        submitButton.addEventListener('click', function(event) {
            event.preventDefault(); // Evitar o envio padrão do formulário

            const capacidadeInput = document.getElementById('capacidade');
            const capacidade = parseInt(capacidadeInput.value);

            if (capacidade <= 15) {
                alert('A capacidade deve ser sempre maior que 15.');
                return; // Não envia o formulário se a condição não for atendida
            }

            const form = event.target.closest('form');
            const formData = new FormData(form);

            fetch(form.action, {
                    method: form.method,
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest', // Para que o Laravel reconheça como uma requisição AJAX
                    },
                })
                .then(response => {
                    if (response.ok) {
                        // Se a criação da sala for bem-sucedida, mostrar o popup de sucesso
                        popup.classList.remove('hidden');
                    } else {
                        return response.json().then(data => {
                            if (data.message === 'Sala já existe') {
                                // Mostrar o popup de conflito
                                conflictPopup.classList.remove('hidden');
                            } else {
                                document.getElementById('mensagemErro').innerText = data.message || 'Erro ao registrar sala.';
                            }
                        });
                    }
                })
                .catch(error => {
                    console.error('Erro ao fazer a requisição:', error);
                });
        });

        closeButton.addEventListener('click', () => {
            window.location.href = '/registarSalas'; // Redireciona para outra página após fechar o popup
        });

        conflictCloseButton.addEventListener('click', () => {
            conflictPopup.classList.add('hidden'); // Fecha o popup de conflito
        });
    });
</script>



@else
<script>
    window.location.href = "listarSalas";
</script>
@endif