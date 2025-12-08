<?php
// 1. INICIAR SESSÃO
if (!isset($_SESSION)) {
    session_start();
}
include_once("conexao.php");

// ============================================
// PROCESSAR SALVAMENTO VIA AJAX (JSON)
// ============================================
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
    header('Content-Type: application/json');
    
    // Receber dados JSON
    $dados = json_decode(file_get_contents('php://input'), true);
    
    if(!$dados) {
        echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
        exit;
    }
    
    // Extrair dados
    $nr_patrimonio = intval($dados['nr_patrimonio'] ?? 0);
    $nr_matricula = intval($dados['nr_matricula'] ?? 0);
    $dh_inicio = $dados['dh_inicio'] ?? null;
    $dh_fim = $dados['dh_fim'] ?? null;
    $energia_gerada = floatval($dados['energia_gerada'] ?? 0);
    $cal = floatval($dados['cal'] ?? 0);
    $eMecanica = floatval($dados['eMecanica'] ?? 0);
    $pontos = intval($dados['pontos'] ?? 0);
    $pdesconto = floatval($dados['pdesconto'] ?? 0);
    
    // Validações
    $erros = [];
    
    if($nr_patrimonio <= 0) {
        $erros[] = 'Número de patrimônio inválido';
    }
    
    if($nr_matricula <= 0) {
        $erros[] = 'Número de matrícula inválido';
    }
    
    if(!$dh_inicio || !$dh_fim) {
        $erros[] = 'Datas de início e fim são obrigatórias';
    }
    
    if($energia_gerada <= 0) {
        $erros[] = 'Energia gerada deve ser maior que zero';
    }
    
    if($cal <= 0) {
        $erros[] = 'Calorias devem ser maiores que zero';
    }
    
    if(count($erros) > 0) {
        echo json_encode([
            'success' => false, 
            'message' => 'Erros de validação',
            'errors' => $erros
        ]);
        exit;
    }
    
    // ============================================
    // VALIDAÇÕES REMOVIDAS TEMPORARIAMENTE
    // (apenas equipamento)
    // ============================================
    
    // Verificar se a matrícula existe na tabela matricula
    $stmt = $mysqli->prepare("SELECT nr_matricula FROM matricula WHERE nr_matricula = ?");
    $stmt->bind_param("i", $nr_matricula);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows == 0) {
        echo json_encode([
            'success' => false, 
            'message' => 'Matrícula não encontrada. Entre em contato com a academia.',
            'debug' => [
                'nr_matricula' => $nr_matricula
            ]
        ]);
        exit;
    }
    $stmt->close();
    
    // Inserir registro de energia
    $stmt = $mysqli->prepare("
        INSERT INTO energia 
        (nr_patrimonio, nr_matricula, dh_inicio, dh_fim, energia_gerada, cal, eMecanica, pontos, pdesconto) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->bind_param(
        "iissdddid", 
        $nr_patrimonio, 
        $nr_matricula, 
        $dh_inicio, 
        $dh_fim, 
        $energia_gerada, 
        $cal, 
        $eMecanica, 
        $pontos, 
        $pdesconto
    );
    
    if($stmt->execute()) {
        $id_energia = $stmt->insert_id;
        
        echo json_encode([
            'success' => true,
            'message' => 'Treino registrado com sucesso!',
            'id_energia' => $id_energia,
            'data' => [
                'energia_gerada' => $energia_gerada,
                'pontos' => $pontos,
                'desconto' => $pdesconto
            ]
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Erro ao salvar: ' . $stmt->error
        ]);
    }
    
    $stmt->close();
    $mysqli->close();
    exit;
}

// ============================================
// VERIFICAR SE ESTÁ LOGADO (APENAS CLIENTES)
// ============================================
if(!isset($_SESSION['id']) || !isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'cliente') {
    header("Location: login.php");
    exit;
}

// Pegar dados da sessão do cliente
$cod_cli = $_SESSION['id'];
$nm_cli = $_SESSION['nome'] ?? 'Usuário';

// BUSCAR O NÚMERO DA MATRÍCULA DO CLIENTE NA TABELA MATRICULA
$sql_matricula = "SELECT nr_matricula FROM matricula WHERE cod_cli = ? AND status = 'A'";
$stmt = $mysqli->prepare($sql_matricula);

if(!$stmt) {
    die("Erro na query de busca de matrícula: " . $mysqli->error);
}

$stmt->bind_param("i", $cod_cli);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0) {
    $matricula_data = $result->fetch_assoc();
    $nr_matricula_cliente = $matricula_data['nr_matricula'];
} else {
    // Cliente não tem matrícula ativa
    echo "<script>alert('Erro: Você não possui uma matrícula ativa. Entre em contato com a academia.'); window.location.href='dashboard_cliente.php';</script>";
    exit;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="src/styles/timer.css">
    <link rel="stylesheet" href="src/styles/header.css">
    <link rel="stylesheet" href="src/styles/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="src/styles/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="src/img/logo_energy.png" type="image/x-icon">
    <title>Timer MovEnergy</title>
</head>
<body>
    
    <!-- Header -->
    <div id="header"></div>
    
    <!-- CONTAINER PRINCIPAL -->
    <div class="container">
        
        <!-- SEÇÃO: CRONÔMETRO -->
        <section id="cronometro-section">
            <div class="section-card">
                <h2 class="section-title">⏱️ Cronômetro</h2>
                
                <div id="timer">00:00:00</div>
                
                <div id="actions">
                    <button id="power" action="start" title="Iniciar/Pausar">
                        <i class="fa-solid fa-play"></i>
                    </button>
                    <button id="mark" title="Marcar tempo">
                        <i class="fa-solid fa-flag"></i>
                    </button>
                </div>
                
                <div id="marks-list"></div>
            </div>
        </section>

        <!-- SEÇÃO: FORMULÁRIO -->
        <section id="formulario-section">
            <div class="section-card">
                <h2 class="section-title">📋 Registro de Uso</h2>
                
                <!-- Cliente automático da sessão - BADGE MODERNO -->
                <div class="user-badge">
                    <div class="user-avatar">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div class="user-info">
                        <div class="user-name"><?= htmlspecialchars($nm_cli) ?></div>
                        <div class="user-matricula">Matrícula: <?= $nr_matricula_cliente ?></div>
                    </div>
                </div>
                <input type="hidden" id="cliente" value="<?= $nr_matricula_cliente ?>">
               
                <!-- Equipamento -->
                <div class="input-group">
                    <label class="input-label" for="equipamento">
                        <i class="fa-solid fa-bicycle"></i>
                        <span>ID do Equipamento</span>
                    </label>
                    <input type="text" id="equipamento" class="modern-input" placeholder="Digite o ID" autocomplete="off">
                </div>
                
                <!-- Tipo de Equipamento -->
                <div class="input-group">
                    <label class="input-label" for="tipo-equipamento">
                        <i class="fa-solid fa-gears"></i>
                        <span>Tipo de Equipamento</span>
                    </label>
                    <select id="tipo-equipamento" class="modern-select">
                        <option value="bike">🚴 Bicicleta Ergométrica (70% eficiência)</option>
                        <option value="eliptico">🏃 Elíptico (65% eficiência)</option>
                    </select>
                </div>
               
                <!-- Calorias -->
                <div class="input-group">
                    <label class="input-label" for="calorias">
                        <i class="fa-solid fa-fire"></i>
                        <span>Calorias gastas (kcal)</span>
                    </label>
                    <input type="number" id="calorias" class="modern-input" placeholder="220" min="1" max="2000" step="1" autocomplete="off">
                </div>
                
                <!-- Info Box -->
                <div class="info-box">
                    <div class="info-box-title">
                        <i class="fa-solid fa-circle-info"></i>
                        <strong>DICAS IMPORTANTES</strong>
                    </div>
                    <div class="info-box-content">
                        • Tempo mínimo: <strong>3 minutos</strong><br>
                        • Atividade média: 30-60 min<br>
                        • Atividade intensa: 60+ min<br>
                        • Calorias típicas: 150-450 kcal
                    </div>
                </div>
               
                <!-- Botão -->
                <button id="calcular" class="btn-calculate">
                    <i class="fa-solid fa-calculator"></i>
                    <span>Calcular Energia</span>
                </button>
            </div>
        </section>

        <!-- SEÇÃO: RESULTADOS (Inicialmente oculta) -->
        <section id="resultados-section" style="display: none;">
            <div class="section-card">
                <h2 class="section-title">📊 Resultados do Treino</h2>
                
                <!-- Sub-navegação de resultados -->
                <div class="sub-tabs-navigation">
                    <button class="sub-tab-btn active" data-subtab="resumo">
                        <i class="fa-solid fa-clipboard-list"></i> Resumo
                    </button>
                    <button class="sub-tab-btn" data-subtab="equivalencias">
                        <i class="fa-solid fa-lightbulb"></i> Equivalências
                    </button>
                    <button class="sub-tab-btn" data-subtab="descontos">
                        <i class="fa-solid fa-percent"></i> Descontos
                    </button>
                </div>

                <!-- RESUMO -->
                <div id="resultado-resumo" class="sub-tab-content active"></div>

                <!-- EQUIVALÊNCIAS -->
                <div id="resultado-equivalencias" class="sub-tab-content"></div>

                <!-- DESCONTOS -->
                <div id="resultado-descontos" class="sub-tab-content"></div>
            </div>
        </section>

    </div>

    <!-- Footer -->
    <div id="footer"></div>

    <script>
        async function includeHTML(id, file) {
            const el = document.getElementById(id);
            const response = await fetch(file);
            const html = await response.text();
            el.innerHTML = html;
        }

        includeHTML("header", "headerUsuario.html");


</script>
    <!-- SCRIPTS -->
    <script src="src/script/timer.js"></script>
    <script>
        // Pega os parâmetros da URL (apenas para equipamento agora)
        const params = new URLSearchParams(window.location.search);
        const equipamento = params.get("equipamento");
        const tipo = params.get("tipo");

        if (equipamento) document.getElementById("equipamento").value = equipamento;
        if (tipo) document.getElementById("tipo-equipamento").value = tipo;

        // ========== SISTEMA DE SUB-ABAS (RESULTADOS) ==========
        const subTabButtons = document.querySelectorAll('.sub-tab-btn');
        const subTabContents = document.querySelectorAll('.sub-tab-content');

        subTabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const targetSubTab = button.getAttribute('data-subtab');
                
                // Remove active de todos
                subTabButtons.forEach(btn => btn.classList.remove('active'));
                subTabContents.forEach(content => content.classList.remove('active'));
                
                // Adiciona active no clicado
                button.classList.add('active');
                document.getElementById(`resultado-${targetSubTab}`).classList.add('active');
            });
        });
    </script>
    <?php include 'theme-toggle.html'; ?>
    <script defer src="src/script/theme-toggle.js"></script>

        <!-- FOOTER -->
    <div class="footer-bottom">
      <div class="footer-bottom-content">
        <p class="copyright">
          <i class="fa-regular fa-copyright"></i> 2025 MovEnergy. Todos os direitos reservados.
        </p>
        <div class="footer-bottom-links">
          <a href="">Privacidade</a>
          <span class="separator">•</span>
          <a href="">Termos de Uso</a>
        </div>
      </div>
    </div>
    
</body>
</html>