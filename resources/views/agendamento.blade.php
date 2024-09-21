<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-blue-700 dark:text-yellow-400 leading-tight">
            {{ __('Marcar Agendamento') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-blue-900 dark:text-white">
                   <!-- Main -->
            <main class="flex-1 p-4 md:p-6 2xl:p-10">
                <div class="max-w-md mx-auto  bg-blue-50 dark:bg-blue-400 p-8 rounded-lg shadow-lg">
                    <h2 class="text-2xl font-bold mb-6 text-black dark:text-yellow-300">Marcar Agendamentos</h2>
                    <form method="post" action="">
                        <div class="mb-4">
                            <label for="tipo" class="block text-gray-700 dark:text-white">Nome</label>
                            <select id="tipo" name="tipo" class="dark:text-black border-blue-500 dark:border-yellow-400 dark:text-gray-300 focus:border-blue-500 focus:ring-indigo-500 dark:focus:ring-yellow-400 rounded-md mt-1 block w-full px-3 py-2  dark:bg-gray-800 border border-gray-300 dark:border-gray-700 shadow-sm">
                                <option>Selecione</option>
                                <option value="tipo1">Sala de aulas</option>
                                <option value="tipo2">Anfiteatro</option>
                                <option value="tipo3">Tipo 3</option>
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
                            <label for="horario_fim" class="block text-gray-700 dark:text-white">Horário de Fim</label>
                            <input type="time" id="horario_fim" name="horario_fim" class="mt-1 block w-full px-3 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-md focus:ring-blue-500 dark:focus:ring-yellow-400">
                        </div>
                        <div>
                            <button type="submit" class="w-full px-4 py-2 bg-blue-600 dark:bg-yellow-500 text-white rounded-md shadow-sm hover:bg-blue-700 dark:hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:focus:ring-yellow-600">
                                Marcar
                            </button>
                        </div>
                    </form>
                </div>
            </main>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
