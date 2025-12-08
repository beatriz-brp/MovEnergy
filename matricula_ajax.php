<?php
// Iniciar sessão se ainda não estiver iniciada
if (!isset($_SESSION)) {
    session_start();
}

// IMPORTANTE: Definir header ANTES de qualquer output
header('Content-Type: application/json; charset=utf-8');

// Verificar se é admin
if (!isset($_SESSION["id"]) || !isset($_SESSION["tipo"]) || $_SESSION["tipo"] !== "admin") {
    echo json_encode(['success' => false, 'message' => 'Acesso negado'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Conexão com o banco de dados
require_once 'conexao.php';

// CORREÇÃO: Usar $mysqli em vez de $conn
if (!isset($mysqli)) {
    echo json_encode(['success' => false, 'message' => 'Erro na conexão com banco de dados'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Pegar a ação
$action = $_GET['action'] ?? '';

if ($action === 'listar_clientes') {
    // Receber dados JSON
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    $termo = $data['termo'] ?? '';
    
    if (strlen($termo) < 2) {
        echo json_encode([
            'success' => false,
            'message' => 'Digite pelo menos 2 caracteres'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    try {
        // ✅ BUSCA MELHORADA: Prioriza nomes que começam com o termo
        $termoInicio = "{$termo}%";      // Para buscar no início
        $termoMeio = "%{$termo}%";       // Para buscar no meio
        $termoCpfLimpo = preg_replace('/[^0-9]/', '', $termo);
        $termoCpfBusca = "%{$termoCpfLimpo}%";
        
        // Query ordenada por relevância: primeiro os que começam com o termo
        $sql = "SELECT 
                    c.cod_cli,
                    c.nm_cli,
                    c.cpf_cli,
                    c.tel_cli,
                    c.mail_cli,
                    COUNT(m.nr_matricula) as total_matriculas,
                    CASE 
                        WHEN c.nm_cli LIKE ? THEN 1
                        WHEN c.nm_cli LIKE ? THEN 2
                        WHEN c.cpf_cli LIKE ? THEN 3
                        ELSE 4
                    END as relevancia
                FROM cliente c
                LEFT JOIN matricula m ON c.cod_cli = m.cod_cli
                WHERE c.nm_cli LIKE ? 
                   OR c.nm_cli LIKE ?
                   OR c.cpf_cli LIKE ?
                   OR REPLACE(REPLACE(REPLACE(c.cpf_cli, '.', ''), '-', ''), ' ', '') LIKE ?
                GROUP BY c.cod_cli, c.nm_cli, c.cpf_cli, c.tel_cli, c.mail_cli
                ORDER BY relevancia, c.nm_cli
                LIMIT 20";
        
        $stmt = $mysqli->prepare($sql);
        
        if (!$stmt) {
            throw new Exception('Erro ao preparar consulta: ' . $mysqli->error);
        }
        
        // Bind dos parâmetros (7 no total)
        $stmt->bind_param('sssssss', 
            $termoInicio,      // CASE WHEN - começa com
            $termoMeio,        // CASE WHEN - contém
            $termoCpfBusca,    // CASE WHEN - CPF
            $termoInicio,      // WHERE - começa com
            $termoMeio,        // WHERE - contém
            $termoCpfBusca,    // WHERE - CPF formatado
            $termoCpfBusca     // WHERE - CPF sem formatação
        );
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        $clientes = [];
        while ($row = $result->fetch_assoc()) {
            // Formatar CPF
            $cpf = $row['cpf_cli'];
            $cpf_formatado = '';
            if (strlen($cpf) === 11) {
                $cpf_formatado = substr($cpf, 0, 3) . '.' . 
                                substr($cpf, 3, 3) . '.' . 
                                substr($cpf, 6, 3) . '-' . 
                                substr($cpf, 9, 2);
            } else {
                $cpf_formatado = $cpf;
            }
            
            // Formatar telefone
            $tel = $row['tel_cli'];
            $tel_formatado = '';
            if (!empty($tel)) {
                $tel = preg_replace('/[^0-9]/', '', $tel);
                if (strlen($tel) === 11) {
                    $tel_formatado = '(' . substr($tel, 0, 2) . ') ' . 
                                    substr($tel, 2, 5) . '-' . 
                                    substr($tel, 7, 4);
                } else if (strlen($tel) === 10) {
                    $tel_formatado = '(' . substr($tel, 0, 2) . ') ' . 
                                    substr($tel, 2, 4) . '-' . 
                                    substr($tel, 6, 4);
                } else {
                    $tel_formatado = $tel;
                }
            }
            
            $clientes[] = [
                'cod_cli' => $row['cod_cli'],
                'nm_cli' => $row['nm_cli'],
                'cpf_cli' => $row['cpf_cli'],
                'cpf_formatado' => $cpf_formatado,
                'tel_cli' => $row['tel_cli'],
                'tel_formatado' => $tel_formatado,
                'mail_cli' => $row['mail_cli'],
                'total_matriculas' => (int)$row['total_matriculas']
            ];
        }
        
        // DEBUG INFO
        $response = [
            'success' => true,
            'clientes' => $clientes,
            'total' => count($clientes),
            'debug' => [
                'termo_original' => $termo,
                'termo_inicio' => $termoInicio,
                'termo_meio' => $termoMeio,
                'linhas_retornadas' => $result->num_rows
            ]
        ];
        
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        
        $stmt->close();
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => 'Erro ao buscar clientes: ' . $e->getMessage(),
            'debug' => [
                'erro_completo' => $e->getMessage(),
                'linha' => $e->getLine()
            ]
        ], JSON_UNESCAPED_UNICODE);
    }
    
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Ação inválida',
        'debug' => [
            'action_recebida' => $action,
            'get_params' => $_GET
        ]
    ], JSON_UNESCAPED_UNICODE);
}

$mysqli->close();
?>