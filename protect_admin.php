<?php
// PROTEÇÃO EXCLUSIVA PARA ADMINS - Use nas páginas administrativas
if (!isset($_SESSION)) {
    session_start();
}

// Verifica se o usuário está logado
if (!isset($_SESSION["id"]) || !isset($_SESSION["tipo"])) {
    header("Location: login.php?error=not_logged_in");
    exit;
}

// Verifica se é um ADMIN
if ($_SESSION["tipo"] !== "admin") {
    header("Location: dashboard_cliente.php?error=access_denied");
    exit;
}
?>