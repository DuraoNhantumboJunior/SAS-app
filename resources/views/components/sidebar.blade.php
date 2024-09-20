<div>
    <aside class="sidebar relative bg-sidebar h-screen w-64 hidden sm:block shadow-xl">
        <div class="p-6">
            <a href="index.html" class="text-3xl font-semibold hover:text-gray-300">
                <span class='font-bold italic text-white'>FET-<span class='text-cyan-500 font-light'>sas</span></span>
            </a>
        </div>
        <nav class="text-white text-base font-semibold pt-3">
            <a href="http://localhost/sas_mvc/" class="flex items-center active-nav-link text-white py-4 pl-6 nav-item">
                <i class="fas fa-tachometer-alt mr-3"></i>
                Dashboard
            </a>

            <!-- Dropdown Agendamento -->
            <div x-data="{ open: false }">
                <a href="javascript:void(0);" @click="open = !open" class="flex items-center text-white opacity-75 hover:opacity-100 py-4 pl-6 nav-item">
                    <i class="fas fa-sticky-note mr-1"></i>
                    Agendamento
                    <i class="fas fa-chevron-down ml-6"></i>
                </a>
                <div x-show="open" class="ml-8 space-y-2">
                    <a href="http://localhost/sas_mvc/Agendamento" class="block py-2 pl-4 text-sm text-white opacity-75 hover:opacity-100 nav-item">Marcar Agendamento</a>
                    <a href="http://localhost/sas_mvc/Agendamento/visualizaragendamento" class="block py-2 pl-4 text-sm text-white opacity-75 hover:opacity-100 nav-item">Listar Agendamentos</a>
                </div>
            </div>

            <!-- Dropdown Salas -->
            <div x-data="{ open: false }">
                <a href="javascript:void(0);" @click="open = !open" class="flex items-center text-white opacity-75 hover:opacity-100 py-4 pl-6 nav-item">
                    <i class="fas fa-table mr-1"></i>
                    Salas
                    <i class="fas fa-chevron-down ml-14"></i>
                </a>
                <div x-show="open" class="ml-8 space-y-2">
                    <a href="registrarSalas.html" class="block py-2 pl-4 text-sm text-white opacity-75 hover:opacity-100 nav-item">Registrar Salas</a>
                    <a href="editarSalas.html" class="block py-2 pl-4 text-sm text-white opacity-75 hover:opacity-100 nav-item">Editar Salas</a>
                    <a href="listarSalas.html" class="block py-2 pl-4 text-sm text-white opacity-75 hover:opacity-100 nav-item">Listar Salas</a>
                </div>
            </div>

            <div x-data="{ open: false }">
                <a href="javascript:void(0);" @click="open = !open" class="flex items-center text-white opacity-75 hover:opacity-100 py-4 pl-6 nav-item">
                    <i class="fas fa-table mr-1"></i>
                    Utilizadores
                    <i class="fas fa-chevron-down ml-14"></i>
                </a>
                <div x-show="open" class="ml-8 space-y-2">
                    <a href="registrarSalas.html" class="block py-2 pl-4 text-sm text-white opacity-75 hover:opacity-100 nav-item">Registrar utilizadores</a>
                    <a href="editarSalas.html" class="block py-2 pl-4 text-sm text-white opacity-75 hover:opacity-100 nav-item">Editar utilizadores</a>
                    <a href="listarSalas.html" class="block py-2 pl-4 text-sm text-white opacity-75 hover:opacity-100 nav-item">Listar utilizadores</a>
                </div>
            </div>
        </nav>
        <a href="http://localhost/sas_mvc/Utilizador/logout" class="absolute w-full upgrade-btn bottom-0 active-nav-link text-white flex items-center justify-center py-4">
            <i class="fas fa-arrow-circle-up mr-3"></i>
            Sign out
        </a>
    </aside>
</div>