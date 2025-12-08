<?php include("protect_admin.php"); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  
  <!-- CSS -->
  <link rel="stylesheet" href="src/styles/style.css">
  <link rel="stylesheet" href="src/styles/header.css">
  <link rel="stylesheet" href="src/styles/footer.css">
  <link rel="stylesheet" href="src/styles/matricula.css">
  <link rel="stylesheet" href="src/styles/usuario.css">
  <link rel="stylesheet" href="src/styles/dashboard_energia.css">
  
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
  
  <!-- Fonte + Favicon -->
  <link rel="icon" href="src/img/logo_energy.png" type="image/x-icon">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
  <!-- HEADER INLINE COM MENU HAMBÚRGUER -->
  <header role="banner">
    <div class="header-container">
      <!-- Logo -->
      <div class="logoMov" onclick="location.href='dashboard_admin.php'" role="button" tabindex="0">
        <div class="logo" aria-hidden="true">
          <i class="fa-solid fa-bolt logo-icon"></i>
        </div>
        <span class="logo-text">Mov<span class="logo-highlight">Energy</span></span>
      </div>
      
      <!-- Navegação -->
      <nav class="nav" id="nav-menu" role="navigation" aria-label="Navegação principal">
        <ul class="nav-links">
          <li><a href="#dashboard" class="nav-link active" data-section="dashboard">
            <i class="fas fa-chart-line nav-icon"></i>
            <span>Dashboard</span>
          </a></li>
          <li><a href="#matriculas" class="nav-link" data-section="matriculas">
            <i class="fas fa-users-cog nav-icon"></i>
            <span>Matrículas</span>
          </a></li>
          <li><a href="#ranking" class="nav-link" data-section="ranking">
            <i class="fas fa-trophy nav-icon"></i>
            <span>Ranking</span>
          </a></li>
          <li><a href="formcliente.php" class="nav-link">
            <i class="fas fa-plus nav-icon"></i>
            <span>Cadastrar Novo</span>
          </a></li>
        </ul>
        
        <a href="logout.php" class="btn-login">
          <i class="fas fa-sign-out-alt"></i>
          <span>Sair</span>
        </a>
      </nav>
      
      <!-- Botão Hambúrguer -->
      <button class="hamburger" id="hamburger" aria-label="Toggle menu" aria-expanded="false" aria-controls="nav-menu">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </header>
  
  <main id="dashboard-main">
    
    <!-- ========================================
         SEÇÃO: DASHBOARD (ATIVA POR PADRÃO)
         ======================================== -->
    <section id="dashboard-section" class="content-section active">
      <div class="welcome-section">
        <h1>Bem-vindo ao Dashboard, <?php echo $_SESSION["nome"]; ?>!</h1>
        <p class="subtitle">Dados que Impulsionam Sustentabilidade!</p>
      </div>

      <div class="stats-section">
        <div class="dashboard-cards">
          <div class="card card-energy">
            <div class="card-icon">
              <i class="fas fa-bolt"></i>
            </div>
            <h3>Energia Gerada Hoje</h3>
            <p class="data-value" id="energia-hoje">0.00 kWh</p>
            <small>Equivalente a 0.00 kg de CO₂ evitado</small>
          </div>

          <div class="card card-active">
            <div class="card-icon active">
              <i class="fas fa-check-circle"></i>
            </div>
            <h3>Matrículas Ativas</h3>
            <p class="data-value" id="activeCount">150</p>
            <small>Clientes ativos no sistema</small>
          </div>

          <div class="card card-expiring">
            <div class="card-icon expiring">
              <i class="fas fa-clock"></i>
            </div>
            <h3>Vencendo em 30 dias</h3>
            <p class="data-value" id="expiringCount">12</p>
            <small>Requerem atenção em breve</small>
          </div>

          <div class="card card-expired">
            <div class="card-icon expired">
              <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h3>Matrículas Vencidas</h3>
            <p class="data-value" id="expiredCount">5</p>
            <small>Necessitam renovação urgente</small>
          </div>
        </div>
      </div>
    </section>

    <!-- ========================================
         SEÇÃO: GESTÃO DE MATRÍCULAS
         ======================================== -->
    <section id="matriculas-section" class="content-section">
      <div class="management-section">
        <div class="section-header">
          <div>
            <h2><i class="fas fa-users-cog"></i> Gestão de Matrículas</h2>
            <p class="section-description">Consulte e gerencie as matrículas dos clientes</p>
          </div>
          <button class="btn btn-primary" onclick="abrirModal('new')">
            <i class="fas fa-plus"></i> Nova Matrícula
          </button>
        </div>

        <!-- Filtros e Busca -->
        <div class="filters">
          <div class="search-box">
            <input type="text" id="searchInput" placeholder="Buscar por CPF ou nome...">
            <i class="fas fa-search"></i>
          </div>
        </div>

        <!-- Tabela de Clientes -->
        <div class="table-container">
          <table>
            <thead>
              <tr>
                <th>Cliente</th>
                <th>CPF</th>
                <th>Telefone</th>
                <th>Email</th>
              </tr>
            </thead>
            <tbody id="clientesTableBody">
              <tr>
                <td colspan="4" style="text-align:center;color:#999;">
                  Digite algo para buscar...
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- ========================================
         SEÇÃO: RANKING
         ======================================== -->
    <section id="ranking-section" class="content-section">
      <div class="ranking-section">
        <div class="section-header centered">
          <h2><i class="fas fa-trophy"></i> Ranking da Academia</h2>
          <p class="section-description">Usuários que mais geraram energia neste mês</p>
        </div>
        
        <div class="ranking-container">
          <ol class="ranking-list" id="ranking-list">
            <li style="text-align: center; list-style: none;">
              <i class="fas fa-spinner fa-spin"></i> Carregando...
            </li>
          </ol>
        </div>
      </div>
    </section>

  </main>

  <!-- ========================================
       MODAL: NOVA MATRÍCULA
       ======================================== -->
  <div class="modal" id="matriculaModal">
    <div class="modal-content">
      <button class="modal-close" onclick="fecharModal()">
        <i class="fas fa-times"></i>
      </button>
      <h2><i class="fas fa-user-plus"></i> Nova Matrícula</h2>
      
      <form id="matriculaForm">
        <!-- Buscar Cliente -->
        <div class="form-group">
          <label for="cpfBusca">CPF do Cliente</label>
          <input type="text" id="cpfBusca" placeholder="000.000.000-00" required>
          <button type="button" class="btn btn-secondary" style="margin-top: 10px;" onclick="buscarCliente()">
            <i class="fas fa-search"></i> Buscar Cliente
          </button>
        </div>

        <!-- Info Cliente -->
        <div class="client-info" id="clientInfo" style="display: none;">
          <p><strong>Nome:</strong> <span id="clientName">-</span></p>
          <p><strong>Email:</strong> <span id="clientEmail">-</span></p>
          <p><strong>Telefone:</strong> <span id="clientPhone">-</span></p>
        </div>

        <!-- Dados da Matrícula -->
        <div class="form-group">
          <label for="numeroMatricula">Número da Matrícula</label>
          <input type="text" id="numeroMatricula" value="#002001" disabled>
        </div>

        <div class="form-group">
          <label for="dataInicio">Data de Início</label>
          <input type="date" id="dataInicio" required>
        </div>

        <!-- Planos -->
        <label style="display: block; margin-bottom: 10px; color: white; font-weight: 500;">
          Selecione o Plano
        </label>
        <div class="plan-options">
          <div class="plan-card" onclick="selectPlan(1)" data-id-plano="1">
            <h4>Plano Light</h4>
            <p>R$ 150,00</p>
          </div>
          <div class="plan-card" onclick="selectPlan(2)" data-id-plano="2">
            <h4>Plano Médium</h4>
            <p>R$ 250,00</p>
          </div>
          <div class="plan-card selected" onclick="selectPlan(3)" data-id-plano="3">
            <h4>Plano Premium</h4>
            <p>R$ 350,00</p>
          </div>
        </div>

        <!-- Vigência -->
        <div class="form-group">
          <label for="vigencia">Vigência</label>
          <select id="vigencia" required onchange="calcularVencimento()">
            <option value="mensal">Mensal (30 dias)</option>
            <option value="trimestral">Trimestral (90 dias)</option>
            <option value="semestral">Semestral (180 dias)</option>
            <option value="anual">Anual (365 dias)</option>
          </select>
        </div>

        <div class="form-group">
          <label for="dataVencimento">Data de Vencimento</label>
          <input type="date" id="dataVencimento" disabled>
        </div>

        <div class="checkbox-wrapper">
          <input type="checkbox" id="apareceRanking" checked>
          <label for="apareceRanking">
            <strong>⭐ Deseja aparecer no ranking?</strong><br>
            <small>Ao marcar esta opção, o sistema criará automaticamente as credenciais de acesso e enviará um convite por email para o cliente.</small>
          </label>
        </div>

        <div class="form-actions">
          <button type="button" class="btn btn-secondary" onclick="fecharModal()">
            Cancelar
          </button>
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-check"></i> Cadastrar Matrícula
          </button>
        </div>
      </form>
    </div>
  </div>

  <div id="footer"></div>

  <!-- Scripts -->
  <script defer src="src/script/footer.js"></script>
  <script defer src="src/script/matricula.js"></script>
  <script defer src="src/script/dashboard_energia.js"></script>
  
  <script>
    async function includeHTML(id, file) {
      const el = document.getElementById(id);
      const response = await fetch(file);
      el.innerHTML = await response.text();
    }
    
    includeHTML("footer", "footer.html");

    // ========================================
    // MENU MOBILE - HAMBÚRGUER
    // ========================================
    const hamburger = document.getElementById('hamburger');
    const navMenu = document.getElementById('nav-menu');
    const body = document.body;

    hamburger.addEventListener('click', () => {
      const isActive = hamburger.classList.toggle('active');
      navMenu.classList.toggle('active');
      body.classList.toggle('menu-open');
      hamburger.setAttribute('aria-expanded', isActive);
    });

    // Fechar menu ao clicar em link
    document.querySelectorAll('.nav-link').forEach(link => {
      link.addEventListener('click', () => {
        hamburger.classList.remove('active');
        navMenu.classList.remove('active');
        body.classList.remove('menu-open');
        hamburger.setAttribute('aria-expanded', 'false');
      });
    });

    // Fechar menu ao clicar fora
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

    // Fechar menu com ESC
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && navMenu.classList.contains('active')) {
        hamburger.classList.remove('active');
        navMenu.classList.remove('active');
        body.classList.remove('menu-open');
        hamburger.setAttribute('aria-expanded', 'false');
      }
    });

    // Scroll effect no header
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

    // Marcar link ativo
    const currentPage = window.location.pathname.split('/').pop() || 'dashboard_admin.php';
    document.querySelectorAll('.nav-link').forEach(link => {
      const linkHref = link.getAttribute('href');
      if (linkHref === currentPage || linkHref === '#dashboard') {
        link.classList.add('active');
      }
    });

    // ========================================
    // NAVEGAÇÃO POR SEÇÕES
    // ========================================
    document.querySelectorAll('.nav-link[data-section]').forEach(link => {
      link.addEventListener('click', (e) => {
        e.preventDefault();
        
        // Atualizar links ativos
        document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
        link.classList.add('active');
        
        // Mostrar seção correspondente
        document.querySelectorAll('.content-section').forEach(s => s.classList.remove('active'));
        
        const sectionId = link.dataset.section + '-section';
        const targetSection = document.getElementById(sectionId);
        if (targetSection) {
          targetSection.classList.add('active');
          
          // Carregar dados específicos da seção
          if (sectionId === 'ranking-section') {
            carregarRanking();
          }
        }
        
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    });

    // ========================================
// BUSCA DE CLIENTES COM DEBUG
// ========================================
const searchInput = document.getElementById('searchInput');
const tableBody = document.getElementById('clientesTableBody');
let timeoutBusca = null;

if (searchInput && tableBody) {
    
    searchInput.addEventListener('input', () => {
        clearTimeout(timeoutBusca);
        const termo = searchInput.value.trim();
        
        if (termo.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="4" style="text-align:center;color:#999;padding:20px;">
                        <i class="fas fa-search"></i> Digite algo para buscar...
                    </td>
                </tr>`;
            return;
        }
        
        if (termo.length < 2) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="4" style="text-align:center;color:#fbbf24;padding:20px;">
                        <i class="fas fa-info-circle"></i> Digite pelo menos 2 caracteres...
                    </td>
                </tr>`;
            return;
        }
        
        timeoutBusca = setTimeout(() => buscarClientes(termo), 400);
    });
    
    searchInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(timeoutBusca);
            const termo = searchInput.value.trim();
            if (termo.length >= 2) {
                buscarClientes(termo);
            }
        }
    });
}

async function buscarClientes(termo) {
    console.log('🔎 Iniciando busca por:', termo);
    
    tableBody.innerHTML = `
        <tr>
            <td colspan="4" style="text-align:center;color:#aaa;padding:20px;">
                <i class="fas fa-spinner fa-spin"></i> Buscando clientes...
            </td>
        </tr>`;
    
    try {
        const url = 'matricula_ajax.php?action=listar_clientes';
        console.log('📡 URL:', url);
        console.log('📤 Enviando:', { termo });
        
        const response = await fetch(url, {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ termo })
        });
        
        console.log('📥 Response status:', response.status);
        console.log('📥 Response headers:', [...response.headers.entries()]);
        
        const text = await response.text();
        console.log('📄 Response text:', text);
        
        let data;
        try {
            data = JSON.parse(text);
        } catch (parseError) {
            console.error('❌ Erro ao fazer parse do JSON:', parseError);
            console.error('📄 Texto recebido:', text);
            throw new Error('Resposta inválida do servidor');
        }
        
        console.log('📊 Dados parseados:', data);
        
        // Mostrar debug se disponível
        if (data.debug) {
            console.log('🐛 Debug Info:', data.debug);
        }
        
        if (data.success && data.clientes && data.clientes.length > 0) {
            console.log('✅ Encontrados', data.clientes.length, 'clientes');
            
            tableBody.innerHTML = '';
            
            data.clientes.forEach(cli => {
                console.log('👤 Cliente:', cli.nm_cli);
                
                const tr = document.createElement('tr');
                tr.classList.add('clickable-row');
                tr.style.cursor = 'pointer';
                tr.style.transition = 'all 0.3s ease';
                
                tr.innerHTML = `
                    <td>
                        <strong>${cli.nm_cli}</strong>
                        ${cli.total_matriculas > 0 ? 
                            `<br><small style="color: #4ade80;">
                                <i class="fas fa-check-circle"></i> 
                                ${cli.total_matriculas} matrícula(s)
                            </small>` : 
                            `<br><small style="color: #fbbf24;">
                                <i class="fas fa-exclamation-circle"></i> 
                                Sem matrícula
                            </small>`
                        }
                    </td>
                    <td>${cli.cpf_formatado}</td>
                    <td>${cli.tel_formatado || '-'}</td>
                    <td>${cli.mail_cli || '-'}</td>
                `;
                
                tr.addEventListener('mouseenter', () => {
                    tr.style.backgroundColor = 'rgba(139, 92, 246, 0.1)';
                });
                
                tr.addEventListener('mouseleave', () => {
                    tr.style.backgroundColor = '';
                });
                
                tr.addEventListener('click', () => {
                    console.log('🖱️ Cliente selecionado:', cli.cod_cli);
                    window.location.href = `buscarcliente.php?cod_cli=${cli.cod_cli}`;
                });
                
                tableBody.appendChild(tr);
            });
            
        } else {
            console.log('⚠️ Nenhum cliente encontrado');
            
            tableBody.innerHTML = `
                <tr>
                    <td colspan="4" style="text-align:center;color:#999;padding:20px;">
                        <i class="fas fa-user-slash"></i><br><br>
                        Nenhum cliente encontrado com "<strong>${termo}</strong>"
                        <br><small>Tente buscar por nome ou CPF</small>
                        ${data.debug ? `<br><br><small style="color:#666;">Debug: ${JSON.stringify(data.debug)}</small>` : ''}
                    </td>
                </tr>`;
        }
        
    } catch (err) {
        console.error('❌ Erro completo:', err);
        console.error('❌ Stack:', err.stack);
        
        tableBody.innerHTML = `
            <tr>
                <td colspan="4" style="text-align:center;color:red;padding:20px;">
                    <i class="fas fa-exclamation-triangle"></i><br><br>
                    Erro ao buscar clientes
                    <br><small>${err.message}</small>
                    <br><br><small style="color:#666;">Verifique o Console (F12) para mais detalhes</small>
                </td>
            </tr>`;
    }
}

    // ========================================
    // CARREGAR RANKING
    // ========================================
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
            </li>`).join('');
        } else {
          rankingList.innerHTML = '<li style="text-align: center; list-style: none;">Nenhum dado disponível</li>';
        }
      } catch (error) {
        console.error('Erro ao carregar ranking:', error);
        rankingList.innerHTML = '<li style="text-align: center; list-style: none;">Erro ao carregar ranking</li>';
      }
    }

    // Carregar dados ao iniciar
    window.addEventListener('load', () => {
      carregarRanking();
    });
  </script>
  
  <?php include 'theme-toggle.html'; ?>
  <script defer src="src/script/theme-toggle.js"></script>
</body>
</html>