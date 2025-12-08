<?php
session_start();

// Verificar se o usuário passou pela validação do código
if (!isset($_SESSION['reset_user_id']) || empty($_SESSION['reset_user_id'])) {
    die("Acesso negado. Complete o processo de verificação.");
}

$user_id = $_SESSION['reset_user_id'];

// Validações da senha
if (strlen($_POST["password"]) < 8) {
    die("A senha deve ter no mínimo 8 caracteres");
}

if (!preg_match("/[a-z]/i", $_POST["password"])) {
    die("A senha deve conter pelo menos uma letra");
}

if (!preg_match("/[0-9]/", $_POST["password"])) {
    die("A senha deve conter pelo menos um número");
}

if ($_POST["password"] !== $_POST["password_confirmation"]) {
    die("As senhas não coincidem");
}

// Criar hash da nova senha
$password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);

// Conectar ao banco
$mysqli = require __DIR__ . "/database.php";

// Atualizar a senha (usando cd_cli)
$sql = "UPDATE cliente
        SET senha = ?,
            reset_token_hash = NULL,
            reset_token_expires_at = NULL
        WHERE cod_cli = ?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("si", $password_hash, $user_id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    // Limpar sessão
    session_destroy();
    
    // Redirecionar para página de sucesso
    header("Location: password-reset-success.html");
    exit;
} else {
    die("Erro ao atualizar a senha. Tente novamente.");
}
?>