<?php
include("protect_cliente.php");
include("conexao.php");

header('Content-Type: application/json');

try {
    $cod_cli = $_SESSION['id'] ?? null;
    
    if (!$cod_cli) {
        throw new Exception("ID de usuário não encontrado na sessão");
    }

    // Buscar a matrícula ativa do cliente
    $sql_matricula = "SELECT nr_matricula FROM matricula WHERE cod_cli = ? AND status = 'A' ORDER BY dt_inicio DESC LIMIT 1";
    $stmt = $mysqli->prepare($sql_matricula);
    $stmt->bind_param("i", $cod_cli);
    $stmt->execute();
    $result = $stmt->get_result();
    $matricula_info = $result->fetch_assoc();
    
    if (!$matricula_info) {
        throw new Exception("Matrícula ativa não encontrada para este cliente");
    }
    
    $nr_matricula = $matricula_info['nr_matricula'];

    // Buscar sequência de dias consecutivos
    $sql_sequencia = "
        SELECT COUNT(DISTINCT DATE(dh_inicio)) as sequencia
        FROM energia 
        WHERE nr_matricula = ? 
        AND DATE(dh_inicio) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
        ORDER BY DATE(dh_inicio) DESC
    ";
    $stmt = $mysqli->prepare($sql_sequencia);
    $stmt->bind_param("i", $nr_matricula);
    $stmt->execute();
    $result = $stmt->get_result();
    $sequencia = $result->fetch_assoc()['sequencia'] ?? 0;

    // Energia gerada hoje
    $sql_hoje = "
        SELECT 
            COALESCE(SUM(energia_gerada), 0) as total_energia,
            COUNT(*) as total_sessoes,
            COALESCE(SUM(cal), 0) as total_calorias
        FROM energia 
        WHERE nr_matricula = ? 
        AND DATE(dh_inicio) = CURDATE()
    ";
    $stmt = $mysqli->prepare($sql_hoje);
    $stmt->bind_param("i", $nr_matricula);
    $stmt->execute();
    $result = $stmt->get_result();
    $dados_hoje = $result->fetch_assoc();

    // Total semanal
    $sql_semana = "
        SELECT 
            COALESCE(SUM(energia_gerada), 0) as total_energia,
            COUNT(*) as total_sessoes
        FROM energia 
        WHERE nr_matricula = ? 
        AND DATE(dh_inicio) >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    ";
    $stmt = $mysqli->prepare($sql_semana);
    $stmt->bind_param("i", $nr_matricula);
    $stmt->execute();
    $result = $stmt->get_result();
    $dados_semana = $result->fetch_assoc();

    // Dados por hora (hoje)
    $sql_grafico_hoje = "
        SELECT 
            HOUR(dh_inicio) as hora,
            COALESCE(SUM(energia_gerada), 0) as energia,
            COALESCE(SUM(cal), 0) as calorias
        FROM energia 
        WHERE nr_matricula = ? 
        AND DATE(dh_inicio) = CURDATE()
        GROUP BY HOUR(dh_inicio)
        ORDER BY hora
    ";
    $stmt = $mysqli->prepare($sql_grafico_hoje);
    $stmt->bind_param("i", $nr_matricula);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $grafico_hoje = [];
    while ($row = $result->fetch_assoc()) {
        $grafico_hoje[] = [
            'hora' => sprintf('%02d:00', $row['hora']),
            'energia' => round($row['energia'], 2),
            'calorias' => round($row['calorias'], 0)
        ];
    }

    // Dados por dia (semana)
    $sql_grafico_semana = "
        SELECT 
            DATE(dh_inicio) as data,
            DAYNAME(dh_inicio) as dia_semana,
            COALESCE(SUM(energia_gerada), 0) as energia,
            COALESCE(SUM(cal), 0) as calorias,
            COUNT(*) as sessoes
        FROM energia 
        WHERE nr_matricula = ? 
        AND DATE(dh_inicio) >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
        GROUP BY DATE(dh_inicio), DAYNAME(dh_inicio)
        ORDER BY data
    ";
    $stmt = $mysqli->prepare($sql_grafico_semana);
    $stmt->bind_param("i", $nr_matricula);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $dias_pt = [
        'Monday' => 'Seg',
        'Tuesday' => 'Ter',
        'Wednesday' => 'Qua',
        'Thursday' => 'Qui',
        'Friday' => 'Sex',
        'Saturday' => 'Sáb',
        'Sunday' => 'Dom'
    ];
    
    $grafico_semana = [];
    while ($row = $result->fetch_assoc()) {
        $grafico_semana[] = [
            'dia' => $dias_pt[$row['dia_semana']] ?? $row['dia_semana'],
            'energia' => round($row['energia'], 2),
            'calorias' => round($row['calorias'], 0),
            'sessoes' => (int)$row['sessoes']
        ];
    }

    // Calcular médias
    $media_sessao = $dados_hoje['total_sessoes'] > 0 
        ? $dados_hoje['total_energia'] / $dados_hoje['total_sessoes'] 
        : 0;
    
    $co2_evitado_hoje = $dados_hoje['total_energia'] * 0.5; // 0.5 kg CO2 por kWh
    $co2_evitado_semana = $dados_semana['total_energia'] * 0.5;

    // Montar resposta
    $response = [
        'success' => true,
        'dados' => [
            'sequencia' => (int)$sequencia,
            'energia_hoje' => round($dados_hoje['total_energia'], 2),
            'sessoes_hoje' => (int)$dados_hoje['total_sessoes'],
            'calorias_hoje' => round($dados_hoje['total_calorias'], 0),
            'media_sessao' => round($media_sessao, 2),
            'co2_evitado_hoje' => round($co2_evitado_hoje, 2),
            'total_semana' => round($dados_semana['total_energia'], 2),
            'co2_evitado_semana' => round($co2_evitado_semana, 2),
            'grafico_hoje' => $grafico_hoje,
            'grafico_semana' => $grafico_semana
        ]
    ];

    echo json_encode($response, JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}

$mysqli->close();
?>