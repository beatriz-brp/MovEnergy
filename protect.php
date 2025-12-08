<?php
// PROTEÇÃO GERAL - Use no topo de QUALQUER página protegida
if (!isset($_SESSION)) {
    session_start();
}

// Verifica se o usuário está logado
if (!isset($_SESSION["id"]) || !isset($_SESSION["tipo"])) {
    header("Location: login.php?error=not_logged_in");
    exit;
}
?>