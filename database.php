<?php
// ===== CONFIGURAR COM OS DADOS DO SEU BANCO =====
$host = "localhost";
$dbname = "movenergy";
$username = "root";
$password = "root";

$mysqli = new mysqli($host, $username, $password, $dbname);

// Verificar conexão
if ($mysqli->connect_errno) {
    die("Erro de conexão: " . $mysqli->connect_error);
}

// Configurar charset
$mysqli->set_charset("utf8mb4");

return $mysqli;
?>