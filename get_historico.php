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
    
    if (!$stmt) {
        throw new Exception("Erro ao preparar query de matrícula: " . $mysqli->error);
    }
    
    $stmt->bind_param("i", $cod_cli);
    $stmt->execute();
    $result = $stmt->get_result();
    $matricula_info = $result->fetch_assoc();
    
    if (!$matricula_info) {
        throw new Exception("Matrícula ativa não encontrada para este cliente");
    }
    
    $nr_matricula = $matricula_info['nr_matricula'];

    // Buscar histórico de treinos
    $sql = "
        SELECT 
            DATE_FORMAT(e.dh_inicio, '%d/%m/%Y') as data,
            DATE_FORMAT(e.dh_inicio, '%H:%i') as hora,
            e.cal as calorias,
            e.energia_gerada,
            e.pontos,
            e.nr_patrimonio
        FROM energia e
        WHERE e.nr_matricula = ?
        ORDER BY e.dh_inicio DESC
        LIMIT 50
    ";
    
    $stmt = $mysqli->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Erro ao preparar query de histórico: " . $mysqli->error);
    }
    
    $stmt->bind_param("i", $nr_matricula);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $historico = [];
    while ($row = $result->fetch_assoc()) {
        // Buscar nome do equipamento separadamente
        $nome_equipamento = 'Equipamento não identificado';
        if ($row['nr_patrimonio']) {
            $sql_eq = "SELECT nm_equip FROM equipamento WHERE nr_patrimonio = ?";
            $stmt_eq = $mysqli->prepare($sql_eq);
            if ($stmt_eq) {
                $stmt_eq->bind_param("i", $row['nr_patrimonio']);
                $stmt_eq->execute();
                $result_eq = $stmt_eq->get_result();
                $eq_data = $result_eq->fetch_assoc();
                if ($eq_data) {
                    $nome_equipamento = $eq_data['nm_equip'];
                }
            }
        }
        
        $historico[] = [
            'data' => $row['data'],
            'hora' => $row['hora'],
            'equipamento' => $nome_equipamento,
            'calorias' => round($row['calorias'], 0),
            'energia' => round($row['energia_gerada'], 2),
            'pontos' => (int)$row['pontos']
        ];
    }

    echo json_encode([
        'success' => true,
        'historico' => $historico
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}

$mysqli->close();
?>