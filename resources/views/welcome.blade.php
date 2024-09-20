<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de Agendamento de Salas de Aula - UP Maputo</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ mix('css/font-awesome.min.css') }}">
    <link href="{{ mix('css/app.css') }}" rel="stylesheet">
    @vite(['resources/css/home.css', 'resources/js/home.js'])
</head>

<body class=" bg-gray-100 font-sans antialiased dark:bg-black dark:text-white/50">

    <!-- Barra de navegação -->
    <nav class="bg-blue-500">
        <div class="container mx-auto flex justify-between items-center p-2">
            <div class="flex items-center">
                <img src="{{asset('img/up.png') }}" alt="" width="80" height="80">
                <a class="text-white text-lg ml-4" href="Home">SAS <span class="text-sm"> - Sistema de Agendamento de Uso de Salas</span></a>
            </div>
            <div>
                <ul class="flex space-x-4">
                    <li>
                        <a href="{{ route('login') }}">
                            <x-primary-button class="ms-4">
                                {{ __('Login') }}
                            </x-primary-button>
                        </a>

                        <!-- <a class="text-white btn" href="http://localhost/sas_mvc/Utilizador/"><i class='fas fa-sign-in-alt'></i> Entrar</a> -->
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- Carrossel -->
    <div id="carouselExampleIndicators" class="carousel slide " data-ride="carousel" data-interval="5000">
        <ol class="carousel-indicators">
            <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
        </ol>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('img/campp.jpg') }}" class="d-block w-100 h-90" alt="Agendar">
                <div class="carousel-caption d-none d-md-block p-md-relative ">
                    <h5 class="display-4">Salas Disponíveis</h5>
                    <hr>
                    <p>Veja as salas de aula disponíveis e seus horários.</p>
                    <br>
                    <button type="button" id="modalSalas" class="btnSlide" data-bs-toggle="modal" data-bs-target="#salasDisponiveisModal">Ver Salas</button>
                </div>
            </div>

            <div class="carousel-item">
                <img src="{{ asset('img/sasized.jpg') }}" class=" w-100 h-90" alt="Agendar">
                <div class="carousel-caption d-none d-md-block">
                    <h5 class="display-4">Agendar Sala</h5>
                    <hr>
                    <p>Agende uma sala de aula para suas aulas ou eventos acadêmicos.</p>
                    <br>
                    <button type="button" id="modalAgendamento" class="btnSlide" data-bs-toggle="modal" data-bs-target="#agendaPorMesModal">Agendar Agora</button>

                </div>
            </div>
        </div>
        <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>


    <div class="container mx-auto mt-4">
        <hr class="border-t-2 border-black w-24 mx-auto">
    </div>

    <h2 class="text-4xl text-center font-bold mt-2" style="color:#001d3d;">Sobre</h2>
    <div class="container mx-auto mt-2">
        <hr class="border-t-2 border-black w-24 mx-auto">
    </div>
    <!-- Texto de Entrada -->
    <div id="entrancecontainer" class="mx-auto mt-3 p-8">

        <div id="entranceText" class="container mx-auto text-center mt-8 w-50 ">
            <h2 class="text-2xl font-bold ">O Sistema de Agendamento de Uso de Salas</h2>
            <p class="mt-4 text-justify">
                O sistema de agendamento de uso de salas da UP-Maputo tem como principal objetivo otimizar a utilização dos recursos disponíveis, garantindo que as salas de aula sejam alocadas de maneira eficiente e adequada às necessidades acadêmicas da instituição.
            </p>
            <p class="mt-4 text-justify">
                O sistema busca promover a transparência e o acesso à informação, permitindo que alunos, professores e funcionários tenham acesso fácil às informações sobre a disponibilidade das salas de aula. Isso ajuda a evitar conflitos de horários, permite o planejamento antecipado de atividades acadêmicas e promove uma comunicação mais eficaz entre os membros da comunidade acadêmica.
            </p>
        </div>
    </div>

    <!-- Linha Horizontal -->
    <div class="container mx-auto mt-5">
        <hr class="border-t-2 border-black w-24 mx-auto">
    </div>

    <!-- Contato -->
    <div id="contactdiv" class=" mx-auto p-4 mt-3">
        <div class="container mx-auto text-center mt-8">
            <h2 class="text-2xl font-bold">Contacte-nos</h2>
            <p class="mt-4">
                Caso tenha dúvidas, sugestões ou precise de ajuda, entre em contato conosco através dos seguintes meios:
            </p>
            <ul class="mt-4 space-y-2">
                <li><i class="fas fa-envelope"></i> Email: sgeralup@yahoo.com.br</li>
                <li><i class="fas fa-phone"></i> Telefone: (+258) 84 20 07 116</li>
                <li><i class="fas fa-map-marker-alt"></i> Endereço: Avenida Do Trabalho, Maputo, Moçambique</li>
            </ul>
        </div>
        <div id="mapa" class="container mx-auto my-8 h-64 bg-gray-300">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3587.7519631960936!2d32.54146767555997!3d-25.94336785340215!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1ee69ab148618757%3A0xd75ae33020c974c!2sUniversidade%20Pedag%C3%B3gica!5e0!3m2!1spt-PT!2smz!4v1715741039600!5m2!1spt-PT!2smz" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>

    <div id="salasModal" class="fixed z-10 inset-0 overflow-y-auto hidden">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>

            <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-4xl sm:w-full">
                <div class="bg-white p-6">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Salas Disponíveis</h3>
                        <button id="closeModalBtn" class="text-gray-400 hover:text-gray-500">
                            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <div class="p-4">
                        <table class="min-w-full divide-y divide-gray-200 table-auto">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nome</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bloco</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Capacidade</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descrição</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Funcionamento</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr>
                                    <td class="px-4 py-2">1</td>
                                    <td class="px-4 py-2">A101</td>
                                    <td class="px-4 py-2">Bloco A</td>
                                    <td class="px-4 py-2">50</td>
                                    <td class="px-4 py-2">Sala de aula com recursos audiovisuais</td>
                                    <td class="px-4 py-2">7:30 - 22:20</td>
                                    <td class="px-4 py-2"><i class='fas fa-check-circle text-green-500' style='font-size:20px;'></i></td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-2">2</td>
                                    <td class="px-4 py-2">B201</td>
                                    <td class="px-4 py-2">Bloco B</td>
                                    <td class="px-4 py-2">40</td>
                                    <td class="px-4 py-2">Sala de aula com computadores para laboratório</td>
                                    <td class="px-4 py-2">7:30 - 15:00</td>
                                    <td class="px-4 py-2"><i class='fas fa-check-circle text-green-500' style='font-size:20px;'></i></td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-2">3</td>
                                    <td class="px-4 py-2">B205</td>
                                    <td class="px-4 py-2">Bloco B</td>
                                    <td class="px-4 py-2">40</td>
                                    <td class="px-4 py-2">Sala de aulas comum</td>
                                    <td class="px-4 py-2">7:30 - 22:00</td>
                                    <td class="px-4 py-2"><i class="fas fa-ban text-red-500" style='font-size:20px;'></i></td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-2">4</td>
                                    <td class="px-4 py-2">C202</td>
                                    <td class="px-4 py-2">Bloco C</td>
                                    <td class="px-4 py-2">40</td>
                                    <td class="px-4 py-2">Sala de aula com computadores e equipamentos de greene</td>
                                    <td class="px-4 py-2">7:30 - 15:00</td>
                                    <td class="px-4 py-2"><i class='fas fa-check-circle text-green-500' style='font-size:20px;'></i></td>
                                </tr>
                                <!-- Adicione mais linhas conforme necessário -->
                            </tbody>
                        </table>
                        <div class="container mt-5">
                            <hr class="border-gray-300">
                        </div>
                        <table class="mt-4">
                            <tr>
                                <td><i class='fas fa-check-circle text-green-500' style='font-size:20px;'></i></td>
                                <td class="pl-2">Disponível</td>
                            </tr>
                            <tr>
                                <td><i class="fas fa-ban text-red-500" style='font-size:20px;'></i></td>
                                <td class="pl-2">Indisponível</td>
                            </tr>
                        </table>
                    </div>
                    <div class="mt-4 flex justify-end">
                        <button id="closeModalBtn2" class="btn btn-secondary">Fechar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="agendamentoModal" class="fixed z-10 inset-0 overflow-y-auto hidden">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>

            <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-4xl sm:w-full">
                <div class="bg-white p-6">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Agendamentos</h3>
                        <button id="closeModalBtn" class="text-gray-400 hover:text-gray-500">
                            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="modal-body p-4">
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-300">
                                <thead>
                                    <tr>
                                        <th rowspan="2" class="border border-gray-300 p-2">Sala</th>
                                        <th colspan="7" class="text-center border border-gray-300 p-2">Maio - 2024</th>
                                    </tr>
                                    <tr class="text-left bg-gray-200">
                                        <th class="border border-gray-300 p-2">Segunda</th>
                                        <th class="border border-gray-300 p-2">Terça</th>
                                        <th class="border border-gray-300 p-2">Quarta</th>
                                        <th class="border border-gray-300 p-2">Quinta</th>
                                        <th class="border border-gray-300 p-2">Sexta</th>
                                        <th class="border border-gray-300 p-2">Sábado</th>
                                        <th class="border border-gray-300 p-2">Domingo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Exemplo de linha com dados -->
                                    <tr class="bg-white border-b border-gray-200">
                                        <td class="border border-gray-300 p-2">Sala 101</td>
                                        <td class="border border-gray-300 p-2" title="8:00 - 10:00 - Aula de Matemática - Prof. João Silva">8:00 às 10:00 - Aula de Matemática</td>
                                        <td class="border border-gray-300 bg-gray-300 p-2"></td>
                                        <td class="border border-gray-300 bg-gray-300 p-2"></td>
                                        <td class="border border-gray-300 bg-gray-300 p-2"></td>
                                        <td class="border border-gray-300 bg-gray-300 p-2"></td>
                                        <td class="border border-gray-300 bg-gray-300 p-2"></td>
                                        <td class="border border-gray-300 bg-gray-300 p-2"></td>
                                    </tr>
                                    <tr class="bg-white border-b border-gray-200">
                                        <td class="border border-gray-300 p-2">Sala C202</td>
                                        <td class="border border-gray-300 bg-gray-300 p-2"></td>
                                        <td class="border border-gray-300 p-2" title="7:30 - 11:20 - Seminário sobre IA - CIUP">7:30 às 11:20 - Seminário sobre IA</td>
                                        <td class="border border-gray-300 bg-gray-300 p-2"></td>
                                        <td class="border border-gray-300 bg-gray-300 p-2"></td>
                                        <td class="border border-gray-300 bg-gray-300 p-2"></td>
                                        <td class="border border-gray-300 bg-gray-300 p-2"></td>
                                        <td class="border border-gray-300 bg-gray-300 p-2"></td>
                                    </tr>
                                    <!-- Adicione mais linhas conforme necessário -->
                                </tbody>
                            </table>
                        </div>
                        <a href="http://localhost/sas_mvc/Agendamento" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-500 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 mt-4">Adicionar Novo Agendamento</a>
                    </div>

                    <div class="mt-4 flex justify-end">
                        <button id="closeModalBtn2" class="btn btn-secondary">Fechar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Rodapé -->
    <footer style="background-color: #001d3d;" class="text-white py-4 mt-5">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap -mx-4">
                <div class="w-full md:w-1/3 px-4">
                    <h5 class="footertopic text-lg font-semibold mb-2">Links Úteis</h5>
                    <ul class="list-none">
                        <li><a href="https://up.ac.mz" class="text-white hover:text-yellow-500">UP-Maputo</a></li>
                        <li><a href="https://up.ac.mz" class="text-white hover:text-yellow-500">Faculdades</a></li>
                        <li><a href="https://up.ac.mz" class="text-white hover:text-yellow-500">Mapa do Campus</a></li>
                    </ul>
                </div>
                <div class="w-full md:w-1/3 px-4">
                    <h5 class="footertopic text-lg font-semibold mb-2">FAQ</h5>
                    <ul class="list-none">
                        <li><a href="#" class="text-white hover:text-yellow-500">Como agendar uma sala?</a></li>
                        <li><a href="#" class="text-white hover:text-yellow-500">Qual é o horário de funcionamento das salas?</a></li>
                        <li><a href="#" class="text-white hover:text-yellow-500">Posso cancelar um agendamento?</a></li>
                    </ul>
                </div>
                <div class="w-full md:w-1/3 px-4">
                    <h5 class="footertopic text-lg font-semibold mb-2">Redes Sociais</h5>
                    <ul class="list-none">
                        <li class="inline-block mr-4"><a href="#" class="text-white hover:text-yellow-500"><i class="fab fa-facebook-f"></i></a></li>
                        <li class="inline-block mr-4"><a href="#" class="text-white hover:text-yellow-500"><i class="fab fa-twitter"></i></a></li>
                        <li class="inline-block mr-4"><a href="#" class="text-white hover:text-yellow-500"><i class="fab fa-instagram"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <!-- Importação dos Scripts do Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="{{ mix('js/home.js') }}"></script>

</body>

</html>