<?php
// ========================================
// API PARA BUSCAR CATEGORIAS
// ========================================

header('Content-Type: application/json; charset=utf-8');
include_once("conexao.php");

try {
    $sql = "SELECT id_categoria, ds_categoria FROM categoria_equip ORDER BY ds_categoria ASC";
    $result = $mysqli->query($sql);
    
    if ($result) {
        $categorias = array();
        
        while ($row = $result->fetch_assoc()) {
            $categorias[] = array(
                'id_categoria' => $row['id_categoria'],
                'nm_categoria' => $row['ds_categoria']
            );
        }
        
        echo json_encode(array(
            'success' => true,
            'categorias' => $categorias
        ), JSON_UNESCAPED_UNICODE);
    } else {
        echo json_encode(array(
            'success' => false,
            'message' => 'Erro ao buscar categorias: ' . $mysqli->error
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