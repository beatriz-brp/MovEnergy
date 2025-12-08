<?php
// PROTEÇÃO EXCLUSIVA PARA CLIENTES - Use nas páginas de clientes
if (!isset($_SESSION)) {
    session_start();
}

// Verifica se o usuário está logado
if (!isset($_SESSION["id"]) || !isset($_SESSION["tipo"])) {
    header("Location: login.php?error=not_logged_in");
    exit;
}

// Verifica se é um CLIENTE
if ($_SESSION["tipo"] !== "cliente") {
    header("Location: dashboard_admin.php?error=access_denied");
    exit;
}
?>