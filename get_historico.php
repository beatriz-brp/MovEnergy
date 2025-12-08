<?php
include("protect_cliente.php");
include("conexao.php");

header('Content-Type: application/json');

try {
    $cod_cli = $_SESSION['id'] ?? null;
    
    if (!$cod_cli) {
        throw new Exception("ID de usuário não encontrado na sessão");
    }

    // Buscar TODAS as matrículas do cliente
    $sql_matricula = "SELECT nr_matricula FROM matricula WHERE cod_cli = ? AND status = 'A'";
    $stmt = $mysqli->prepare($sql_matricula);
    
    if (!$stmt) {
        throw new Exception("Erro ao preparar query de matrícula: " . $mysqli->error);
    }
    
    $stmt->bind_param("i", $cod_cli);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $matriculas = [];
    while ($row = $result->fetch_assoc()) {
        $matriculas[] = $row['nr_matricula'];
    }
    
    if (empty($matriculas)) {
        throw new Exception("Matrícula ativa não encontrada para este cliente");
    }
    
    $matriculas_str = implode(',', $matriculas);

    // Buscar histórico de treinos
    $sql = "
        SELECT 
            DATE_FORMAT(e.dh_inicio, '%d/%m/%Y') as data,
            DATE_FORMAT(e.dh_inicio, '%H:%i') as hora,
            e.cal as calorias,
            e.energia_gerada,
            e.pontos,
            e.nr_patrimonio,
            eq.nm_equip
        FROM energia e
        LEFT JOIN equipamento eq ON e.nr_patrimonio = eq.nr_patrimonio
        WHERE e.nr_matricula IN ($matriculas_str)
        ORDER BY e.dh_inicio DESC
        LIMIT 50
    ";
    
    $result = $mysqli->query($sql);
    
    if (!$result) {
        throw new Exception("Erro ao executar query: " . $mysqli->error);
    }
    
    $historico = [];
    while ($row = $result->fetch_assoc()) {
        $nome_equipamento = $row['nm_equip'] ?? 'Equipamento #' . $row['nr_patrimonio'];
        
        $historico[] = [
            'data' => $row['data'] . ' às ' . $row['hora'],
            'equipamento' => $nome_equipamento,
            'calorias' => round($row['calorias'], 0),
            'energia' => round($row['energia_gerada'], 2),
            'pontos' => (int)$row['pontos']
        ];
    }

    echo json_encode([
        'success' => true,
        'historico' => $historico,
        'debug' => [
            'cod_cli' => $cod_cli,
            'matriculas' => $matriculas,
            'total_registros' => count($historico)
        ]
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}

$mysqli->close();
?>