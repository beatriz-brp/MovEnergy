// Variáveis globais
let matriculas = [];
let planos = [];
let clienteSelecionado = null;
let planoSelecionado = null;

// Função para remover formatação do CPF
function limparCPF(cpf) {
    return cpf.replace(/\D/g, '');
}

// Aguardar DOM carregar
document.addEventListener('DOMContentLoaded', function() {
    carregarPlanos();
    carregarMatriculas();
    carregarEstatisticas();
    
    // Event Listeners
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const planFilter = document.getElementById('planFilter');
    const matriculaForm = document.getElementById('matriculaForm');
    
    if (searchInput) searchInput.addEventListener('input', filtrarTabela);
    if (statusFilter) statusFilter.addEventListener('change', filtrarTabela);
    if (planFilter) planFilter.addEventListener('change', filtrarTabela);
    if (matriculaForm) matriculaForm.addEventListener('submit', handleSubmit);
    
    // Calcular vencimento ao mudar vigência
    const vigenciaSelect = document.getElementById('vigencia');
    if (vigenciaSelect) vigenciaSelect.addEventListener('change', calcularVencimento);
    
    // Adicionar event listeners aos cards de plano (alternativa ao onclick)
    setTimeout(() => {
        const planCards = document.querySelectorAll('.plan-card');
        console.log('Cards de plano encontrados:', planCards.length);
        
        planCards.forEach((card, index) => {
            card.addEventListener('click', function() {
                const idPlano = this.dataset.idPlano;
                console.log('Card clicado, ID do plano:', idPlano);
                if (idPlano) {
                    selectPlan(parseInt(idPlano));
                }
            });
        });
    }, 1000);
});

// ========================================
// BUSCAR CLIENTE (por CPF ou nome)
// ========================================
function buscarCliente() {
    const input = document.getElementById('cpfBusca');
    const termo = input.value.trim();

    if (!termo) {
        mostrarToast('Digite o CPF ou nome do cliente', 'error');
        return;
    }

    const clientInfo = document.getElementById('clientInfo');
    clientInfo.style.display = 'block';
    clientInfo.innerHTML = '<p style="color:#9ca3af;">Buscando cliente...</p>';

    console.log('Buscando termo:', termo); // Debug

    fetch('matricula_ajax.php?action=buscar_cliente', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ termo: termo })
    })
    .then(r => {
        if (!r.ok) {
            throw new Error('Erro na requisição: ' + r.status);
        }
        return r.json();
    })
    .then(data => {
        console.log('Resposta do servidor:', data); // Debug
        
        if (!data.success || !data.clientes || data.clientes.length === 0) {
            clientInfo.innerHTML = '<p style="color:#ef4444;">Nenhum cliente encontrado.</p>';
            mostrarToast('Nenhum cliente encontrado', 'error');
            return;
        }

        // Se houver apenas 1 cliente, seleciona direto
        if (data.clientes.length === 1) {
            clienteSelecionado = data.clientes[0];
            mostrarInfoCliente(data.clientes[0]);
            mostrarToast('Cliente encontrado!', 'success');
            return;
        }

        // Exibir lista de clientes
        clientInfo.innerHTML = `
            <p><strong>Selecione o cliente:</strong></p>
            <ul class="lista-clientes" style="list-style:none; padding:10px 0;">
                ${data.clientes.map(c => `
                    <li onclick='selecionarCliente(${JSON.stringify(c).replace(/'/g, "&#39;")})' 
                        style="padding:12px; margin:8px 0; background:rgba(138,92,246,0.1); 
                        border:1px solid rgba(138,92,246,0.3); border-radius:8px; cursor:pointer;">
                        <strong style="color:#a78bfa;">${c.nm_cli}</strong><br>
                        <small style="color:#9ca3af;">${c.cpf_formatado} - ${c.mail_cli || 'sem e-mail'}</small>
                    </li>
                `).join('')}
            </ul>
        `;
    })
    .catch(err => {
        console.error('Erro na busca:', err);
        clientInfo.innerHTML = '<p style="color:#ef4444;">Erro ao buscar cliente: ' + err.message + '</p>';
        mostrarToast('Erro na busca: ' + err.message, 'error');
    });
}

function selecionarCliente(c) {
    clienteSelecionado = c;
    mostrarInfoCliente(c);
    mostrarToast('Cliente selecionado', 'success');
}

function mostrarInfoCliente(cliente) {
    const clientInfo = document.getElementById('clientInfo');
    clientInfo.style.display = 'block';
    clientInfo.innerHTML = `
        <p><strong>Nome:</strong> ${cliente.nm_cli}</p>
        <p><strong>CPF:</strong> ${cliente.cpf_formatado}</p>
        <p><strong>Email:</strong> ${cliente.mail_cli || 'Não informado'}</p>
        <p><strong>Telefone:</strong> ${cliente.tel_formatado || 'Não informado'}</p>
    `;
}

// ========================================
// CARREGAR PLANOS
// ========================================
function carregarPlanos() {
    fetch('matricula_ajax.php?action=listar_planos')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                planos = data.planos;
                console.log('Planos carregados:', planos); // Debug
                
                const planFilter = document.getElementById('planFilter');
                if (planFilter) {
                    planFilter.innerHTML = '<option value="all">Todos os Planos</option>';
                    planos.forEach(plano => {
                        const option = document.createElement('option');
                        option.value = plano.id_plano;
                        option.textContent = plano.nm_plano;
                        planFilter.appendChild(option);
                    });
                }
                
                // Atualizar cards de planos se existirem
                atualizarCardsPlanos();
            }
        })
        .catch(error => {
            console.error('Erro ao carregar planos:', error);
        });
}

// ========================================
// ATUALIZAR CARDS DE PLANOS COM DADOS DO BANCO
// ========================================
function atualizarCardsPlanos() {
    if (!planos || planos.length === 0) {
        console.warn('Nenhum plano carregado ainda');
        return;
    }
    
    const planCards = document.querySelectorAll('.plan-card');
    
    // Mapear os planos por ordem de valor
    const planosOrdenados = [...planos].sort((a, b) => parseFloat(a.vl_plano) - parseFloat(b.vl_plano));
    
    console.log('Atualizando cards com planos:', planosOrdenados);
    
    planCards.forEach((card, index) => {
        if (planosOrdenados[index]) {
            const plano = planosOrdenados[index];
            const h4 = card.querySelector('h4');
            const p = card.querySelector('p');
            
            if (h4) h4.textContent = plano.nm_plano;
            if (p) p.textContent = `R$ ${parseFloat(plano.vl_plano).toFixed(2).replace('.', ',')}`;
            
            card.dataset.idPlano = plano.id_plano;
            card.setAttribute('onclick', `selectPlan(${plano.id_plano})`);
            
            console.log(`Card ${index} atualizado:`, plano.nm_plano, plano.id_plano);
        }
    });
}

// ========================================
// SELECIONAR PLANO
// ========================================
function selectPlan(idPlano) {
    console.log('selectPlan chamada com ID:', idPlano, 'Tipo:', typeof idPlano);
    console.log('Planos disponíveis:', planos);
    
    // Remove seleção anterior
    document.querySelectorAll('.plan-card').forEach(card => {
        card.classList.remove('selected');
    });
    
    // Adiciona seleção ao card clicado
    const cardClicado = event ? event.target.closest('.plan-card') : document.querySelector(`[data-id-plano="${idPlano}"]`);
    if (cardClicado) {
        cardClicado.classList.add('selected');
        console.log('Card selecionado:', cardClicado);
    }
    
    // Buscar plano pelo ID (converter para número)
    planoSelecionado = planos.find(p => parseInt(p.id_plano) === parseInt(idPlano));
    
    if (planoSelecionado) {
        console.log('✅ Plano selecionado com sucesso:', planoSelecionado);
        mostrarToast(`${planoSelecionado.nm_plano} selecionado - R$ ${parseFloat(planoSelecionado.vl_plano).toFixed(2)}`, 'success');
    } else {
        console.error('❌ Plano não encontrado! ID buscado:', idPlano);
        console.error('IDs disponíveis:', planos.map(p => ({ id: p.id_plano, tipo: typeof p.id_plano })));
        mostrarToast('Erro ao selecionar plano', 'error');
    }
}

// ========================================
// CALCULAR VENCIMENTO
// ========================================
function calcularVencimento() {
    const dataInicio = document.getElementById('dataInicio').value;
    const vigencia = document.getElementById('vigencia').value;
    const dataVencimento = document.getElementById('dataVencimento');
    
    if (!dataInicio) {
        mostrarToast('Selecione a data de início primeiro', 'error');
        return;
    }
    
    const inicio = new Date(dataInicio);
    let vencimento = new Date(inicio);
    
    switch(vigencia) {
        case 'mensal':
            vencimento.setDate(vencimento.getDate() + 30);
            break;
        case 'trimestral':
            vencimento.setDate(vencimento.getDate() + 90);
            break;
        case 'semestral':
            vencimento.setDate(vencimento.getDate() + 180);
            break;
        case 'anual':
            vencimento.setDate(vencimento.getDate() + 365);
            break;
    }
    
    const ano = vencimento.getFullYear();
    const mes = String(vencimento.getMonth() + 1).padStart(2, '0');
    const dia = String(vencimento.getDate()).padStart(2, '0');
    
    dataVencimento.value = `${ano}-${mes}-${dia}`;
}

// ========================================
// SUBMIT FORMULÁRIO
// ========================================
function handleSubmit(e) {
    e.preventDefault();
    
    console.log('=== VALIDAÇÃO DO FORMULÁRIO ===');
    console.log('Cliente selecionado:', clienteSelecionado);
    console.log('Plano selecionado:', planoSelecionado);
    
    // Validações
    if (!clienteSelecionado) {
        mostrarToast('Busque um cliente primeiro!', 'error');
        return;
    }
    
    if (!planoSelecionado) {
        console.error('❌ Nenhum plano foi selecionado!');
        console.log('Planos carregados:', planos);
        mostrarToast('Selecione um plano!', 'error');
        return;
    }
    
    const dataInicio = document.getElementById('dataInicio').value;
    const vigencia = document.getElementById('vigencia').value;
    const apareceRanking = document.getElementById('apareceRanking').checked;
    
    if (!dataInicio) {
        mostrarToast('Selecione a data de início!', 'error');
        return;
    }
    
    const formData = {
        cod_cli: clienteSelecionado.cod_cli,
        id_plano: parseInt(planoSelecionado.id_plano),
        dt_inicio: dataInicio,
        vigencia: vigencia,
        aparece_ranking: apareceRanking
    };
    
    console.log('📤 Enviando dados:', formData);
    
    fetch('matricula_ajax.php?action=cadastrar_matricula', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        console.log('📥 Resposta do cadastro:', data);
        if (data.success) {
            mostrarToast(data.message || 'Matrícula cadastrada com sucesso!', 'success');
            fecharModal();
            carregarMatriculas();
            carregarEstatisticas();
        } else {
            mostrarToast(data.message || 'Erro ao cadastrar matrícula', 'error');
        }
    })
    .catch(error => {
        console.error('❌ Erro:', error);
        mostrarToast('Erro ao processar requisição', 'error');
    });
}

// ========================================
// CARREGAR MATRÍCULAS
// ========================================
function carregarMatriculas() {
    fetch('matricula_ajax.php?action=listar_matriculas')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                matriculas = data.matriculas;
                renderizarTabela(matriculas);
            } else {
                const tableBody = document.getElementById('tableBody');
                if (tableBody) {
                    tableBody.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 40px; color: #64748b;">Nenhuma matrícula cadastrada</td></tr>';
                }
            }
        })
        .catch(error => {
            console.error('Erro ao carregar matrículas:', error);
            const tableBody = document.getElementById('tableBody');
            if (tableBody) {
                tableBody.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 40px; color: #ef4444;">Erro ao carregar matrículas</td></tr>';
            }
        });
}

// ========================================
// RENDERIZAR TABELA
// ========================================
function renderizarTabela(data) {
    const tableBody = document.getElementById('tableBody');
    if (!tableBody) return;
    
    if (data.length === 0) {
        tableBody.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 40px; color: #64748b;">Nenhuma matrícula encontrada</td></tr>';
        return;
    }
    
    tableBody.innerHTML = '';
    data.forEach(mat => {
        const tr = document.createElement('tr');
        
        // Determinar status visual
        let statusClass = 'active';
        let statusLabel = 'Ativa';
        let statusIcon = 'fa-check-circle';
        
        if (mat.status === 'E') {
            statusClass = 'expired';
            statusLabel = 'Vencida';
            statusIcon = 'fa-exclamation-triangle';
        } else if (mat.status === 'V') {
            statusClass = 'expiring';
            statusLabel = 'Vencendo';
            statusIcon = 'fa-clock';
        }
        
        tr.innerHTML = `
            <td><strong>#${String(mat.nr_matricula).padStart(6, '0')}</strong></td>
            <td>
                ${mat.nm_cli}<br>
                <small style="color: #64748b;">CPF: ${mat.cpf_formatado}</small>
            </td>
            <td>
                ${mat.nm_plano}<br>
                <small style="color: #8b5cf6; font-weight: 600;">R$ ${parseFloat(mat.vl_plano || mat.plano_valor || 0).toFixed(2).replace('.', ',')}</small>
            </td>
            <td>${mat.ie_ranking === 'S' ? 'Sim' : 'Não'}</td>
            <td>${formatarData(mat.dt_vencimento)}</td>
            <td>
                <span class="status-badge ${statusClass}">
                    <i class="fas ${statusIcon}"></i> ${statusLabel}
                </span>
            </td>
            <td>
                <div class="action-buttons">
                    <button class="btn-icon delete" onclick="inativarMatricula(${mat.nr_matricula})" title="Inativar">
                        <i class="fas fa-ban"></i>
                    </button>
                </div>
            </td>
        `;
        
        tableBody.appendChild(tr);
    });
}

// ========================================
// FILTRAR TABELA
// ========================================
function filtrarTabela() {
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const planFilter = document.getElementById('planFilter');
    
    let filtradas = [...matriculas];
    
    // Filtro de busca
    if (searchInput) {
        const termoBusca = searchInput.value.toLowerCase();
        if (termoBusca) {
            filtradas = filtradas.filter(mat => 
                mat.nm_cli.toLowerCase().includes(termoBusca) ||
                mat.cpf_formatado.includes(termoBusca) ||
                String(mat.nr_matricula).includes(termoBusca)
            );
        }
    }
    
    // Filtro de status
    if (statusFilter && statusFilter.value !== 'all') {
        filtradas = filtradas.filter(mat => mat.status === statusFilter.value);
    }
    
    // Filtro de plano
    if (planFilter && planFilter.value !== 'all') {
        filtradas = filtradas.filter(mat => mat.id_plano == planFilter.value);
    }
    
    renderizarTabela(filtradas);
}

// ========================================
// CARREGAR ESTATÍSTICAS
// ========================================
function carregarEstatisticas() {
    fetch('matricula_ajax.php?action=estatisticas')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const activeCount = document.getElementById('activeCount');
                const expiringCount = document.getElementById('expiringCount');
                const expiredCount = document.getElementById('expiredCount');
                
                if (activeCount) activeCount.textContent = data.ativas || 0;
                if (expiringCount) expiringCount.textContent = data.vencendo || 0;
                if (expiredCount) expiredCount.textContent = data.vencidas || 0;
            }
        })
        .catch(error => {
            console.error('Erro ao carregar estatísticas:', error);
        });
}

// ========================================
// INATIVAR MATRÍCULA
// ========================================
function inativarMatricula(id) {
    if (!confirm('Deseja realmente inativar esta matrícula?')) {
        return;
    }
    
    fetch('matricula_ajax.php?action=inativar_matricula', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ nr_matricula: id })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            mostrarToast('Matrícula inativada com sucesso!', 'success');
            carregarMatriculas();
            carregarEstatisticas();
        } else {
            mostrarToast(data.message || 'Erro ao inativar matrícula', 'error');
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        mostrarToast('Erro ao processar requisição', 'error');
    });
}

// ========================================
// MODAL
// ========================================
function abrirModal(tipo) {
    const modal = document.getElementById('matriculaModal');
    if (modal) {
        modal.classList.add('active');
        
        // Resetar form
        const form = document.getElementById('matriculaForm');
        if (form) form.reset();
        
        // Limpar info cliente
        const clientInfo = document.getElementById('clientInfo');
        if (clientInfo) clientInfo.style.display = 'none';
        
        clienteSelecionado = null;
        planoSelecionado = null;
        
        // Definir data mínima como hoje
        const dataInicio = document.getElementById('dataInicio');
        if (dataInicio) {
            const hoje = new Date();
            const ano = hoje.getFullYear();
            const mes = String(hoje.getMonth() + 1).padStart(2, '0');
            const dia = String(hoje.getDate()).padStart(2, '0');
            dataInicio.min = `${ano}-${mes}-${dia}`;
        }
    }
}

function fecharModal() {
    const modal = document.getElementById('matriculaModal');
    if (modal) {
        modal.classList.remove('active');
    }
}

// ========================================
// FUNÇÕES AUXILIARES
// ========================================
function formatarData(data) {
    if (!data) return '-';
    const d = new Date(data);
    return d.toLocaleDateString('pt-BR');
}

function mostrarToast(mensagem, tipo) {
    // Remover toast anterior se existir
    const toastAnterior = document.querySelector('.toast');
    if (toastAnterior) {
        toastAnterior.remove();
    }
    
    const toast = document.createElement('div');
    toast.className = `toast ${tipo}`;
    toast.innerHTML = `
        <i class="fas fa-${tipo === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        <span>${mensagem}</span>
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('hide');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Fechar modal ao clicar fora
window.onclick = function(event) {
    const modal = document.getElementById('matriculaModal');
    if (event.target === modal) {
        fecharModal();
    }
}