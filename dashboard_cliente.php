<?php include("protect_cliente.php"); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
   
    <!--CSS-->
    <link rel="stylesheet" href="src/styles/style.css">
    <link rel="stylesheet" href="src/styles/header.css">
    <link rel="stylesheet" href="src/styles/usuario.css">
    <link rel="stylesheet" href="src/styles/dash-cli.css">
   
    <!--Font Awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
   
    <!--Script-->
    <script defer src="src/script/script.js"></script>
    <script defer src="src/script/dashboard.js"></script>
   
    <!--Fonte + Favicon-->
    <link rel="icon" href="src/img/logo_energy.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <header role="banner">
        <div class="header-container">
            <div class="logoMov">
                <div class="logo" aria-hidden="true">
                    <i class="fa-solid fa-bolt logo-icon"></i>
                </div>
                <span class="logo-text">Mov<span class="logo-highlight">Energy</span></span>
            </div>
           
            <nav class="nav" id="nav-menu" role="navigation" aria-label="Navegação principal">
                <ul class="nav-links">
                    <li><a href="camera.html" class="nav-link">
                       <i class="fas fa-dumbbell nav-icon"></i>
                        <span>Treino</span>
                    </a></li>
                    <li><a href="#dashboard" class="nav-link active" data-section="dashboard">
                        <i class="fas fa-chart-line nav-icon"></i>
                        <span>Dashboard</span>
                    </a></li>
                    <li><a href="#historico" class="nav-link" data-section="historico">
                        <i class="fas fa-history nav-icon"></i>
                        <span>Histórico</span>
                    </a></li>
                    <li><a href="#ranking" class="nav-link" data-section="ranking">
                        <i class="fas fa-trophy nav-icon"></i>
                        <span>Ranking</span>
                    </a></li>
                    <li><a href="#plano" class="nav-link" data-section="plano">
                        <i class="fas fa-crown nav-icon"></i>
                        <span>Meu Plano</span>
                   <li><a href="formcliente.php?cod_cli=<?= $_SESSION['id'] ?>" class="nav-link">
    <i class="fas fa-user-edit nav-icon"></i>
    <span>Editar Perfil</span>
</a></li>
               
                <a href="logout.php" class="btn-login">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Sair</span>
                </a>
            </nav>
           
            <button class="hamburger" id="hamburger" aria-label="Toggle menu" aria-expanded="false" aria-controls="nav-menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <main id="dashboard-main">
        <!-- SEÇÃO DASHBOARD -->
        <section id="dashboard-section" class="content-section active">
            <div class="dashboard-section">
                <div class="dashboard-header">
                    <h1>Olá, <?php echo $_SESSION["nome"]; ?>!
                        <br><h4>Você é a fonte e nós mostramos o impacto!</h4>
                    </h1>
                </div>

                <!-- Ação de Registrar Treino -->
                <div class="dashboard-actions">
                    <div class="action-card scan-qr">
                        <div class="scan-icon">
                            <i class="fas fa-qrcode"></i>
                        </div>
                        <h3>Registrar Treino</h3>
                        <p>Use o QR Code do equipamento para começar.</p>
                        <a href="camera.html">
                            <button class="btn primary" id="scan-qr-btn">
                                <i class="fas fa-camera"></i> Escanear QR Code
                            </button>
                        </a>
                    </div>
                </div>

                <!-- CARD DESTAQUE - STREAK -->
                <div class="card-streak-hero">
                    <div class="streak-content">
                        <div class="streak-info">
                            <div class="streak-label">Sequência Atual</div>
                            <div class="streak-value" id="sequencia">
                                <i class="fas fa-spinner fa-spin"></i>
                            </div>
                            <div class="streak-description">dias consecutivos! Continue assim!🔥</div>
                        </div>
                    </div>
                </div>

                <!-- Cards de Estatísticas -->
                <h4 class="section-subtitle">Seu Desempenho</h4>
                <div class="dashboard-cards">
                    <div class="card card-energy">
                        <div class="card-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h3>Energia Gerada Hoje</h3>
                        <p class="data-value" id="energia-hoje">
                            <i class="fas fa-spinner fa-spin"></i>
                        </p>
                        <small>Equivalente a <span id="co2-evitado">0.00</span> kg de CO₂ evitado</small>
                    </div>

                    <div class="card card-sessions">
                        <div class="card-icon">
                            <i class="fas fa-dumbbell"></i>
                        </div>
                        <h3>Sessões de Hoje</h3>
                        <p class="data-value" id="sessoes-hoje">
                            <i class="fas fa-spinner fa-spin"></i>
                        </p>
                        <small>Média: <span id="media-sessao">0.00</span> kWh/sessão</small>
                    </div>

                    <div class="card card-weekly">
                        <div class="card-icon">
                            <i class="fas fa-battery-three-quarters"></i>
                        </div>
                        <h3>Total Semanal</h3>
                        <p class="data-value" id="total-semana">
                            <i class="fas fa-spinner fa-spin"></i>
                        </p>
                        <small>Equivale a <span id="co2-semana">0.00</span> kg CO₂</small>
                    </div>
                </div>

                <!-- Abas de Navegação -->
                <div class="dashboard-tabs">
                    <button class="tab-btn active" data-period="hoje">
                        <i class="fas fa-calendar-day"></i> Hoje
                    </button>
                    <button class="tab-btn" data-period="semana">
                        <i class="fas fa-calendar-week"></i> Semana
                    </button>
                </div>

                <!-- Gráfico -->
                <div class="chart-container">
                    <div class="chart-header">
                        <h3>
                            <i class="fas fa-chart-area"></i>
                            <span id="chart-title">Detalhamento por Hora</span>
                        </h3>
                    </div>
                    <canvas id="energyChart"></canvas>
                </div>
            </div>
        </section>

        <!-- SEÇÃO HISTÓRICO -->
        <section id="historico-section" class="content-section">
            <div class="history-section">
                <h2>Histórico de Treinos</h2>
                <div class="history-table-container">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Equipamento</th>
                                <th>Calorias</th>
                                <th>Energia Gerada (kWh)</th>
                                <th>Pontos</th>
                            </tr>
                        </thead>
                        <tbody id="history-data">
                            <tr>
                                <td colspan="5" style="text-align: center;">
                                    <i class="fas fa-spinner fa-spin"></i> Carregando...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- SEÇÃO RANKING -->
        <section id="ranking-section" class="content-section">
            <div class="ranking-section">
                <h2>Ranking da Academia</h2>
                <p>Usuários que mais geraram energia neste mês:</p>
                <div class="ranking-list-container">
                    <ol class="ranking-list" id="ranking-list">
                        <li style="text-align: center; list-style: none;">
                            <i class="fas fa-spinner fa-spin"></i> Carregando...
                        </li>
                    </ol>
                </div>
            </div>
        </section>

        <!-- SEÇÃO MEU PLANO -->
        <section id="plano-section" class="content-section">
            <div class="plan-section">
                <h2>Meu Plano de Assinatura</h2>
                <div class="plan-details">
                    <div class="plan-header">
                        <div class="plan-icon">
                            <i class="fas fa-crown"></i>
                        </div>
                        <div class="plan-title">
                            <h3>
                                Plano Ouro
                                <span class="plan-badge">Ativo</span>
                            </h3>
                        </div>
                    </div>

                    <div class="plan-info">
                        <div class="plan-item">
                            <div class="plan-item-label">Valor Mensal</div>
                            <div class="plan-item-value">R$ 150,00</div>
                        </div>

                        <div class="plan-item">
                            <div class="plan-item-label">Desconto Aplicado</div>
                            <div class="plan-item-value discount" id="desconto-plano">0%</div>
                        </div>

                        <div class="plan-item">
                            <div class="plan-item-label">Valor Final</div>
                            <div class="plan-item-value highlight" id="valor-final">R$ 150,00</div>
                        </div>
                    </div>

                    <div class="plan-actions">
                        <button class="btn primary">
                            <i class="fas fa-sync-alt"></i>
                            Alterar Plano
                        </button>
                        <button class="btn btn-secondary">
                            <i class="fas fa-file-invoice"></i>
                            Ver Faturas
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </main>
   
    <div id="footer"></div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>

    <script>
        // VARIÁVEIS GLOBAIS
        let dadosHoje = [];
        let dadosSemana = [];
        let energyChart;

        // BUSCAR DADOS DO BANCO
        async function carregarDados() {
            try {
                const response = await fetch('get_dashboard_data.php');
                const data = await response.json();
                
                if (data.success) {
                    // Atualizar cards
                    document.getElementById('sequencia').textContent = data.dados.sequencia;
                    document.getElementById('energia-hoje').textContent = data.dados.energia_hoje.toFixed(2) + ' kWh';
                    document.getElementById('sessoes-hoje').textContent = data.dados.sessoes_hoje;
                    document.getElementById('co2-evitado').textContent = data.dados.co2_evitado_hoje.toFixed(2);
                    document.getElementById('media-sessao').textContent = data.dados.media_sessao.toFixed(2);
                    document.getElementById('total-semana').textContent = data.dados.total_semana.toFixed(2) + ' kWh';
                    document.getElementById('co2-semana').textContent = data.dados.co2_evitado_semana.toFixed(2);
                    
                    // Armazenar dados para os gráficos
                    dadosHoje = data.dados.grafico_hoje;
                    dadosSemana = data.dados.grafico_semana;
                    
                    // Criar gráfico inicial
                    createChart(dadosHoje, 'hora');
                } else {
                    console.error('Erro ao carregar dados:', data.error);
                    mostrarErro();
                }
            } catch (error) {
                console.error('Erro na requisição:', error);
                mostrarErro();
            }
        }

        // CARREGAR HISTÓRICO
        async function carregarHistorico() {
            try {
                const response = await fetch('get_historico.php');
                const data = await response.json();
                
                const tbody = document.getElementById('history-data');
                
                if (data.success && data.historico.length > 0) {
                    tbody.innerHTML = data.historico.map(item => `
                        <tr>
                            <td>${item.data}</td>
                            <td>${item.equipamento}</td>
                            <td>${item.calorias} kcal</td>
                            <td>${item.energia} kWh</td>
                            <td>${item.pontos} pts</td>
                        </tr>
                    `).join('');
                } else {
                    tbody.innerHTML = '<tr><td colspan="5" style="text-align: center;">Nenhum treino registrado ainda</td></tr>';
                }
            } catch (error) {
                console.error('Erro ao carregar histórico:', error);
                document.getElementById('history-data').innerHTML = '<tr><td colspan="5" style="text-align: center;">Erro ao carregar histórico</td></tr>';
            }
        }

        // CARREGAR RANKING
        async function carregarRanking() {
            try {
                const response = await fetch('get_ranking.php');
                const data = await response.json();
                
                const rankingList = document.getElementById('ranking-list');
                
                if (data.success && data.ranking.length > 0) {
                    const medalhas = ['🥇', '🥈', '🥉'];
                    
                    rankingList.innerHTML = data.ranking.map(item => `
                        <li>
                            <span>${item.posicao <= 3 ? medalhas[item.posicao - 1] : item.posicao + 'º'}</span>
                            <span class="ranking-name ${item.is_usuario ? 'ranking-highlight' : ''}">${item.nome}</span>
                            <span class="ranking-points">${item.pontos} pts</span>
                        </li>
                    `).join('');
                } else {
                    rankingList.innerHTML = '<li style="text-align: center; list-style: none;">Nenhum dado disponível</li>';
                }
            } catch (error) {
                console.error('Erro ao carregar ranking:', error);
                document.getElementById('ranking-list').innerHTML = '<li style="text-align: center; list-style: none;">Erro ao carregar ranking</li>';
            }
        }

        // CRIAR GRÁFICO
        function createChart(data, labelKey) {
            const ctx = document.getElementById('energyChart').getContext('2d');
            
            if (energyChart) {
                energyChart.destroy();
            }

            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(138, 43, 226, 0.5)');
            gradient.addColorStop(1, 'rgba(138, 43, 226, 0.05)');

            energyChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.map(d => d[labelKey]),
                    datasets: [{
                        label: 'Energia (kWh)',
                        data: data.map(d => d.energia),
                        borderColor: '#8a2be2',
                        backgroundColor: gradient,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#8a2be2',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    interaction: {
                        intersect: false,
                        mode: 'index',
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(26, 26, 26, 0.95)',
                            titleColor: '#fff',
                            bodyColor: '#f2f0ef',
                            borderColor: '#8a2be2',
                            borderWidth: 1,
                            padding: 12,
                            displayColors: false,
                            callbacks: {
                                label: (context) => {
                                    const energia = context.parsed.y.toFixed(2);
                                    const index = context.dataIndex;
                                    const calorias = data[index].calorias;
                                    return [
                                        `Energia: ${energia} kWh`,
                                        `Calorias: ${calorias} kcal`
                                    ];
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: 'rgba(242, 240, 239, 0.7)',
                                callback: (value) => value.toFixed(2) + ' kWh'
                            },
                            grid: {
                                color: 'rgba(255, 255, 255, 0.05)',
                            }
                        },
                        x: {
                            ticks: {
                                color: 'rgba(242, 240, 239, 0.7)',
                            },
                            grid: {
                                color: 'rgba(255, 255, 255, 0.05)',
                            }
                        }
                    }
                }
            });
        }

        function mostrarErro() {
            document.getElementById('sequencia').textContent = '0';
            document.getElementById('energia-hoje').textContent = '0.00 kWh';
            document.getElementById('sessoes-hoje').textContent = '0';
        }

        // ALTERNÂNCIA DE ABAS
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                const period = btn.dataset.period;
                const chartTitle = document.getElementById('chart-title');
                
                if (period === 'hoje') {
                    createChart(dadosHoje, 'hora');
                    chartTitle.textContent = 'Detalhamento por Hora';
                } else {
                    createChart(dadosSemana, 'dia');
                    chartTitle.textContent = 'Detalhamento Semanal';
                }
            });
        });

        // ========================================
        // MENU MOBILE - HAMBÚRGUER (INICIALIZAÇÃO)
        // ========================================
        document.addEventListener('DOMContentLoaded', () => {
            const hamburger = document.getElementById('hamburger');
            const navMenu = document.getElementById('nav-menu');
            const body = document.body;

            if (!hamburger || !navMenu) {
                console.error('Elementos do menu não encontrados!');
                return;
            }

            // Toggle menu
            hamburger.addEventListener('click', (e) => {
                e.stopPropagation();
                const isActive = hamburger.classList.toggle('active');
                navMenu.classList.toggle('active');
                body.classList.toggle('menu-open');
                hamburger.setAttribute('aria-expanded', isActive);
            });

            // Fechar ao clicar em link
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', () => {
                    hamburger.classList.remove('active');
                    navMenu.classList.remove('active');
                    body.classList.remove('menu-open');
                    hamburger.setAttribute('aria-expanded', 'false');
                });
            });

            // Fechar ao clicar fora
            document.addEventListener('click', (e) => {
                const isClickInsideNav = navMenu.contains(e.target);
                const isClickOnHamburger = hamburger.contains(e.target);
                
                if (!isClickInsideNav && !isClickOnHamburger && navMenu.classList.contains('active')) {
                    hamburger.classList.remove('active');
                    navMenu.classList.remove('active');
                    body.classList.remove('menu-open');
                    hamburger.setAttribute('aria-expanded', 'false');
                }
            });

            // Fechar com ESC
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && navMenu.classList.contains('active')) {
                    hamburger.classList.remove('active');
                    navMenu.classList.remove('active');
                    body.classList.remove('menu-open');
                    hamburger.setAttribute('aria-expanded', 'false');
                }
            });

            // Scroll effect
            let lastScroll = 0;
            const header = document.querySelector('header');

            function handleScroll() {
                const currentScroll = window.pageYOffset;
                if (currentScroll > 50) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
                lastScroll = currentScroll;
            }

            let scrollTimeout;
            window.addEventListener('scroll', () => {
                if (scrollTimeout) {
                    window.cancelAnimationFrame(scrollTimeout);
                }
                scrollTimeout = window.requestAnimationFrame(handleScroll);
            }, { passive: true });

            // NAVEGAÇÃO POR SEÇÕES
            document.querySelectorAll('.nav-link[data-section]').forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    
                    // Fechar menu mobile
                    hamburger.classList.remove('active');
                    navMenu.classList.remove('active');
                    body.classList.remove('menu-open');
                    hamburger.setAttribute('aria-expanded', 'false');
                    
                    // Atualizar navegação
                    document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
                    link.classList.add('active');
                    
                    document.querySelectorAll('.content-section').forEach(s => s.classList.remove('active'));
                    
                    const sectionId = link.dataset.section + '-section';
                    const targetSection = document.getElementById(sectionId);
                    if (targetSection) {
                        targetSection.classList.add('active');
                        
                        // Carregar dados específicos
                        if (sectionId === 'historico-section') {
                            carregarHistorico();
                        } else if (sectionId === 'ranking-section') {
                            carregarRanking();
                        }
                    }
                    
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            });

            // CARREGAR DADOS INICIAIS
            carregarDados();
        });

        // Include footer
        async function includeHTML(id, file) {
            const el = document.getElementById(id);
            if (el) {
                const response = await fetch(file);
                const html = await response.text();
                el.innerHTML = html;
            }
        }
        includeHTML("footer", "footer.html");
    </script>
    <?php include 'theme-toggle.html'; ?>
    <script defer src="src/script/theme-toggle.js"></script>
</body>
</html>