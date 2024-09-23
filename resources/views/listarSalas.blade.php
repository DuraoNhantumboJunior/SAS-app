<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            | {{ __('Lista de Salas') }}
        </h2>
    </x-slot>

    <div class="pt-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100  ">
                    <!-- Main -->
                    <div>
                        <div class=" overflow-auto">
                            <table class="min-w-full ">
                                <thead class="bg-gray-400 text-white uppercase">
                                    <tr class="border-b ">
                                        <th class="w-1/3 text-left py-3 px-4 uppercase font-semibold text-sm">Ord.</th>
                                        <th class="w-1/3 text-left py-3 px-4 uppercase font-semibold text-sm">Nome</th>
                                        <th class="w-1/3 text-left py-3 px-4 uppercase font-semibold text-sm">capacidade</th>
                                        <th class="text-left py-3 px-4 uppercase font-semibold text-sm">estado</th>
                                        @if(Auth::user()->Tipo == 'Administrador')
                                        <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Operacao</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody class="dark:text-white border-b /border-y-yellow-300">
                                    @foreach($salas as $sala)
                                    <tr class="border-b border-y-gray-600">
                                        <td class="w-1/3 text-left py-3 px-4">{{ $sala->id }}</td>
                                        <td class="w-1/3 text-left py-3 px-4">{{ $sala->nome }}</td>
                                        <td class="w-1/3 text-left py-3 px-4">{{ $sala->capacidade }}</td>
                                        @if($sala->estado == 'Activa')
                                        <td class="text-left py-3 px-4 text-green-400">Disponível </td>
                                        @else
                                        <td class="text-left py-3 px-4 text-red-500">Indisponível</td>
                                        @endif

                                        @if(Auth::user()->Tipo == 'Administrador')
                                        <td class="text-left py-3 px-4">
                                            <button class="text-indigo-600 hover:text-indigo-900 mr-4">Editar</button>
                                            <form action="{{ route('sala.estado', $sala->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                @if($sala->estado == 'Activa')
                                                <button class="text-red-600 hover:text-red-900">Desativar</button>
                                                @else
                                                <button class="text-green-600 hover:text-green-900">Activar</button>
                                                @endif
                                            </form>
                                        </td>
                                    </tr>
                                    @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</x-app-layout>