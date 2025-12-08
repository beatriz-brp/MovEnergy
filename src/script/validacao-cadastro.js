// ========================================
// VERIFICAR MENSAGENS DE ERRO/SUCESSO NA URL
// ========================================
document.addEventListener('DOMContentLoaded', function() {
    verificarMensagemURL();
});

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

// ========================================
// MÁSCARAS DE INPUT
// ========================================

// Máscara para CPF
document.getElementById('cpf_cli').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length <= 11) {
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        e.target.value = value;
    }
});

// Máscara para Telefone
document.getElementById('tel_cli').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length <= 11) {
        value = value.replace(/^(\d{2})(\d)/g, '($1) $2');
        value = value.replace(/(\d)(\d{4})$/, '$1-$2');
        e.target.value = value;
    }
});

// Máscara para CEP
document.getElementById('cep').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length <= 8) {
        value = value.replace(/(\d{5})(\d)/, '$1-$2');
        e.target.value = value;
    }
});

// ========================================
// VALIDAÇÃO DE CPF
// ========================================
function validarCPF(cpf) {
    // Remove qualquer caractere que não seja número
    cpf = cpf.replace(/\D/g, '');
    
    // Verifica se tem 11 dígitos
    //if (cpf.length !== 11) {
    //    return false;
   // }
    
    // Verifica se todos os dígitos são iguais
    if (/^(\d)\1+$/.test(cpf)) {
        return false;
    }
    
    // Validação do primeiro dígito verificador
    let soma = 0;
    for (let i = 0; i < 9; i++) {
        soma += parseInt(cpf.charAt(i)) * (10 - i);
    }
    let resto = (soma * 10) % 11;
    if (resto === 10 || resto === 11) resto = 0;
    if (resto !== parseInt(cpf.charAt(9))) {
        return false;
    }
    
    // Validação do segundo dígito verificador
    soma = 0;
    for (let i = 0; i < 10; i++) {
        soma += parseInt(cpf.charAt(i)) * (11 - i);
    }
    resto = (soma * 10) % 11;
    if (resto === 10 || resto === 11) resto = 0;
    if (resto !== parseInt(cpf.charAt(10))) {
        return false;
    }
    
    return true;
}

// ========================================
// VALIDAÇÃO DE SENHA FORTE
// ========================================
function validarSenhaForte(senha) {
    const temMaiuscula = /[A-Z]/.test(senha);
    const temMinuscula = /[a-z]/.test(senha);
    const temNumero = /[0-9]/.test(senha);
    const temEspecial = /[!@#$%^&*(),.?":{}|<>]/.test(senha);
    const tamanhoMinimo = senha.length >= 8;
    
    return temMaiuscula && temMinuscula && temNumero && temEspecial && tamanhoMinimo;
}

// ========================================
// VALIDAÇÃO DE DATA DE NASCIMENTO
// ========================================
function calcularIdade(dataNascimento) {
    const hoje = new Date();
    const nascimento = new Date(dataNascimento);
    
    let idade = hoje.getFullYear() - nascimento.getFullYear();
    const mes = hoje.getMonth() - nascimento.getMonth();
    
    if (mes < 0 || (mes === 0 && hoje.getDate() < nascimento.getDate())) {
        idade--;
    }
    
    return idade;
}

function validarDataNascimento(data) {
    const idade = calcularIdade(data);
    return idade >= 16 && idade <= 120;
}

// ========================================
// BUSCAR CEP (ViaCEP API)
// ========================================
document.getElementById('cep').addEventListener('blur', function() {
    const cep = this.value.replace(/\D/g, '');
    const formGroup = this.closest('.form-group');
    const errorMessage = formGroup.querySelector('.error-message');
    
    if (cep.length === 8) {
        // Mostra loading
        errorMessage.textContent = 'Buscando CEP...';
        errorMessage.style.color = '#9ca3af';
        
        fetch(`https://viacep.com.br/ws/${cep}/json/`)
            .then(response => response.json())
            .then(data => {
                if (!data.erro) {
                    errorMessage.textContent = '✓ CEP encontrado!';
                    errorMessage.style.color = '#86efac';
                    setTimeout(() => {
                        errorMessage.textContent = '';
                    }, 3000);
                } else {
                    errorMessage.textContent = 'CEP não encontrado';
                    errorMessage.style.color = '#fca5a5';
                }
            })
            .catch(() => {
                errorMessage.textContent = 'Erro ao buscar CEP';
                errorMessage.style.color = '#fca5a5';
            });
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
// VALIDAÇÃO DO FORMULÁRIO
// ========================================
document.getElementById('formCliente').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Limpa mensagens de erro anteriores
    document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
    document.querySelectorAll('.form-group').forEach(el => el.classList.remove('error'));
    
    let isValid = true;
    let erros = [];
    
    // Validar Nome
    const nome = document.getElementById('nm_cli');
    if (nome.value.trim().length < 3) {
        showError(nome, 'Nome deve ter no mínimo 3 caracteres');
        erros.push('Nome inválido');
        isValid = false;
    }
    
    // Validar CPF
    const cpf = document.getElementById('cpf_cli');
    const cpfLimpo = cpf.value.replace(/\D/g, ''); // Remove formatação
    console.log('Validando CPF:', cpfLimpo);
    if (!validarCPF(cpfLimpo)) {
        showError(cpf, 'CPF inválido');
        erros.push('CPF inválido');
        isValid = false;
    }
    
    // Validar Telefone
    const tel = document.getElementById('tel_cli');
    const telLimpo = tel.value.replace(/\D/g, '');
    console.log('Validando telefone:', telLimpo, 'Tamanho:', telLimpo.length);
    if (telLimpo.length !== 10 && telLimpo.length !== 11) {
        showError(tel, 'Telefone inválido');
        erros.push('Telefone inválido');
        isValid = false;
    }
    
    // Validar Data de Nascimento
    const dataNasc = document.getElementById('dt_nasci');
    if (!dataNasc.value) {
        showError(dataNasc, 'Data de nascimento obrigatória');
        erros.push('Data de nascimento obrigatória');
        isValid = false;
    } else {
        const idade = calcularIdade(dataNasc.value);
        console.log('Idade calculada:', idade);
        if (idade < 16 || idade > 120) {
            showError(dataNasc, 'Idade deve estar entre 16 e 120 anos');
            erros.push('Idade inválida');
            isValid = false;
        }
    }
    
    // Validar Email
    const email = document.getElementById('mail_cli');
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email.value)) {
        showError(email, 'Email inválido');
        erros.push('Email inválido');
        isValid = false;
    }
    
    // Validar Senha
    const senha = document.getElementById('senha');
    if (!validarSenhaForte(senha.value)) {
        showError(senha, 'Senha deve conter: maiúscula, minúscula, número e caractere especial');
        erros.push('Senha fraca');
        isValid = false;
    }
    
    // Validar CEP
    const cep = document.getElementById('cep');
    const cepLimpo = cep.value.replace(/\D/g, '');
    console.log('Validando CEP:', cepLimpo, 'Tamanho:', cepLimpo.length);
    if (cepLimpo.length !== 8) {
        showError(cep, 'CEP inválido');
        erros.push('CEP inválido');
        isValid = false;
    }
    
    // Validar Número
    const numero = document.getElementById('nr_casa');
    if (!numero.value || numero.value < 1) {
        showError(numero, 'Número inválido');
        erros.push('Número inválido');
        isValid = false;
    }
    
    // Validar Aptidão
    const aptidao = document.getElementById('ie_aptidao');
    if (!aptidao.value) {
        showError(aptidao, 'Selecione a aptidão física');
        erros.push('Aptidão não selecionada');
        isValid = false;
    }
    
    console.log('Validação completa. Válido?', isValid);
    console.log('Erros encontrados:', erros);
    
    // Se tudo válido, submete o formulário
    if (isValid) {
        console.log('✓ Submetendo formulário...');
        this.submit();
    } else {
        showMessage('Por favor, corrija os erros: ' + erros.join(', '), 'error');
    }
});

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
    
    setTimeout(() => {
        messageBox.style.display = 'none';
    }, 5000);
}