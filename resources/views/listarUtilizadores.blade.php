<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Lista dos Utilizadores') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class=" dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 border-l border-r border-x-blue-300">
                   
                <div class="">
                    <div class="overflow-auto">
                        <table class="min-w-full border-b border-y-yellow-300">
                            <thead class="bg-gray-800 ">
                                <tr class="border-b border-y-yellow-300">
                                    <th class="w-1/3 text-left py-3 px-4 uppercase font-semibold text-sm">Nome</th>
                                    <th class="w-1/3 text-left py-3 px-4 uppercase font-semibold text-sm">Email</th>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Tipo</th>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Operacao</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700">
                            
                                    <tr class="border-b border-y-blue-300 dark:text-white">
                                        <td class="w-1/3 text-left py-3 px-4">utilizador_nome</td>
                                        <td class="w-1/3 text-left py-3 px-4">email</td>
                                        <td class="text-left py-3 px-4">tipo</td>
                                        <td class="text-left py-3 px-4">
                                            <button class="text-indigo-600 hover:text-indigo-900 mr-4">Editar</button>
                                            <button class="text-red-600 hover:text-red-900">Desativar</button></td>
                                    </tr>
                                
                            <tr>
                                <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Nenhum registo foi encontrado</td>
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
