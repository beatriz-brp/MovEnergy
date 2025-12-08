<?php
// get_energia_hoje.php
// Retorna a soma total de energia gerada no dia por todos os clientes

// Iniciar sessão se ainda não estiver iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');

// Verificar se é admin
if (!isset($_SESSION["id"]) || !isset($_SESSION["tipo"]) || $_SESSION["tipo"] !== "admin") {
    echo json_encode([
        'success' => false, 
        'message' => 'Acesso negado - Apenas administradores'
    ]);
    exit;
}

// Definir timezone para o Brasil
date_default_timezone_set('America/Sao_Paulo');

// Conexão com o banco de dados
require_once 'conexao.php'; // $conn (MySQLi)

try {
    // Data de hoje no Brasil (apenas a data, sem hora)
    $dataHoje = date('Y-m-d');
    
    // Query otimizada para somar a energia gerada hoje
    $sql = "SELECT 
                COALESCE(SUM(energia_gerada), 0) as total_energia,
                COALESCE(SUM(pontos), 0) as total_pontos,
                COALESCE(SUM(cal), 0) as total_calorias,
                COUNT(DISTINCT nr_matricula) as total_clientes,
                COUNT(*) as total_treinos,
                MIN(dh_inicio) as primeiro_treino,
                MAX(dh_fim) as ultimo_treino
            FROM energia 
            WHERE DATE(dh_inicio) = ?
            AND energia_gerada IS NOT NULL";
    
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception('Erro ao preparar query: ' . $conn->error);
    }
    
    $stmt->bind_param('s', $dataHoje);
    $stmt->execute();
    $result = $stmt->get_result();
    $dados = $result->fetch_assoc();
    
    // Calcular CO2 evitado (aproximadamente 0.5 kg de CO2 por kWh)
    $co2Evitado = $dados['total_energia'] * 0.5;
    
    // Formatação brasileira
    $energiaFormatada = number_format($dados['total_energia'], 2, ',', '.');
    $co2Formatado = number_format($co2Evitado, 2, ',', '.');
    $caloriasFormatadas = number_format($dados['total_calorias'], 0, ',', '.');
    
    echo json_encode([
        'success' => true,
        'energia_total' => floatval($dados['total_energia']),
        'energia_formatada' => $energiaFormatada,
        'co2_evitado' => $co2Formatado,
        'co2_valor' => floatval($co2Evitado),
        'total_pontos' => intval($dados['total_pontos']),
        'total_calorias' => intval($dados['total_calorias']),
        'calorias_formatadas' => $caloriasFormatadas,
        'total_clientes' => intval($dados['total_clientes']),
        'total_treinos' => intval($dados['total_treinos']),
        'primeiro_treino' => $dados['primeiro_treino'],
        'ultimo_treino' => $dados['ultimo_treino'],
        'data_consultada' => $dataHoje,
        'horario_consulta' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE);
    
    $stmt->close();
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao buscar dados de energia',
        'erro_detalhado' => $e->getMessage(),
        'data_tentativa' => date('Y-m-d H:i:s')
    ], JSON_UNESCAPED_UNICODE);
}

$conn->close();
?>