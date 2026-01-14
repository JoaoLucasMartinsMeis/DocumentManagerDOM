import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// Configurações globais
document.addEventListener('DOMContentLoaded', function() {
    // Tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    // Auto-focus na pesquisa
    if (window.location.pathname.includes('documentos')) {
        const searchInput = document.querySelector('input[name="nome"]');
        if (searchInput) searchInput.focus();
    }
    
    // Centralizar conteúdo das páginas
    const mainCards = document.querySelectorAll('.app-main .card:not(.mx-auto)');
    mainCards.forEach(card => {
        card.classList.add('mx-auto');
        card.style.maxWidth = '1200px';
    });
});

// Confirmação antes de excluir
function confirmarExclusao(event, mensagem = 'Tem certeza que deseja excluir?') {
    if (!confirm(mensagem)) {
        event.preventDefault();
        return false;
    }
    return true;
}

// Formatação de datas
function formatarData(dataString) {
    const data = new Date(dataString);
    return data.toLocaleDateString('pt-BR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    });
}

// Validação de datas
function validarDataLimites(input) {
    const hoje = new Date();
    const dataSelecionada = new Date(input.value);
    const anoMinimo = new Date(hoje.getFullYear() - 1000, 0, 1);
    const anoMaximo = new Date(hoje.getFullYear() + 1, 11, 31);
    
    if (dataSelecionada < anoMinimo || dataSelecionada > anoMaximo) {
        alert('Data fora do intervalo permitido (1000 anos atrás a 1 ano no futuro)');
        input.value = '';
        input.focus();
        return false;
    }
    return true;
}