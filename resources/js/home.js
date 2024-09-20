window.addEventListener('scroll', ()=> {

    const header = document.querySelector('nav');
    const currentScrool = window.scrollY;

    if(currentScrool >= 100) {
        header.classList.add("fixedbar");
    }
    else {
        header.classList.remove('fixedbar');
    }

    });

    //Modal
    document.getElementById('modalSalas').addEventListener('click', function() {
     document.getElementById('salasModal').classList.remove('hidden');
    });

    // Função para abrir o modal de Agendamentos
    document.getElementById('modalAgendamento').addEventListener('click', function() {
        document.getElementById('agendamentoModal').classList.remove('hidden');
    });

    // Função para fechar os modal de Salas Disponíveis
    document.querySelectorAll('#salasModal #closeModalBtn, #salasModal #closeModalBtn2').forEach(function(element) {
        element.addEventListener('click', function() {
            document.getElementById('salasModal').classList.add('hidden');
        });
    });

    // Função para fechar os modal de Agendamentos
    document.querySelectorAll('#agendamentoModal #closeModalBtn, #agendamentoModal #closeModalBtn2').forEach(function(element) {
        element.addEventListener('click', function() {
            document.getElementById('agendamentoModal').classList.add('hidden');
        });
    });

    
    window.addEventListener('click', function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.classList.add('hidden');
        }
    });
   