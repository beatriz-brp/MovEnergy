// ========================================
// CARREGAMENTO DINÂMICO DE CATEGORIAS E MARCAS
// ========================================

// Carregar categorias ao iniciar a página
document.addEventListener('DOMContentLoaded', function() {
    carregarCategorias();
    carregarMarcas();
    verificarMensagemURL();
});

// ========================================
// VERIFICAR MENSAGENS DE ERRO/SUCESSO NA URL
// ========================================
function verificarMensagemURL() {
    const urlParams = new URLSearchParams(window.location.search);
    const erro = urlParams.get('erro');
    const sucesso = urlParams.get('sucesso');
    
    if (erro) {
        showMessage(decodeURIComponent(erro), 'error');
        // Limpa a URL sem recarregar a página
        window.history.replaceState({}, document.title, window.location.pathname);
    }
    
    if (sucesso) {
        showMessage(decodeURIComponent(sucesso), 'success');
        // Limpa a URL sem recarregar a página
        window.history.replaceState({}, document.title, window.location.pathname);
    }
}

function carregarCategorias() {
    fetch('get_categorias.php')
        .then(response => response.json())
        .then(data => {
            const select = document.getElementById('id_categoria');
            select.innerHTML = '<option value="">Selecione a categoria</option>';
            
            if (data.success && data.categorias.length > 0) {
                data.categorias.forEach(cat => {
                    const option = document.createElement('option');
                    option.value = cat.id_categoria;
                    option.textContent = cat.nm_categoria;
                    select.appendChild(option);
                });
            } else {
                select.innerHTML = '<option value="">Nenhuma categoria encontrada</option>';
            }
        })
        .catch(error => {
            console.error('Erro ao carregar categorias:', error);
            const select = document.getElementById('id_categoria');
            select.innerHTML = '<option value="">Erro ao carregar categorias</option>';
        });
}

function carregarMarcas() {
    fetch('get_marcas.php')
        .then(response => response.json())
        .then(data => {
            const select = document.getElementById('cd_marca');
            select.innerHTML = '<option value="">Selecione a marca</option>';
            
            if (data.success && data.marcas.length > 0) {
                data.marcas.forEach(marca => {
                    const option = document.createElement('option');
                    option.value = marca.cd_marca;
                    option.textContent = marca.nm_marca;
                    select.appendChild(option);
                });
            } else {
                select.innerHTML = '<option value="">Nenhuma marca encontrada</option>';
            }
        })
        .catch(error => {
            console.error('Erro ao carregar marcas:', error);
            const select = document.getElementById('cd_marca');
            select.innerHTML = '<option value="">Erro ao carregar marcas</option>';
        });
}

// ========================================
// VALIDAÇÃO DO FORMULÁRIO
// ========================================

document.getElementById('formEquipamento').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Limpa mensagens de erro anteriores
    document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
    document.querySelectorAll('.form-group').forEach(el => el.classList.remove('error'));
    
    let isValid = true;
    
    // Validar Nome do Equipamento
    const nome = document.getElementById('nm_equip');
    if (nome.value.trim().length < 3) {
        showError(nome, 'Nome deve ter no mínimo 3 caracteres');
        isValid = false;
    }
    
    // Validar Voltagem
    const voltagem = document.getElementById('voltagem');
    if (!voltagem.value) {
        showError(voltagem, 'Selecione a voltagem');
        isValid = false;
    }
    
    // Validar Modelo
    const modelo = document.getElementById('modelo');
    if (modelo.value.trim().length < 2) {
        showError(modelo, 'Modelo deve ter no mínimo 2 caracteres');
        isValid = false;
    }
    
    // Validar Potência Base
    const potencia = document.getElementById('potencia_base');
    const potenciaValue = parseInt(potencia.value);
    
    if (isNaN(potenciaValue) || potenciaValue < 50) {
        showError(potencia, 'Potência deve ser no mínimo 50W');
        isValid = false;
    } else if (potenciaValue > 10000) {
        showError(potencia, 'Potência deve ser no máximo 10.000W');
        isValid = false;
    }
    
    // Validar Categoria
    const categoria = document.getElementById('id_categoria');
    if (!categoria.value) {
        showError(categoria, 'Selecione uma categoria');
        isValid = false;
    }
    
    // Validar Marca
    const marca = document.getElementById('cd_marca');
    if (!marca.value) {
        showError(marca, 'Selecione uma marca');
        isValid = false;
    }
    
    // Se tudo válido, submete o formulário
    if (isValid) {
        this.submit();
    } else {
        showMessage('Por favor, corrija os erros no formulário', 'error');
    }
});

// ========================================
// VALIDAÇÃO EM TEMPO REAL
// ========================================

// Validar potência em tempo real
document.getElementById('potencia_base').addEventListener('input', function() {
    const value = parseInt(this.value);
    const hint = this.parentElement.querySelector('.input-hint');
    
    if (isNaN(value)) {
        hint.textContent = 'Potência entre 50W e 10.000W';
        hint.style.color = '#9ca3af';
    } else if (value < 50) {
        hint.textContent = 'Potência muito baixa (mínimo 50W)';
        hint.style.color = '#fca5a5';
    } else if (value > 10000) {
        hint.textContent = 'Potência muito alta (máximo 10.000W)';
        hint.style.color = '#fca5a5';
    } else {
        hint.textContent = `${value}W - Potência válida ✓`;
        hint.style.color = '#86efac';
    }
});

// ========================================
// MENU MOBILE (HAMBURGUER)
// ========================================
const menuToggle = document.querySelector('.menu-toggle');
const navMenu = document.querySelector('.nav-menu');

if (menuToggle) {
    menuToggle.addEventListener('click', function() {
        navMenu.classList.toggle('active');
        this.classList.toggle('active');
    });
}

// ========================================
// FUNÇÕES AUXILIARES
// ========================================

function showError(input, message) {
    const formGroup = input.closest('.form-group');
    const errorMessage = formGroup.querySelector('.error-message');
    
    formGroup.classList.add('error');
    errorMessage.textContent = message;
    input.focus();
}

function showMessage(message, type) {
    const messageBox = document.getElementById('message-box');
    messageBox.textContent = message;
    messageBox.className = `message-box ${type}`;
    messageBox.style.display = 'block';
    
    // Scroll para o topo para ver a mensagem
    window.scrollTo({ top: 0, behavior: 'smooth' });
    
    setTimeout(() => {
        messageBox.style.display = 'none';
    }, 5000);
}

// ========================================
// PREVENÇÃO DE VALORES NEGATIVOS
// ========================================

document.getElementById('potencia_base').addEventListener('keydown', function(e) {
    // Impede digitação de sinais negativos
    if (e.key === '-' || e.key === 'e' || e.key === 'E' || e.key === '+') {
        e.preventDefault();
    }
});