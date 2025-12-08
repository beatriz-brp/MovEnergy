let intervalId = 0;
let timer = 0;
let marks = [];
let startTime = null;
let pausedTime = 0;
let dataHoraInicio = null; // Armazenar data/hora de início

const timerEl = document.getElementById('timer');
const marksList = document.getElementById('marks-list');

// Formatar tempo (sem centésimos - apenas HH:MM:SS)
const formatTime = (time) => {
    const totalSeconds = Math.floor(time / 100);
    const hours = Math.floor(totalSeconds / 3600);
    const minutes = Math.floor((totalSeconds % 3600) / 60);
    const seconds = totalSeconds % 60;
    
    return `${hours.toString().padStart(2, '0')}:` +
           `${minutes.toString().padStart(2, '0')}:` +
           `${seconds.toString().padStart(2, '0')}`;
};

// Formatar tempo simplificado (MM:SS)
const formatTimeSimple = (timeInSeconds) => {
    const minutes = Math.floor(timeInSeconds / 60);
    const seconds = Math.floor(timeInSeconds % 60);
    return `${minutes}min ${seconds}seg`;
};

// Formatar data para MySQL (YYYY-MM-DD HH:MM:SS)
const formatarDataMySQL = (date) => {
    const ano = date.getFullYear();
    const mes = String(date.getMonth() + 1).padStart(2, '0');
    const dia = String(date.getDate()).padStart(2, '0');
    const hora = String(date.getHours()).padStart(2, '0');
    const minuto = String(date.getMinutes()).padStart(2, '0');
    const segundo = String(date.getSeconds()).padStart(2, '0');
    
    return `${ano}-${mes}-${dia} ${hora}:${minuto}:${segundo}`;
};

const addMarkToList = (markIndex, markTime) => {
    if (marksList) {
        marksList.innerHTML += `<p>#${markIndex} - ${formatTime(markTime)}</p>`;
    }
};

const markTime = () => {
    if (timer > 0) {
        marks.push(timer);
        addMarkToList(marks.length, timer);
    }
};

const toggleTimer = () => {
    const button = document.getElementById('power');
    if (!button) return;

    const action = button.getAttribute('action');

    clearInterval(intervalId);

    if (action === 'start' || action === 'continue') {
        if (action === 'start') {
            startTime = Date.now();
            dataHoraInicio = new Date(); // Armazenar data/hora de início
            pausedTime = 0;
            timer = 0;
            marks = []; 
            if (marksList) marksList.innerHTML = '';
        } else {
            startTime = Date.now() - pausedTime;
        }

        intervalId = setInterval(() => {
            const elapsed = Date.now() - startTime;
            timer = Math.floor(elapsed / 10); 
            setTimer(timer);
        }, 10);

        button.setAttribute('action', 'pause');
        button.innerHTML = '<i class="fa-solid fa-pause"></i>';
    } else if (action === 'pause') {
        pausedTime = Date.now() - startTime;
        button.setAttribute('action', 'continue');
        button.innerHTML = '<i class="fa-solid fa-play"></i>';
    }
};

const resetTimer = () => {
    clearInterval(intervalId);
    timer = 0;
    marks = [];
    startTime = null;
    pausedTime = 0;
    dataHoraInicio = null;
    setTimer(timer);
    if (marksList) marksList.innerHTML = '';

    const button = document.getElementById('power');
    if (button) {
        button.setAttribute('action', 'start');
        button.innerHTML = '<i class="fa-solid fa-play"></i>';
    }

    const resultadosSection = document.getElementById('resultados-section');
    if (resultadosSection) {
        resultadosSection.style.display = 'none';
    }

    const resumoEl = document.getElementById('resultado-resumo');
    const equivalenciasEl = document.getElementById('resultado-equivalencias');
    const descontosEl = document.getElementById('resultado-descontos');

    if (resumoEl) resumoEl.innerHTML = '';
    if (equivalenciasEl) equivalenciasEl.innerHTML = '';
    if (descontosEl) descontosEl.innerHTML = '';
    
    const cliente = document.getElementById('cliente');
    const equipamento = document.getElementById('equipamento');
    const calorias = document.getElementById('calorias');

    if (cliente) cliente.value = '';
    if (equipamento) equipamento.value = '';
    if (calorias) calorias.value = '';
};

const setTimer = (time) => {
    if (timerEl) {
        timerEl.innerText = formatTime(time);
    }
};

// Função para salvar no banco
async function salvarTreinoNoBanco(dadosTreino) {
    try {
        const response = await fetch('timer.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(dadosTreino)
        });

        const resultado = await response.json();
        
        if (resultado.success) {
            // Mostrar mensagem de sucesso
            mostrarNotificacao('✅ Treino salvo com sucesso!', 'success');
            return true;
        } else {
            // Mostrar erro
            mostrarNotificacao('❌ Erro: ' + resultado.message, 'error');
            if (resultado.errors) {
                console.error('Erros:', resultado.errors);
            }
            return false;
        }
    } catch (error) {
        console.error('Erro ao salvar:', error);
        mostrarNotificacao('❌ Erro de conexão ao salvar treino', 'error');
        return false;
    }
}

// Função para mostrar notificações
function mostrarNotificacao(mensagem, tipo = 'info') {
    // Remove notificação anterior se existir
    const notifAnterior = document.querySelector('.notification-toast');
    if (notifAnterior) {
        notifAnterior.remove();
    }

    const notif = document.createElement('div');
    notif.className = `notification-toast notification-${tipo}`;
    notif.textContent = mensagem;
    
    notif.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        padding: 15px 25px;
        border-radius: 10px;
        font-weight: 600;
        z-index: 10000;
        animation: slideIn 0.3s ease;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    `;

    if (tipo === 'success') {
        notif.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
        notif.style.color = '#fff';
    } else if (tipo === 'error') {
        notif.style.background = 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)';
        notif.style.color = '#fff';
    } else {
        notif.style.background = 'linear-gradient(135deg, #7c3aed 0%, #a855f7 100%)';
        notif.style.color = '#fff';
    }

    document.body.appendChild(notif);

    setTimeout(() => {
        notif.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notif.remove(), 300);
    }, 3000);
}

function validarCampo(campo, valido) {
    if (!campo) return;
    if (campo.value === '') {
        campo.style.borderColor = 'rgba(139, 92, 246, 0.3)';
        return;
    }
    campo.style.borderColor = valido ? '#10B981' : '#EF4444';
}

function mostrarResultados() {
    const resultadosSection = document.getElementById('resultados-section');
    if (resultadosSection) {
        resultadosSection.style.display = 'block';
        
        setTimeout(() => {
            resultadosSection.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }, 100);
    }

    const subTabButtons = document.querySelectorAll('.sub-tab-btn');
    const subTabContents = document.querySelectorAll('.sub-tab-content');
    
    subTabButtons.forEach(btn => btn.classList.remove('active'));
    subTabContents.forEach(content => content.classList.remove('active'));
    
    document.querySelector('[data-subtab="resumo"]')?.classList.add('active');
    document.getElementById('resultado-resumo')?.classList.add('active');
}

document.addEventListener('DOMContentLoaded', () => {
    setTimer(0);

    const powerBtn = document.getElementById('power');
    const markBtn = document.getElementById('mark');
    
    if (powerBtn) powerBtn.addEventListener('click', toggleTimer);
    if (markBtn) markBtn.addEventListener('click', markTime);
    
    // Cliente vem da sessão, não precisa validar
    document.getElementById('equipamento')?.addEventListener('input', function(e) {
        validarCampo(e.target, e.target.value.trim().length >= 1 && !isNaN(parseInt(e.target.value)));
    });
    document.getElementById('calorias')?.addEventListener('input', function(e) {
        const valor = parseFloat(e.target.value);
        validarCampo(e.target, !isNaN(valor) && valor > 0 && valor <= 2000);
    });

    const calcularBtn = document.getElementById("calcular");

    if (calcularBtn) {
        calcularBtn.addEventListener("click", async function () {
            
            const clienteId = document.getElementById('cliente').value.trim(); // Vem do hidden input
            const equipamentoId = document.getElementById('equipamento').value.trim();
            const calorias = parseFloat(document.getElementById("calorias").value);

            // Validações
            const erros = [];
            if (!equipamentoId || isNaN(parseInt(equipamentoId))) erros.push('ID do Equipamento inválido (deve ser número)');
            if (isNaN(calorias) || calorias <= 0) erros.push('Calorias inválidas');

            if (erros.length > 0) {
                alert('❌ Erros:\n• ' + erros.join('\n• '));
                return;
            }

            const tempoSegundos = timer * 0.01;
            if (tempoSegundos < 30) {
                if (!confirm('⚠️ Tempo muito baixo. Continuar?')) return;
            }

            // Parar o cronômetro ao calcular
            const button = document.getElementById('power');
            if (button && button.getAttribute('action') === 'pause') {
                button.click(); // Pausa o cronômetro
            }

            // Calcular data/hora fim
            const dataHoraFim = new Date();

            const tipoEquipamento = document.getElementById('tipo-equipamento').value;
            let eficEquipamento;

            if (tipoEquipamento === 'bike') {
                eficEquipamento = 0.70; 
            } else if (tipoEquipamento === 'eliptico') {
                eficEquipamento = 0.65;
            } else {
                eficEquipamento = 0.60;
            }

            const KCAL_TO_JOULE = 4184;
            const JOULE_TO_WH_DIVISOR = 3600;
            const EFICIENCIA_FIXA = 0.20;

            const energiaMecanicaWh = calorias * (KCAL_TO_JOULE / JOULE_TO_WH_DIVISOR); 
            const eficienciaFinal = EFICIENCIA_FIXA * eficEquipamento;
            const energiaEletricaWh = energiaMecanicaWh * eficienciaFinal;
            const energiaEletricaKWh = energiaEletricaWh / 1000;
            const pontos = Math.floor(energiaEletricaWh);
            const potenciaMediaW = tempoSegundos > 0 ? (energiaMecanicaWh * JOULE_TO_WH_DIVISOR) / tempoSegundos : 0; 
            
            const whPorCelular = 15;
            const cargasCelular = energiaEletricaWh / whPorCelular;
            const celularesCompletos = Math.floor(cargasCelular);
            const celularParcial = Math.round((cargasCelular - celularesCompletos) * 100);

            const potenciaLed = 10;
            const tempoLedHoras = energiaEletricaWh / potenciaLed;
            const ledHoras = Math.floor(tempoLedHoras);
            const ledMinutos = Math.round((tempoLedHoras - ledHoras) * 60);

            function gerarBarra(percentual, total = 5) {
                const cheios = Math.floor((percentual / 100) * total);
                const vazios = total - cheios;
                return '■ '.repeat(cheios) + '□'.repeat(vazios);
            }

            const barraCelular = gerarBarra(celularParcial);
            const barraLed = gerarBarra((tempoLedHoras / 10) * 100);

            const descontoPercentual = Math.min(pontos / 100, 15);
            const valorPlano = 150;
            const valorDesconto = (valorPlano * descontoPercentual) / 100;
            const valorFinal = valorPlano - valorDesconto;

            let categoria = { nome: 'Bronze', emoji: '🥉', cor: '#cd7f32' };
            if (pontos >= 1500) categoria = { nome: 'Elite', emoji: '👑', cor: '#9c27b0' };
            else if (pontos >= 1000) categoria = { nome: 'Platina', emoji: '💎', cor: '#e5e4e2' };
            else if (pontos >= 600) categoria = { nome: 'Ouro', emoji: '🥇', cor: '#ffd700' };
            else if (pontos >= 300) categoria = { nome: 'Prata', emoji: '🥈', cor: '#c0c0c0' };

            // ===== SALVAR NO BANCO DE DADOS =====
            const dadosTreino = {
                nr_patrimonio: parseInt(equipamentoId),
                nr_matricula: parseInt(clienteId),
                dh_inicio: formatarDataMySQL(dataHoraInicio || new Date()),
                dh_fim: formatarDataMySQL(dataHoraFim),
                energia_gerada: parseFloat(energiaEletricaWh.toFixed(2)),
                cal: parseFloat(calorias.toFixed(2)),
                eMecanica: parseFloat(energiaMecanicaWh.toFixed(2)),
                pontos: pontos,
                pdesconto: parseFloat(descontoPercentual.toFixed(2))
            };

            // Tentar salvar no banco
            const salvou = await salvarTreinoNoBanco(dadosTreino);

            // ===== PREENCHER ABA RESUMO =====
            const resumoEl = document.getElementById("resultado-resumo");
            if (resumoEl) {
                resumoEl.innerHTML = `
                    <div class="resultado-container">
                        ${salvou ? `
                            <div style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.4); padding: 12px; border-radius: 10px; text-align: center; margin-bottom: 20px; color: #10b981;">
                                ✅ <strong>Treino salvo no sistema!</strong>
                            </div>
                        ` : ''}
                        
                        <div class="resultado-header">
                            <div class="resultado-categoria" style="color: ${categoria.cor};">
                                ${categoria.emoji}
                            </div>
                            <div class="resultado-categoria-nome" style="color: ${categoria.cor};">
                                Categoria ${categoria.nome}
                            </div>
                        </div>

                        <div class="resultado-energia">
                            <div class="resultado-energia-label">⚡ ENERGIA ELÉTRICA GERADA</div>
                            <div class="resultado-energia-valor">${energiaEletricaWh.toFixed(2)} Wh</div>
                            <div class="resultado-energia-sub">${energiaEletricaKWh.toFixed(6)} kWh • Potência média: ${potenciaMediaW.toFixed(1)} W</div>
                        </div>

                        <div class="resultado-grid">
                            <div class="resultado-card">
                                <div class="resultado-card-label">⏱️ TEMPO</div>
                                <div class="resultado-card-valor">${formatTimeSimple(tempoSegundos)}</div>
                            </div>
                            <div class="resultado-card">
                                <div class="resultado-card-label">🔥 CALORIAS</div>
                                <div class="resultado-card-valor">${calorias.toFixed(0)} kcal</div>
                            </div>
                            <div class="resultado-card">
                                <div class="resultado-card-label">⚙️ E. MECÂNICA</div>
                                <div class="resultado-card-valor">${energiaMecanicaWh.toFixed(1)} Wh</div>
                            </div>
                            <div class="resultado-card">
                                <div class="resultado-card-label">🏆 PONTOS</div>
                                <div class="resultado-card-valor destaque">${pontos} pts</div>
                            </div>
                        </div>

                        <div class="resultado-secao">
                            <div class="resultado-secao-titulo">📝 CÁLCULO APLICADO:</div>
                            <div class="resultado-item" style="margin-left: 0; font-size: 0.85rem; line-height: 1.8;">
                                1. Energia Mecânica = ${calorias} kcal × 4184 J/kcal ÷ 3600 J/Wh = ${energiaMecanicaWh.toFixed(2)} Wh<br>
                                2. Eficiência Final = ${EFICIENCIA_FIXA * 100}% (Gerador) × ${eficEquipamento * 100}% (Equip.) = ${(eficienciaFinal * 100).toFixed(2)}%<br>
                                3. Energia Elétrica = ${energiaMecanicaWh.toFixed(2)} Wh × ${(eficienciaFinal * 100).toFixed(2)}% = ${energiaEletricaWh.toFixed(2)} Wh<br>
                                4. Potência Média = ${energiaMecanicaWh.toFixed(2)} Wh × 3600 ÷ ${tempoSegundos.toFixed(0)}s = ${potenciaMediaW.toFixed(1)} W
                            </div>
                        </div>
                    </div>
                `;
            }

            // ===== PREENCHER ABA EQUIVALÊNCIAS =====
            const equivalenciasEl = document.getElementById("resultado-equivalencias");
            if (equivalenciasEl) {
                equivalenciasEl.innerHTML = `
                    <div class="resultado-container">
                        <div class="resultado-secao">
                            <div class="resultado-secao-titulo">📱 CELULARES CARREGADOS (15 Wh cada):</div>
                            ${celularesCompletos > 0 ? `
                                <div class="resultado-item resultado-item-destaque">
                                    <span class="resultado-barra">■■ </span> ${celularesCompletos} completo(s)
                                </div>
                            ` : ''}
                            ${celularParcial > 0 ? `
                                <div class="resultado-item">
                                    <span class="resultado-barra">${barraCelular}</span> + ${celularParcial}% do próximo
                                </div>
                            ` : ''}
                            ${celularesCompletos === 0 && celularParcial === 0 ? `
                                <div class="resultado-item resultado-item-secundario">
                                    <div class="resultado-barra">[□□□□□]</div> ${(cargasCelular * 100).toFixed(0)}% de 1 celular
                                </div>
                            ` : ''}
                        </div>

                        <div class="resultado-divisor"></div>

                        <div class="resultado-secao">
                            <div class="resultado-secao-titulo">💡 ILUMINAÇÃO LED 10W:</div>
                            <div class="resultado-item resultado-item-destaque">
                                <span class="resultado-barra">${barraLed}</span> ${ledHoras}h${ledMinutos}min de 10h
                            </div>
                            <div class="resultado-item resultado-item-secundario" style="margin-top: 5px;">
                                Meta: 10 horas = 100 Wh
                            </div>
                        </div>
                    </div>
                `;
            }

            // ===== PREENCHER ABA DESCONTOS =====
            const descontosEl = document.getElementById("resultado-descontos");
            if (descontosEl) {
                descontosEl.innerHTML = `
                    <div class="resultado-container">
                        ${descontoPercentual > 0 ? `
                            <div class="resultado-desconto">
                                <div class="resultado-desconto-label">✅ SEU DESCONTO MENSAL</div>
                                <div class="resultado-desconto-valor">${descontoPercentual.toFixed(1)}%</div>
                                <div class="resultado-desconto-info">
                                    Plano R$ ${valorPlano.toFixed(2)} → Você paga: <strong>R$ ${valorFinal.toFixed(2)}</strong>
                                </div>
                                <div class="resultado-desconto-economia">
                                     Economia mensal: R$ ${valorDesconto.toFixed(2)}
                                </div>
                            </div>
                            <div class="resultado-divisor"></div>
                        ` : `
                            <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                                <p style="font-size: 48px; margin-bottom: 10px;">🎯</p>
                                <p>Acumule mais pontos para ganhar desconto!</p>
                            </div>
                            <div class="resultado-divisor"></div>
                        `}

                        <div class="resultado-tabela">
                            <div class="resultado-tabela-titulo">📊 SISTEMA DE DESCONTOS:</div>
                            <div class="resultado-tabela-item">• 100 pts = 1% (R$ 1,50) → ~5 treinos de 220 kcal</div>
                            <div class="resultado-tabela-item">• 500 pts = 5% (R$ 7,50) → ~25 treinos</div>
                            <div class="resultado-tabela-item">• 1.000 pts = 10% (R$ 15,00) → ~50 treinos</div>
                            <div class="resultado-tabela-item destaque">• <strong>1.500 pts = 15% MÁXIMO (R$ 22,50) → ~75 treinos</strong></div>
                            <div class="resultado-tabela-item" style="margin-top: 8px; font-style: italic; font-size: 0.8rem;">
                                💡 1 ponto = 1 Wh de energia elétrica gerada (~14% eficiência final)
                            </div>
                        </div>
                    </div>
                `;
            }

            mostrarResultados();
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.code === 'Space' && e.target.tagName !== 'INPUT') {
            e.preventDefault();
            document.getElementById('power')?.click();
        }
        if (e.code === 'Enter' && e.target.id === 'calorias') {
            e.preventDefault();
            document.getElementById('calcular')?.click();
        }
    });

    // Adicionar CSS para animações das notificações
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
});