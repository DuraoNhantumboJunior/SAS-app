@if(Auth::user()->Tipo == 'Administrador')
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Registar Salas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 border-l border-r border-x-blue-500">
                <main class="w-full border-l border-r border-x-yellow-300" >
                <div class="mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10">
                

                    <div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow-lg">
                        <h2 class="text-2xl font-bold mb-6 text-gray-800">Registar Salas</h2>
                        <form method="post">
                            <div class="mb-2">
                                <label fAor="nome" class="block text-gray-700">Nome</label>
                                <input type="text" id="nome" name="nome" placeholder="Dige o nome da sala" class="dark:text-black mt-1 block w-full px-3 py-2  border  rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                            </div>
                            <div class="mb-2">
                                <label for="tipo" class="block text-gray-700">Tipo</label>
                                <select id="tipo" name="tipo" class="mt-1 block w-full px-3 py-2 dark:text-black border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                                    <option class="dark:text-black" value="">Selecione</option>
                                    <option class="dark:text-black" value="sala de aulas">Sala de aulas</option>
                                    <option class="dark:text-black" value="anfiteatro">Anfiteatro</option>
                                    <option class="dark:text-black" value="ginásio">Ginásio</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label for="capacidade" class="block text-gray-700">Capacidade</label>
                                <input type="number" id="capacidade" name="capacidade" class="mt-1 block w-full px-3 py-2 dark:text-black  bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                            </div>
                            <div class="mb-2">
                                <label for="horario_inicio" class="block text-gray-700">Horário de Início</label>
                                <input type="time" id="horario_inicio" name="horario_inicio" class="mt-1 block w-full px-3 py-2 dark:text-black bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                            </div>
                            <div class="mb-2">
                                <label for="horario_fim" class="block text-gray-700">Horário de Fim</label>
                                <input type="time" id="horario_fim" name="horario_fim" class="mt-1 block w-full px-3 py-2 dark:text-black bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                            </div>
                            <div class="mb-2">
                                <label for="descricao" class="block text-gray-700">Descrição</label>
                                <textarea id="descricao" name="descricao" class="mt-1 block w-full px-3 py-2 dark:text-black border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" rows="3" required></textarea>
                            </div>
                            <div>
                                <button type="submit" class="w-full px-4 py-2 bg-yellow-500 text-white rounded-md shadow-sm hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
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
@else
<script>
    window.location.href="listarSalas";
</script>
@endif