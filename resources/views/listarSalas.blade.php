<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Lista de Salas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 border-l border-r border-x-blue-300">
                   <!-- Main -->
            <div>
                    <div class=" overflow-auto">
                        <table class="min-w-full ">
                            <thead class="bg-gray-800 text-white uppercase">
                                <tr class="border-b border-y-yellow-300">
                                    <th class="w-1/3 text-left py-3 px-4 uppercase font-semibold text-sm">ID</th>
                                    <th class="w-1/3 text-left py-3 px-4 uppercase font-semibold text-sm">Nome</th>
                                    <th class="w-1/3 text-left py-3 px-4 uppercase font-semibold text-sm">capacidade</th>
                                    <th class="w-1/3 text-left py-3 px-4 uppercase font-semibold text-sm">Hora de inicio</th>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">hora de termino</th>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">estado</th>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Operacao</th>
                                </tr>
                            </thead>
                            <tbody class="dark:text-white border-b border-y-yellow-300">
                                    <tr>
                                        <td class="w-1/3 text-left py-3 px-4">sala_id</td>
                                        <td class="w-1/3 text-left py-3 px-4">nome</td>
                                        <td class="w-1/3 text-left py-3 px-4">capacidade</td>
                                        <td class="w-1/3 text-left py-3 px-4">hora_inicio</td>
                                        <td class="text-left py-3 px-4">hora_fim</td>
                                        <td class="text-left py-3 px-4">estado</td>
                                        <td class="text-left py-3 px-4">
                                            <button class="text-indigo-600 hover:text-indigo-900 mr-4">Editar</button>
                                            <button class="text-red-600 hover:text-red-900">Desativar</button>
                                        </td>
                                    </tr>
                                 
                        </tbody>
                    </table>
                </div>
            </div> 
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
