<?php
// Iniciar sessão se ainda não estiver iniciada
if (!isset($_SESSION)) {
    session_start();
}

header('Content-Type: application/json');

// Verificar se é admin - usando as variáveis corretas do seu sistema
if (!isset($_SESSION["id"]) || !isset($_SESSION["tipo"]) || $_SESSION["tipo"] !== "admin") {
    echo json_encode(['success' => false, 'message' => 'Acesso negado']);
    exit;
}

// Conexão com o banco de dados
require_once 'conexao.php'; // $conn (MySQLi)

try {
    $dataHoje = date('Y-m-d');
    $data30Dias = date('Y-m-d', strtotime('+30 days'));
    
    // Matrículas ativas (vencimento futuro)
    $sqlAtivas = "SELECT COUNT(*) as total FROM matricula WHERE dt_venc > ?";
    $stmtAtivas = $conn->prepare($sqlAtivas);
    $stmtAtivas->bind_param('s', $dataHoje);
    $stmtAtivas->execute();
    $resultAtivas = $stmtAtivas->get_result();
    $ativas = $resultAtivas->fetch_assoc()['total'];
    $stmtAtivas->close();
    
    // Matrículas vencendo nos próximos 30 dias
    $sqlVencendo = "SELECT COUNT(*) as total FROM matricula 
                    WHERE dt_venc > ? AND dt_venc <= ?";
    $stmtVencendo = $conn->prepare($sqlVencendo);
    $stmtVencendo->bind_param('ss', $dataHoje, $data30Dias);
    $stmtVencendo->execute();
    $resultVencendo = $stmtVencendo->get_result();
    $vencendo = $resultVencendo->fetch_assoc()['total'];
    $stmtVencendo->close();
    
    // Matrículas vencidas
    $sqlVencidas = "SELECT COUNT(*) as total FROM matricula WHERE dt_venc <= ?";
    $stmtVencidas = $conn->prepare($sqlVencidas);
    $stmtVencidas->bind_param('s', $dataHoje);
    $stmtVencidas->execute();
    $resultVencidas = $stmtVencidas->get_result();
    $vencidas = $resultVencidas->fetch_assoc()['total'];
    $stmtVencidas->close();
    
    echo json_encode([
        'success' => true,
        'ativas' => $ativas,
        'vencendo' => $vencendo,
        'vencidas' => $vencidas,
        'total' => $ativas + $vencidas
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao buscar estatísticas: ' . $e->getMessage()
    ]);
}

$conn->close();
?>