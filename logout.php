<?php
if (!isset($_SESSION)) {
    session_start();
}

// Limpa todas as variáveis de sessão
session_unset();

// Destrói a sessão
session_destroy();

// Redireciona o usuário de volta para a tela de login
header("Location: login.php");
exit;
?>