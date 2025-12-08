<?php
    // DADOS DE CONEXÃO
    $usuario = "root";
    $senha = "";
    $database = "movenergy"; 
    $host = "localhost";
    $port = 3306; // <--- PORTA PADRÃO DO MYSQL NO XAMPP

    // Estabelece a conexão com a porta especificada
    // A linha 10 será onde a conexão é feita (se contar do início)
    $mysqli = new mysqli($host, $usuario, $senha, $database, $port); 

    // Verifica se houve erro na conexão
    if ($mysqli->connect_error) {
        // Exibe uma mensagem de erro mais clara sobre a falha na conexão
        die("Falha ao conectar ao banco de dados. Verifique se o MySQL está ativo no XAMPP. Erro: " . $mysqli->connect_error);
    }
    
    // Configura o charset
    $mysqli->set_charset("utf8mb4");
    $conn = $mysqli; 
?>