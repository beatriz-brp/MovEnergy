<?php
$usuario = "root";
$senha = "root";
$database = "movenergy";
$host = "localhost";
$port = 3306;

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Erro na conexão: ' . $e->getMessage()]);
    exit;
}

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

// Função auxiliar para formatar CPF
function formatarCPF($cpf) {
    $cpf = preg_replace('/\D/', '', $cpf);
    if (strlen($cpf) == 11) {
        return substr($cpf, 0, 3) . '.' . substr($cpf, 3, 3) . '.' . substr($cpf, 6, 3) . '-' . substr($cpf, 9, 2);
    }
    return $cpf;
}

// Função auxiliar para formatar telefone
function formatarTelefone($tel) {
    $tel = preg_replace('/\D/', '', $tel);
    if (strlen($tel) == 11) {
        return '(' . substr($tel, 0, 2) . ') ' . substr($tel, 2, 5) . '-' . substr($tel, 7);
    } elseif (strlen($tel) == 10) {
        return '(' . substr($tel, 0, 2) . ') ' . substr($tel, 2, 4) . '-' . substr($tel, 6);
    }
    return $tel;
}

switch($action) {

    // =======================================================
    // 🔍 BUSCAR CLIENTE (usado no modal de matrícula)
    // Aceita CPF ou nome como termo de busca
    // =======================================================
    case 'buscar_cliente':
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $termo = trim($data['termo'] ?? '');
            
            if (empty($termo)) {
                echo json_encode(['success' => false, 'message' => 'Informe um termo de busca.']);
                exit;
            }

            // Remove formatação do termo (pontos, traços, etc)
            $termoLimpo = preg_replace('/\D/', '', $termo);

            // Verifica se é um CPF válido (11 dígitos)
            if (strlen($termoLimpo) == 11) {
                // Busca por CPF exato
                $sql = "SELECT cod_cli, nm_cli, cpf_cli, tel_cli, mail_cli 
                        FROM cliente 
                        WHERE cpf_cli = :cpf";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':cpf' => $termoLimpo]);
            } else {
                // Busca por nome (LIKE)
                $sql = "SELECT cod_cli, nm_cli, cpf_cli, tel_cli, mail_cli 
                        FROM cliente 
                        WHERE nm_cli LIKE :termo
                        ORDER BY nm_cli ASC
                        LIMIT 20";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':termo' => "%$termo%"]);
            }

            $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Formatar dados
            foreach ($clientes as &$c) {
                $c['cpf_formatado'] = formatarCPF($c['cpf_cli']);
                $c['tel_formatado'] = formatarTelefone($c['tel_cli'] ?? '');
            }

            echo json_encode([
                'success' => true, 
                'clientes' => $clientes,
                'total' => count($clientes)
            ]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erro ao buscar cliente: ' . $e->getMessage()]);
        }
        break;

    // =======================================================
    // 🔍 LISTAR CLIENTES (busca em tempo real na dashboard)
    // =======================================================
    case 'listar_clientes':
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $termo = trim($data['termo'] ?? '');
            
            if (strlen($termo) < 2) {
                echo json_encode(['success' => false, 'message' => 'Mínimo 2 caracteres']);
                exit;
            }

            // Remove formatação
            $termoLimpo = preg_replace('/\D/', '', $termo);

            // Busca por CPF OU nome
            $sql = "SELECT cod_cli, nm_cli, cpf_cli, tel_cli, mail_cli 
                    FROM cliente 
                    WHERE nm_cli LIKE :termo OR cpf_cli LIKE :cpf
                    ORDER BY nm_cli ASC
                    LIMIT 50";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':termo' => "%$termo%",
                ':cpf' => "%$termoLimpo%"
            ]);

            $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Formatar dados
            foreach ($clientes as &$c) {
                $c['cpf_formatado'] = formatarCPF($c['cpf_cli']);
                $c['tel_formatado'] = formatarTelefone($c['tel_cli'] ?? '');
            }

            echo json_encode(['success' => true, 'clientes' => $clientes]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erro ao listar clientes: ' . $e->getMessage()]);
        }
        break;

    // ========================================
    // 📋 LISTAR PLANOS
    // ========================================
    case 'listar_planos':
        try {
            $stmt = $pdo->query("
                SELECT id_plano, nm_plano, val_plano, vigencia_plano, desconto_max
                FROM plano 
                ORDER BY val_plano
            ");
            $planos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Renomear val_plano para vl_plano para manter compatibilidade com o JS
            foreach ($planos as &$plano) {
                $plano['vl_plano'] = $plano['val_plano'];
            }
            
            echo json_encode(['success' => true, 'planos' => $planos]);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erro ao listar planos: ' . $e->getMessage()]);
        }
        break;

    // ========================================
    // ✅ CADASTRAR MATRÍCULA
    // ========================================
    case 'cadastrar_matricula':
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $cod_cli = $data['cod_cli'] ?? null; 
            $id_plano = $data['id_plano'] ?? null;
            $dt_inicio = $data['dt_inicio'] ?? null;
            $vigencia = $data['vigencia'] ?? 'mensal';
            $aparece_ranking = ($data['aparece_ranking'] ?? false) ? 'S' : 'N';

            session_start();
            $cod_func = $_SESSION['cod_func'] ?? 1;

            if (!$cod_cli || !$id_plano || !$dt_inicio) {
                echo json_encode(['success' => false, 'message' => 'Campos obrigatórios não preenchidos.']);
                exit;
            }

            // Verificar se o plano existe
            $stmt = $pdo->prepare("SELECT id_plano FROM plano WHERE id_plano = :id_plano");
            $stmt->execute([':id_plano' => $id_plano]);
            $plano = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$plano) {
                echo json_encode(['success' => false, 'message' => 'Plano não encontrado!']);
                exit;
            }

            $dt_inicio_obj = new DateTime($dt_inicio);
            $dt_vencimento_obj = clone $dt_inicio_obj;

            // Calcular data de vencimento
            switch($vigencia) {
                case 'mensal': 
                    $dt_vencimento_obj->modify('+30 days'); 
                    break;
                case 'trimestral': 
                    $dt_vencimento_obj->modify('+90 days'); 
                    break;
                case 'semestral': 
                    $dt_vencimento_obj->modify('+180 days'); 
                    break;
                case 'anual': 
                    $dt_vencimento_obj->modify('+365 days'); 
                    break;
            }

            $dt_vencimento = $dt_vencimento_obj->format('Y-m-d');
            $dh_registro = date('Y-m-d H:i:s');

            // Inserir matrícula SEM vl_plano (pega do relacionamento com plano)
            $sql = "INSERT INTO matricula 
                    (cod_cli, cod_func, id_plano, dt_inicio, dt_vencimento, ie_ranking, dh_registro, status) 
                    VALUES 
                    (:cod_cli, :cod_func, :id_plano, :dt_inicio, :dt_vencimento, :ie_ranking, :dh_registro, 'A')";
            
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([
                ':cod_cli' => $cod_cli,
                ':cod_func' => $cod_func,
                ':id_plano' => $id_plano,
                ':dt_inicio' => $dt_inicio,
                ':dt_vencimento' => $dt_vencimento,
                ':ie_ranking' => $aparece_ranking,
                ':dh_registro' => $dh_registro
            ]);

            if ($result) {
                $nr_matricula = $pdo->lastInsertId();
                echo json_encode([
                    'success' => true, 
                    'message' => 'Matrícula cadastrada com sucesso!',
                    'nr_matricula' => $nr_matricula
                ]);
            } else {
                echo json_encode([
                    'success' => false, 
                    'message' => 'Erro ao cadastrar matrícula'
                ]);
            }
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erro ao cadastrar matrícula: ' . $e->getMessage()]);
        }
        break;

    // ========================================
    // 📊 LISTAR MATRÍCULAS
    // ========================================
    case 'listar_matriculas':
        try {
            $stmt = $pdo->query("
                SELECT 
                    m.nr_matricula, m.cod_cli, m.cod_func, m.id_plano,
                    m.dt_inicio, m.dt_vencimento, m.dh_registro,
                    m.status, m.ie_ranking,
                    c.nm_cli, c.cpf_cli, c.mail_cli,
                    p.nm_plano, p.val_plano,
                    f.nm_func
                FROM matricula m
                INNER JOIN cliente c ON m.cod_cli = c.cod_cli
                INNER JOIN plano p ON m.id_plano = p.id_plano
                LEFT JOIN funcionario f ON m.cod_func = f.cod_func
                WHERE m.status != 'I'
                ORDER BY m.dh_registro DESC
            ");
            $matriculas = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Processar cada matrícula
            foreach($matriculas as &$mat) {
                $mat['cpf_formatado'] = formatarCPF($mat['cpf_cli']);
                
                // Usar o valor do plano vinculado (renomear para compatibilidade)
                $mat['vl_plano'] = $mat['val_plano'];
                $mat['plano_valor'] = $mat['val_plano'];
                
                // Calcular status baseado na data de vencimento
                $hoje = new DateTime();
                $vencimento = new DateTime($mat['dt_vencimento']);
                $diff = $hoje->diff($vencimento);
                
                if ($vencimento < $hoje) {
                    $mat['status'] = 'E'; // Expirada
                } elseif ($diff->days <= 30) {
                    $mat['status'] = 'V'; // Vencendo
                } else {
                    $mat['status'] = 'A'; // Ativa
                }
            }

            echo json_encode(['success' => true, 'matriculas' => $matriculas]);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erro ao listar matrículas: ' . $e->getMessage()]);
        }
        break;

    // ========================================
    // 📈 ESTATÍSTICAS
    // ========================================
    case 'estatisticas':
        try {
            $hoje = date('Y-m-d');
            $daqui30 = date('Y-m-d', strtotime('+30 days'));

            $ativas = $pdo->query("
                SELECT COUNT(*) 
                FROM matricula 
                WHERE dt_vencimento > '$hoje' AND status != 'I'
            ")->fetchColumn();

            $vencendo = $pdo->query("
                SELECT COUNT(*) 
                FROM matricula 
                WHERE dt_vencimento BETWEEN '$hoje' AND '$daqui30' AND status != 'I'
            ")->fetchColumn();

            $vencidas = $pdo->query("
                SELECT COUNT(*) 
                FROM matricula 
                WHERE dt_vencimento < '$hoje' AND status != 'I'
            ")->fetchColumn();

            echo json_encode([
                'success' => true, 
                'ativas' => $ativas, 
                'vencendo' => $vencendo, 
                'vencidas' => $vencidas
            ]);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erro ao buscar estatísticas: ' . $e->getMessage()]);
        }
        break;

    // ========================================
    // ❌ INATIVAR MATRÍCULA
    // ========================================
    case 'inativar_matricula':
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $data['nr_matricula'] ?? null;
            
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'ID não informado']);
                exit;
            }

            $stmt = $pdo->prepare("UPDATE matricula SET status = 'I' WHERE nr_matricula = :id");
            $stmt->execute([':id' => $id]);
            
            echo json_encode(['success' => true, 'message' => 'Matrícula inativada com sucesso!']);
        } catch(PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erro ao inativar matrícula: ' . $e->getMessage()]);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Ação não reconhecida: ' . $action]);
        break;
}
?>