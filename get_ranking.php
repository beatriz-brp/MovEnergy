<?php
session_start();
include("conexao.php");

header('Content-Type: application/json');

try {
    // Verificar se o usuário está logado
    $cod_cli = $_SESSION['id'] ?? null;
    $tipo_usuario = $_SESSION['tipo'] ?? null;
    
    // Para ADMIN: buscar ranking geral
    if ($tipo_usuario === 'admin') {
        $sql = "
            SELECT 
                c.nm_cli as nome,
                COALESCE(SUM(e.pontos), 0) as total_pontos
            FROM cliente c
            LEFT JOIN matricula m ON c.cod_cli = m.cod_cli AND m.status = 'A'
            LEFT JOIN energia e ON m.nr_matricula = e.nr_matricula
                AND MONTH(e.dh_inicio) = MONTH(CURDATE())
                AND YEAR(e.dh_inicio) = YEAR(CURDATE())
            WHERE m.ie_ranking = 'S'
            GROUP BY c.cod_cli, c.nm_cli
            HAVING total_pontos > 0
            ORDER BY total_pontos DESC
            LIMIT 10
        ";
        
        $result = $mysqli->query($sql);
        
        if (!$result) {
            throw new Exception("Erro na query: " . $mysqli->error);
        }
        
        $ranking = [];
        $posicao = 1;
        
        while ($row = $result->fetch_assoc()) {
            $ranking[] = [
                'posicao' => $posicao++,
                'nome' => $row['nome'],
                'pontos' => (int)$row['total_pontos'],
                'is_usuario' => false
            ];
        }
        
        echo json_encode([
            'success' => true,
            'ranking' => $ranking
        ], JSON_UNESCAPED_UNICODE);
        
    } 
    // Para CLIENTE: buscar ranking e destacar posição
    else if ($tipo_usuario === 'cliente') {
        if (!$cod_cli) {
            throw new Exception("ID de usuário não encontrado");
        }
        
        // Buscar matrícula ativa do cliente
        $sql_matricula = "SELECT nr_matricula FROM matricula WHERE cod_cli = ? AND status = 'A' LIMIT 1";
        $stmt = $mysqli->prepare($sql_matricula);
        $stmt->bind_param("i", $cod_cli);
        $stmt->execute();
        $result = $stmt->get_result();
        $matricula_info = $result->fetch_assoc();
        $stmt->close();
        
        if (!$matricula_info) {
            throw new Exception("Matrícula ativa não encontrada");
        }
        
        $nr_matricula_logado = $matricula_info['nr_matricula'];
        
        // Buscar ranking geral (apenas com ie_ranking = 'S')
        $sql = "
            SELECT 
                c.nm_cli as nome,
                c.cod_cli,
                m.nr_matricula,
                COALESCE(SUM(e.pontos), 0) as total_pontos
            FROM cliente c
            INNER JOIN matricula m ON c.cod_cli = m.cod_cli AND m.status = 'A'
            LEFT JOIN energia e ON m.nr_matricula = e.nr_matricula
                AND MONTH(e.dh_inicio) = MONTH(CURDATE())
                AND YEAR(e.dh_inicio) = YEAR(CURDATE())
            WHERE m.ie_ranking = 'S'
            GROUP BY c.cod_cli, c.nm_cli, m.nr_matricula
            HAVING total_pontos > 0
            ORDER BY total_pontos DESC
            LIMIT 10
        ";
        
        $result = $mysqli->query($sql);
        
        if (!$result) {
            throw new Exception("Erro na query: " . $mysqli->error);
        }
        
        $ranking = [];
        $posicao = 1;
        $posicao_usuario = null;
        
        while ($row = $result->fetch_assoc()) {
            $is_usuario_atual = ($row['cod_cli'] == $cod_cli);
            
            $ranking[] = [
                'posicao' => $posicao,
                'nome' => $is_usuario_atual ? 'Você' : $row['nome'],
                'pontos' => (int)$row['total_pontos'],
                'is_usuario' => $is_usuario_atual
            ];
            
            if ($is_usuario_atual) {
                $posicao_usuario = $posicao;
            }
            
            $posicao++;
        }
        
        // Se o usuário não está no top 10, calcular sua posição
        if (!$posicao_usuario) {
            $sql_posicao = "
                SELECT COUNT(*) + 1 as posicao
                FROM (
                    SELECT c.cod_cli, COALESCE(SUM(e.pontos), 0) as total_pontos
                    FROM cliente c
                    INNER JOIN matricula m ON c.cod_cli = m.cod_cli AND m.status = 'A'
                    LEFT JOIN energia e ON m.nr_matricula = e.nr_matricula
                        AND MONTH(e.dh_inicio) = MONTH(CURDATE())
                        AND YEAR(e.dh_inicio) = YEAR(CURDATE())
                    WHERE m.ie_ranking = 'S'
                    GROUP BY c.cod_cli
                    HAVING total_pontos > (
                        SELECT COALESCE(SUM(pontos), 0)
                        FROM energia
                        WHERE nr_matricula = ?
                        AND MONTH(dh_inicio) = MONTH(CURDATE())
                        AND YEAR(dh_inicio) = YEAR(CURDATE())
                    )
                ) as ranking_acima
            ";
            
            $stmt = $mysqli->prepare($sql_posicao);
            $stmt->bind_param("i", $nr_matricula_logado);
            $stmt->execute();
            $result = $stmt->get_result();
            $pos_data = $result->fetch_assoc();
            $stmt->close();
            
            if ($pos_data) {
                $posicao_usuario = (int)$pos_data['posicao'];
            }
        }
        
        echo json_encode([
            'success' => true,
            'ranking' => $ranking,
            'posicao_usuario' => $posicao_usuario
        ], JSON_UNESCAPED_UNICODE);
        
    } else {
        throw new Exception("Tipo de usuário não identificado");
    }

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}

$mysqli->close();
?>