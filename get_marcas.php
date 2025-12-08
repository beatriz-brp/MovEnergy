<?php
// ========================================
// API PARA BUSCAR MARCAS
// ========================================

header('Content-Type: application/json; charset=utf-8');
include_once("conexao.php");

try {
    $sql = "SELECT cd_marca, ds_marca FROM marca ORDER BY ds_marca ASC";
    $result = $mysqli->query($sql);
    
    if ($result) {
        $marcas = array();
        
        while ($row = $result->fetch_assoc()) {
            $marcas[] = array(
                'cd_marca' => $row['cd_marca'],
                'nm_marca' => $row['ds_marca']
            );
        }
        
        echo json_encode(array(
            'success' => true,
            'marcas' => $marcas
        ), JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(array(
            'success' => false,
            'message' => 'Erro ao buscar marcas: ' . $mysqli->error
        ), JSON_UNESCAPED_UNICODE);
    }
    
    $mysqli->close();
    
} catch (Exception $e) {
    echo json_encode(array(
        'success' => false,
        'message' => 'Erro no servidor: ' . $e->getMessage()
    ), JSON_UNESCAPED_UNICODE);
}
?>