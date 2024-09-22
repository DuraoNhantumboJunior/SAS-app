<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            | {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <div class="pt-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 justify-center gap-6 md:grid-cols-2 xl:grid-cols-4 2xl:gap-8">
                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-lg transition-transform transform hover:-translate-y-1 hover:shadow-2xl dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-blue-500 dark:text-blue-300">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M3.75 3.75h16.5M7.5 3.75V21m9-17.25V21m-12.75 0H21" />
                        </svg>
                    </div>
                    <a href="javascript:void(0);" id="salasButton" class="mt-6 block text-base leading-7 text-gray-700 font-bold dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400">
                      Salas
                    </a>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Salas Registadas</p>
                    <span class="mt-2 inline-block text-sm font-medium text-sky-500 hover:text-sky-600 dark:text-blue-400">26</span>
                    <!-- Menu "Salas" -->  
                </div>
                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-lg transition-transform transform hover:-translate-y-1 hover:shadow-2xl dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-blue-500 dark:text-blue-300">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6.75a3 3 0 11-6 0 3 3 0 016 0zm4.5 13.5a6 6 0 00-12 0M12 7.5v.008h.008V7.5H12z" />
                        </svg>
                    </div>
                    <a href="javascript:void(0);" id="salasButton" class="mt-6 block text-base leading-7 text-gray-700 font-bold dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400">
                      Utilizadores
                    </a>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Utilizadorse Registados</p>
                    <span class="mt-2 inline-block text-sm font-medium text-sky-500 hover:text-sky-600 dark:text-blue-400">26</span>
                    <!-- Menu "Salas" -->  
                </div>
                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-lg transition-transform transform hover:-translate-y-1 hover:shadow-2xl dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-blue-500 dark:text-blue-300">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M15.75 3v1.5M3.75 9.75h16.5m-16.5 0h.75v9.75a2.25 2.25 0 002.25 2.25h12.75a2.25 2.25 0 002.25-2.25V9.75h.75M5.25 6.75h13.5a2.25 2.25 0 012.25 2.25v9a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-9a2.25 2.25 0 012.25-2.25z" />
                        </svg>
                    </div>
                    <a href="javascript:void(0);" id="salasButton" class="mt-6 block text-base leading-7 text-gray-700 font-bold dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400">
                      Agendamentos
                    </a>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Agendamentos recorrentes</p>
                    <span class="mt-2 inline-block text-sm font-medium text-sky-500 hover:text-sky-600 dark:text-blue-400">26</span>
                    <!-- Menu "Salas" -->  
                </div>
                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-lg transition-transform transform hover:-translate-y-1 hover:shadow-2xl dark:border-gray-700 dark:bg-gray-800 ">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-blue-500 dark:text-blue-300">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M15.75 3v1.5M3.75 9.75h16.5m-16.5 0h.75v9.75a2.25 2.25 0 002.25 2.25h12.75a2.25 2.25 0 002.25-2.25V9.75h.75M5.25 6.75h13.5a2.25 2.25 0 012.25 2.25v9a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-9a2.25 2.25 0 012.25-2.25z" />
                        </svg>
                    </div>
                    <a href="javascript:void(0);" id="salasButton" class="mt-6 block text-base leading-7 text-gray-700 font-bold dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400">
                      Agendamentos
                    </a>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Agendamentos não recorrentes</p>
                    <span class="mt-2 inline-block text-sm font-medium text-sky-500 hover:text-sky-600 dark:text-blue-400">26</span>
                    <!-- Menu "Salas" -->  
                </div>
            </div>
    </div>
    <div class="p-2 mt-6 flex justify-center items-center opacity-25">
        <img src="{{ asset('img/up.png') }}" alt="Faculdade de economia e gestao" />
    </div>
    <div class="mt-10">
        <canvas id="myChart" width="400" height="200"></canvas>
    </div>
    <script>
        
        var ctx = document.getElementById('myChart').getContext('2d');
    
        var myChart = new Chart(ctx, {
            type: 'line',  
            data: {
                labels: ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho'], <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            | {{ __('Dashboard') }}
        </h2>
    </x-slot>
    <div class="pt-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 justify-center gap-6 md:grid-cols-2 xl:grid-cols-4 2xl:gap-8">
                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-lg transition-transform transform hover:-translate-y-1 hover:shadow-2xl dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-blue-500 dark:text-blue-300">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M3.75 3.75h16.5M7.5 3.75V21m9-17.25V21m-12.75 0H21" />
                        </svg>
                    </div>
                    <a href="javascript:void(0);" id="salasButton" class="mt-6 block text-base leading-7 text-gray-700 font-bold dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400">
                      Salas
                    </a>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Salas Registadas</p>
                    <span class="mt-2 inline-block text-sm font-medium text-sky-500 hover:text-sky-600 dark:text-blue-400">26</span>
                    <!-- Menu "Salas" -->  
                </div>
                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-lg transition-transform transform hover:-translate-y-1 hover:shadow-2xl dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-blue-500 dark:text-blue-300">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6.75a3 3 0 11-6 0 3 3 0 016 0zm4.5 13.5a6 6 0 00-12 0M12 7.5v.008h.008V7.5H12z" />
                        </svg>
                    </div>
                    <a href="javascript:void(0);" id="salasButton" class="mt-6 block text-base leading-7 text-gray-700 font-bold dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400">
                      Utilizadores
                    </a>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Utilizadorse Registados</p>
                    <span class="mt-2 inline-block text-sm font-medium text-sky-500 hover:text-sky-600 dark:text-blue-400">26</span>
                    <!-- Menu "Salas" -->  
                </div>
                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-lg transition-transform transform hover:-translate-y-1 hover:shadow-2xl dark:border-gray-700 dark:bg-gray-800">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-blue-500 dark:text-blue-300">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M15.75 3v1.5M3.75 9.75h16.5m-16.5 0h.75v9.75a2.25 2.25 0 002.25 2.25h12.75a2.25 2.25 0 002.25-2.25V9.75h.75M5.25 6.75h13.5a2.25 2.25 0 012.25 2.25v9a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-9a2.25 2.25 0 012.25-2.25z" />
                        </svg>
                    </div>
                    <a href="javascript:void(0);" id="salasButton" class="mt-6 block text-base leading-7 text-gray-700 font-bold dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400">
                      Agendamentos
                    </a>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Agendamentos recorrentes</p>
                    <span class="mt-2 inline-block text-sm font-medium text-sky-500 hover:text-sky-600 dark:text-blue-400">26</span>
                    <!-- Menu "Salas" -->  
                </div>
                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-lg transition-transform transform hover:-translate-y-1 hover:shadow-2xl dark:border-gray-700 dark:bg-gray-800 ">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-blue-500 dark:text-blue-300">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M15.75 3v1.5M3.75 9.75h16.5m-16.5 0h.75v9.75a2.25 2.25 0 002.25 2.25h12.75a2.25 2.25 0 002.25-2.25V9.75h.75M5.25 6.75h13.5a2.25 2.25 0 012.25 2.25v9a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-9a2.25 2.25 0 012.25-2.25z" />
                        </svg>
                    </div>
                    <a href="javascript:void(0);" id="salasButton" class="mt-6 block text-base leading-7 text-gray-700 font-bold dark:text-gray-200 hover:text-blue-600 dark:hover:text-blue-400">
                      Agendamentos
                    </a>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Agendamentos não recorrentes</p>
                    <span class="mt-2 inline-block text-sm font-medium text-sky-500 hover:text-sky-600 dark:text-blue-400">26</span>
                    <!-- Menu "Salas" -->  
                </div>
            </div>
    </div>
    <div class="p-2 mt-6 flex justify-center items-center opacity-25">
        <img src="{{ asset('img/up.png') }}" alt="Faculdade de economia e gestao" />
    </div>
    <div class="mt-10">
        <canvas id="myChart" width="400" height="200"></canvas>
    </div>
    <script>
        // Obtém o elemento de canvas pelo ID
        var ctx = document.getElementById('myChart').getContext('2d');
    
        // Criação do gráfico usando Chart.js
        var myChart = new Chart(ctx, {
            type: 'bar',  
            data: {
                labels: ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho'], 
                datasets: [{
                    label: 'Agendamentos por Mês',
                    data: [12, 19, 3, 5, 2, 3],  // Dados
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',  // Cor de fundo das áreas preenchidas
                    borderColor: 'rgba(54, 162, 235, 1)',  // Cor da borda do gráfico
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true  
                    }
                }
            }
        });
    </script>
    {{-- <div class="pt-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="justify-center text-center pt-4 font-bold text-gray-700 text-xl">
                    <p>Horário</p>
                </div>
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="overflow-x-auto">
                        <table class="min-w-full table-fixed border-collapse border border-gray-300">
                          <thead>
                            <tr class="bg-gray-200 text-center">
                              <th class="border border-gray-300 px-4 py-1.5">Horas</th>
                              <th class="border border-gray-300 px-4 py-1.5">Segunda-Feira</th>
                              <th class="border border-gray-300 px-4 py-1.5">Terça-Feira</th>
                              <th class="border border-gray-300 px-4 py-1.5">Quarta-Feira</th>
                              <th class="border border-gray-300 px-4 py-1.5">Quinta-Feira</th>
                              <th class="border border-gray-300 px-4 py-1.5">Sexta-Feira</th>
                            </tr>
                          </thead>
                          <tbody class="text-center">
                            <tr>
                              <td class="border border-gray-300 px-4 py-0.5">07h00 - 07h50</td>
                              <td class="border border-gray-300 px-4 py-0.5">EDP<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfdg<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfd<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                            </tr>
                            <tr>
                              <td class="border border-gray-300 px-4 py-0.5">07h55 - 08h45</td>
                              <td class="border border-gray-300 px-4 py-0.5">EDP<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfdg<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfd<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                            </tr>
                            <tr>
                              <td class="border border-gray-300 px-4 py-0.5">08h50 - 09h40</td>
                              <td class="border border-gray-300 px-4 py-0.5">EDP<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfdg<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfd<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                            </tr>
                            <tr>
                              <td class="border border-gray-300 px-4 py-0.5">09h45 - 10h35</td>
                              <td class="border border-gray-300 px-4 py-0.5">EDP<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfdg<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfd<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                            </tr>                            
                            <tr>
                              <td class="border border-gray-300 px-4 py-0.5">10h40 - 11h30</td>
                              <td class="border border-gray-300 px-4 py-0.5">EDP<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfdg<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfd<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                            </tr>                            
                            <tr>
                              <td class="border border-gray-300 px-4 py-0.5">11h35 - 12h25</td>
                              <td class="border border-gray-300 px-4 py-0.5">EDP<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfdg<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfd<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                            </tr>                            
                            <tr>
                              <td class="border border-gray-300 px-4 py-0.5">12h30 - 13h20</td>
                              <td class="border border-gray-300 px-4 py-0.5">EDP<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfdg<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfd<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                            </tr>                            
                            <tr>
                              <td class="border border-gray-300 px-4 py-0.5">13h25 - 14h15</td>
                              <td class="border border-gray-300 px-4 py-0.5">EDP<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfdg<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfd<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                            </tr>                            
                            <tr>
                              <td class="border border-gray-300 px-4 py-0.5">14h20 - 15h10</td>
                              <td class="border border-gray-300 px-4 py-0.5">EDP<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfdg<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfd<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                            </tr>                            
                            <tr>
                              <td class="border border-gray-300 px-4 py-0.5">15h15 - 16h05</td>
                              <td class="border border-gray-300 px-4 py-0.5">EDP<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfdg<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfd<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                            </tr>                            
                            <tr>
                              <td class="border border-gray-300 px-4 py-0.5">16h10 - 17h10</td>
                              <td class="border border-gray-300 px-4 py-0.5">EDP<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfdg<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsfd<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                              <td class="border border-gray-300 px-4 py-0.5">adsf<br><span class="text-sm text-gray-500">(Sala F1.05)</span></td>
                            </tr>                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div> --}}
</x-app-layout>
