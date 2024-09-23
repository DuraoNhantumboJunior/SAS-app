<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Editar Sala') }}
        </h2>
    </x-slot>

    <div class="pt-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- Formulário de Edição -->
                    <div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow-lg">
                        <h2 class="text-2xl font-bold mb-6 text-gray-800">Editar Dados da Sala {{ $sala->nome  }}</h2>
                        <form action="{{ route('salas.update', $sala->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Campo Nome -->
                            <div class="mb-2">
                                <label for="nome" class="block text-gray-700">Nome</label>
                                <input type="text" id="nome" name="nome" value="{{ old('nome', $sala->nome) }}" placeholder="Digite o nome da sala" class="dark:text-black mt-1 block w-full px-3 py-2 border rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                            </div>

                            <!-- Campo Tipo -->
                            <div class="mb-2">
                                <label for="tipo" class="block text-gray-700">Tipo</label>
                                <select id="tipo" name="tipo" class="mt-1 block w-full px-3 py-2 dark:text-black border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                                    <option class="dark:text-black" value="">Selecione</option>
                                    <option class="dark:text-black" value="Sala" {{ $sala->tipo == 'Sala' ? 'selected' : '' }}>Sala de aulas</option>
                                    <option class="dark:text-black" value="Anfiteatro" {{ $sala->tipo == 'Anfiteatro' ? 'selected' : '' }}>Anfiteatro</option>
                                    <option class="dark:text-black" value="Ginásio" {{ $sala->tipo == 'Ginásio' ? 'selected' : '' }}>Ginásio</option>
                                </select>
                            </div>

                            <!-- Campo Capacidade -->
                            <div class="mb-2">
                                <label for="capacidade" class="block text-gray-700">Capacidade</label>
                                <input type="number" id="capacidade" name="capacidade" value="{{ old('capacidade', $sala->capacidade) }}" class="mt-1 block w-full px-3 py-2 dark:text-black bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                            </div>

                            <!-- Campo Registado por (escondido) -->
                            <div class="flex hidden">
                                <input value="{{ Auth::user()->id }}" type="text" id="registado_por" name="registado_por" class="mt-1 block w-full px-3 py-2 dark:text-black bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                <input type="text" value="{{ $sala->estado}}" id="estado" name="estado">
                            </div>

                            <!-- Botão de Enviar -->
                            <div>
                                <button type="submit" class="w-full px-4 py-2 bg-blue-500 text-white rounded-md shadow-sm hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                                    Atualizar Sala
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
