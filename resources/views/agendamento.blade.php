<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-500 dark:text-blue-700 leading-tight">
            | {{ __('Marcar Agendamento') }}
        </h2>
    </x-slot>

    <div class="pt-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p- text-blue-900 dark:text-white">
                   <!-- Main -->
            <main class="flex-1 p-4 md:p-6 2xl:p-10">
                <div class="max-w-md mx-auto dark:bg-blue-400 p-8 rounded-lg shadow-lg">
                    <h2 class="text-2xl font-bold mb-6 text-gray-700 dark:text-yellow-300">Marcar Agendamentos</h2>
                    <form method="post" action="">
                        <div class="mb-4">
                            <label for="tipo" class="block text-gray-700 dark:text-white">Nome</label>
                            <select id="tipo" name="tipo" class="dark:text-gray-300 focus:border-blue-100 focus:ring-indigo-100  rounded-md mt-1 block w-full px-3 py-2  dark:bg-gray-800 border border-gray-300 dark:border-gray-700 shadow-sm">
                                <option>Selecione</option>
                                <option value="tipo1">Sala de aulas</option>
                                <option value="tipo2">Anfiteatro</option>
                                <option value="tipo3">Tipo 3</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="tipo" class="block text-gray-700 dark:text-white">Tipo Evento</label>
                            <select id="tipo" name="tipo" class=" dark:text-gray-300 focus:border-blue-100 focus:ring-indigo-100 dark:focus:ring-yellow-400 rounded-md mt-1 block w-full px-3 py-2  dark:bg-gray-800 border border-gray-300 dark:border-gray-700 shadow-sm">
                                <option>Selecione</option>
                                <option value="tipo_aula">Aulas</option>
                                <option value="tipo_palestra">Palestras</option>
                                <option value="tipo_workshop">Workshops</option>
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
                        <div class="flex items-center mb-4">
                            <input id="default-checkbox" type="checkbox" value="" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                            <label for="default-checkbox" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Recorrente</label>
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
