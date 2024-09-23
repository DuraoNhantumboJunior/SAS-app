@if(Auth::user()->Tipo == 'Administrador')
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-700 dark:text-gray-200 leading-tight">
            | {{ __('Lista dos Utilizadores') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class=" dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-700 dark:text-gray-100 border-l border-r border-x-blue-300">
                   
                <div class="">
                    <div class="overflow-auto">
                        <table class="min-w-full">
                            <thead class="bg-gray-400 ">
                                <tr class="">
                                    <th class="w-1/3 text-left py-3 px-4 uppercase font-semibold text-sm">Nome</th>
                                    <th class="w-1/3 text-left py-3 px-4 uppercase font-semibold text-sm">Email</th>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Tipo</th>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Estado</th>
                                    <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Operação</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-700">
                            @foreach($users as $user)
                                    <tr class="border-b border-y-blue-300 dark:text-white">
                                        <td class="w-1/3 text-left py-3 px-4">{{ $user->name  }}</td>
                                        <td class="w-1/3 text-left py-3 px-4">{{ $user->email}}</td>
                                        <td class="text-left py-3 px-4">{{ $user->Tipo}}</td>
                                        <td class="text-left py-3 px-4">{{ $user->estado}}</td>
                                        <td class="text-left py-3 px-4">
                                            <button class="text-indigo-600 hover:text-indigo-900 mr-4"><a href="{{ route('profile.update') }}">Editar</a></button>
                                            @if(Auth::user()->id != $user->id)
                                            <form action="{{ route('user.estado', $user->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                @if($user->estado == 'Activo')
                                                <button class="text-red-600 hover:text-red-900">Desativar</button>
                                                @else
                                                <button class="text-green-600 hover:text-green-900">Activar</button>
                                                @endif
                                            </form>                                                               
                                        </td>
                                            @endif
                                    </tr>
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
@else
<script>
    window.location.href="agendamento";
</script>
@endif