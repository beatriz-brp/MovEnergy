// dashboard_energia.js
// Gerenciamento de dados de energia e estatísticas do dashboard admin

console.log('✅ dashboard_energia.js carregado');

// ========================================
// CARREGAR ENERGIA DO DIA
// ========================================
async function carregarEnergiaDia() {
    try {
        console.log('🔄 Buscando energia do dia...');
        
        const response = await fetch('get_energia_hoje.php');
        const data = await response.json();
        
        console.log('📊 Dados recebidos:', data);
        
        if (data.success) {
            // Atualizar valor principal de energia
            const energiaHoje = document.getElementById('energia-hoje');
            if (energiaHoje) {
                energiaHoje.textContent = `${data.energia_formatada} kWh`;
            }
            
            // Atualizar informação de CO2 e usuários ativos
            const cardEnergy = document.querySelector('.card-energy');
            if (cardEnergy) {
                let smallElement = cardEnergy.querySelector('small');
                
                if (!smallElement) {
                    // Se não existir, criar o elemento
                    smallElement = document.createElement('small');
                    cardEnergy.appendChild(smallElement);
                }
                
                // Texto personalizado com número de usuários
                const textoUsuarios = data.total_clientes === 1 
                    ? '1 usuário gerou energia hoje'
                    : `${data.total_clientes} usuários geraram energia hoje`;
                
                smallElement.innerHTML = `
                    Equivalente a ${data.co2_evitado} kg de CO₂ evitado<br>
                    <span style="color: #4ade80; font-weight: 500;">
                        ${textoUsuarios}
                    </span>
                `;
            }
            
            console.log('✅ Energia atualizada:', data.energia_formatada, 'kWh');
            console.log('🌱 CO₂ evitado:', data.co2_evitado, 'kg');
            console.log('👥 Clientes ativos hoje:', data.total_clientes);
            console.log('🏋️ Total de treinos:', data.total_treinos);
            
        } else {
            console.error('❌ Erro na resposta:', data.message);
            
            const energiaHoje = document.getElementById('energia-hoje');
            if (energiaHoje) {
                energiaHoje.textContent = 'Erro ao carregar';
                energiaHoje.style.color = '#ef4444';
            }
        }
        
    } catch (error) {
        console.error('❌ Erro ao carregar energia:', error);
        
        const energiaHoje = document.getElementById('energia-hoje');
        if (energiaHoje) {
            energiaHoje.textContent = 'Erro';
            energiaHoje.style.color = '#ef4444';
        }
    }
}

// ========================================
// CARREGAR ESTATÍSTICAS DE MATRÍCULAS
// ========================================
async function carregarEstatisticasMatriculas() {
    try {
        console.log('🔄 Buscando estatísticas de matrículas...');
        
        const response = await fetch('get_estatisticas_matriculas.php');
        const data = await response.json();
        
        console.log('📊 Estatísticas recebidas:', data);
        
        if (data.success) {
            // Atualizar cards
            const activeCount = document.getElementById('activeCount');
            const expiringCount = document.getElementById('expiringCount');
            const expiredCount = document.getElementById('expiredCount');
            
            if (activeCount) {
                activeCount.textContent = data.ativas;
            }
            if (expiringCount) {
                expiringCount.textContent = data.vencendo;
            }
            if (expiredCount) {
                expiredCount.textContent = data.vencidas;
            }
            
            console.log('✅ Estatísticas atualizadas');
            console.log('📋 Ativas:', data.ativas, '| Vencendo:', data.vencendo, '| Vencidas:', data.vencidas);
            
        } else {
            console.error('❌ Erro nas estatísticas:', data.message);
        }
        
    } catch (error) {
        console.error('❌ Erro ao carregar estatísticas:', error);
    }
}

// ========================================
// ATUALIZAR DASHBOARD COMPLETO
// ========================================
async function atualizarDashboard() {
    console.log('🔄 Atualizando dashboard completo...');
    
    await Promise.all([
        carregarEnergiaDia(),
        carregarEstatisticasMatriculas()
    ]);
    
    console.log('✅ Dashboard atualizado!');
}

// ========================================
// ANIMAÇÃO DE CONTAGEM (OPCIONAL)
// ========================================
function animarContagem(elemento, valorFinal) {
    if (!elemento) return;
    
    const valorInicial = 0;
    const duracao = 1500; // 1.5 segundos
    const incremento = (valorFinal - valorInicial) / (duracao / 16);
    let valorAtual = valorInicial;
    
    const timer = setInterval(() => {
        valorAtual += incremento;
        if (valorAtual >= valorFinal) {
            elemento.textContent = valorFinal;
            clearInterval(timer);
        } else {
            elemento.textContent = Math.floor(valorAtual);
        }
    }, 16);
}

// ========================================
// INICIALIZAÇÃO E AUTO-ATUALIZAÇÃO
// ========================================
document.addEventListener('DOMContentLoaded', () => {
    console.log('🚀 Iniciando dashboard...');
    
    // Carregar dados iniciais
    atualizarDashboard();
    
    // Atualizar a cada 30 segundos (energia em tempo real)
    setInterval(atualizarDashboard, 30000);
    
    console.log('⏱️ Auto-atualização configurada (30s)');
});

// Também atualizar quando a seção dashboard ficar visível
const dashboardSection = document.getElementById('dashboard-section');
if (dashboardSection) {
    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            if (mutation.target.classList.contains('active')) {
                console.log('👁️ Dashboard visível - atualizando...');
                atualizarDashboard();
            }
        });
    });
    
    observer.observe(dashboardSection, {
        attributes: true,
        attributeFilter: ['class']
    });
}

// Exportar funções para uso global
window.carregarEnergiaDia = carregarEnergiaDia;
window.carregarEstatisticasMatriculas = carregarEstatisticasMatriculas;
window.atualizarDashboard = atualizarDashboard;