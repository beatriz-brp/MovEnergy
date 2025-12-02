<?php include("protect_admin.php"); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>

  <link rel="stylesheet" href="src/styles/style.css">
  <link rel="stylesheet" href="src/styles/header.css">
  <link rel="stylesheet" href="src/styles/footer  .css">
  <link rel="stylesheet" href="src/styles/matricula.css">
  <link rel="stylesheet" href="src/styles/usuario.css">
  <link rel="icon" href="src/img/logo_energy.png" type="image/x-icon">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
  <div id="header"></div>

    <main id="dashboard-main">
        <section id="dashboard" class="dashboard-section">
            <div class="dashboard-header">
                <h1>Bem vindo ao Dashboard, 
        <?php echo $_SESSION["nome"]; ?>
        ! 
    </h1>
               <br> <h2>Seu Desempenho Hoje</h2>
            </div>
            
            <div class="dashboard-cards">
                <div class="card card-energy">
                    <h3>Energia Gerada Hoje</h3>
                    <p class="data-value" id="energia-hoje">0.00 kWh</p>
                    <small>Equivalente a 0.00 kg de CO2 evitado</small>
                </div>
                <div class="card card-calories">
                    <h3>Calorias Queimadas</h3>
                    <p class="data-value" id="calorias-hoje">0 kcal</p>
                </div>
                <div class="card card-discount">
                    <h3>Seu Desconto Mensal</h3>
                    <p class="data-value" id="desconto-mensal">0%</p>
                    <small>Com base na sua energia gerada</small>
                </div>
            </div>
<div class="container"> 
<!-- Header --> 
<div class="page-header"> 
<h1>Gestão de Matrículas</h1> 
<button class="btn btn-primary" onclick="abrirModal('new')"> 
<i class="fas fa-plus"></i> Nova Matrícula 
</button> 
</div> 
<!-- Dashboard Stats --> 
<div class="dashboard"> 
<div class="stat-card"> 
<div class="stat-icon active"> 
<i class="fas fa-check-circle"></i> 
</div> 
<div class="stat-info"> 
<h3>Matrículas Ativas</h3> 
<p id="activeCount">150</p> 
</div> 
</div> 
<div class="stat-card"> 
<div class="stat-icon expiring"> 
<i class="fas fa-clock"></i> 
</div> 
<div class="stat-info"> 
<h3>Vencendo em 30 dias</h3> 
<p id="expiringCount">12</p> 
</div> 
</div> 
<div class="stat-card"> 
<div class="stat-icon expired"> 
<i class="fas fa-exclamation-triangle"></i> 
</div> 
<div class="stat-info"> 
                    <h3>Vencidas</h3> 
                    <p id="expiredCount">5</p> 
                </div> 
            </div> 
        </div> 
 
        <!-- Main Content --> 
        <div class="container">
        <div class="filters">
          <div class="search-box">
            <input type="text" id="searchInput" placeholder="Buscar por CPF ou nome...">
            <i class="fas fa-search"></i>
          </div>
        </div>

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
              <tr><td colspan="4" style="text-align:center;color:#999;">Digite algo para buscar...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
 
    <!-- Modal Nova Matrícula --> 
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
                    <button type="button" class="btn btn-secondary" style="margin-top: 10px;" 
onclick="buscarCliente()"> 
                        <i class="fas fa-search"></i> Buscar Cliente 
                    </button> 
                </div> 
 
                <!-- Info Cliente (aparece após busca) --> 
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
                        <strong>
 ⭐
 Deseja aparecer no ranking?</strong><br> 
                        <small>Ao marcar esta opção, o sistema criará automaticamente as credenciais de acesso e 
enviará um convite por email para o cliente.</small> 
                    </label> 
                </div> 
 
                <div class="form-actions"> 
                    <button type="button" class="btn btn-secondary" onclick="closeModal()"> 
                        Cancelar 
                    </button> 
                    <button type="submit" class="btn btn-primary"> 
                        <i class="fas fa-check"></i> Cadastrar Matrícula 
                    </button> 
                </div> 
            </form> 
        </div> 
    </div> 
 
    <script src="src/script/matricula.js"></script> 
            <!-- <div class="dashboard-actions">
                <div class="action-card scan-qr">
                    <h3>Registrar Treino</h3>
                    <p>Use o QR Code do equipamento para começar.</p>
                    <button class="btn primary" id="scan-qr-btn">Escanear QR Code</button>
                    <div id="qr-result" style="display: none;">
                        <input type="text" id="gasto-calorico-input" placeholder="Informe as calorias do aparelho">
                        <button class="btn secondary" id="submit-calories-btn">Calcular Energia</button>
                    </div>
                </div>
            </div> -->
        </section>

        <hr>
<br><br><br><br><br><br>
       

        <hr>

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

      

       
    </main>
    
   <div id="footer"></div>
 
  <script defer src="src/script/header.js"></script>
 
  <script defer src="src/script/footer.js"></script>

   <script defer src="src/script/matricula.js"></script>
  <script>
    async function includeHTML(id, file) {
      const el = document.getElementById(id);
      const response = await fetch(file);
      const html = await response.text();
      el.innerHTML = html;
    }

    includeHTML("header", "header.html");
    includeHTML("footer", "footer.html");
  </script>
  <script>
  async function includeHTML(id, file) {
    const el = document.getElementById(id);
    const response = await fetch(file);
    el.innerHTML = await response.text();
    if (id === "header" && window.__initHeader) window.__initHeader();
  }
  includeHTML("header", "headerAdmin.html");
  includeHTML("footer", "footer.html");

  // ===============================
  // 🔍 BUSCA DE CLIENTES EM TEMPO REAL
  // ===============================
  const searchInput = document.getElementById('searchInput');
  const tableBody = document.getElementById('clientesTableBody');
  let timeout = null;

  searchInput.addEventListener('input', () => {
    clearTimeout(timeout);
    const termo = searchInput.value.trim();
    if (termo.length < 2) {
      tableBody.innerHTML = '<tr><td colspan="4" style="text-align:center;color:#999;">Digite pelo menos 2 caracteres...</td></tr>';
      return;
    }

    timeout = setTimeout(() => buscarClientes(termo), 400);
  });

  async function buscarClientes(termo) {
    tableBody.innerHTML = '<tr><td colspan="4" style="text-align:center;color:#aaa;">Buscando...</td></tr>';

    try {
      const response = await fetch('matricula_ajax.php?action=listar_clientes', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ termo })
      });
      const data = await response.json();

      if (data.success && data.clientes.length > 0) {
        tableBody.innerHTML = '';
        data.clientes.forEach(cli => {
          const tr = document.createElement('tr');
          tr.classList.add('clickable-row');
          tr.innerHTML = `
            <td>${cli.nm_cli}</td>
            <td>${cli.cpf_formatado}</td>
            <td>${cli.tel_formatado || '-'}</td>
            <td>${cli.mail_cli || '-'}</td>
          `;
          tr.addEventListener('click', () => {
            window.location.href = `buscarcliente.php?cod_cli=${cli.cod_cli}`;
          });
          tableBody.appendChild(tr);
        });
      } else {
        tableBody.innerHTML = '<tr><td colspan="4" style="text-align:center;color:#999;">Nenhum cliente encontrado.</td></tr>';
      }
    } catch (err) {
      console.error(err);
      tableBody.innerHTML = '<tr><td colspan="4" style="text-align:center;color:red;">Erro ao buscar clientes.</td></tr>';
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
        window.addEventListener('load', () => {
      carregarRanking();
  });
  </script>
</body>
</html>