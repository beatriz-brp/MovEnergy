<?php
session_start();

// Verificar se o código foi enviado
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['codigo'])) {
    header('Location: verify-code.html?erro=' . urlencode('Código não informado'));
    exit;
}

// Verificar se o email está na sessão
if (!isset($_SESSION['reset_email']) || empty($_SESSION['reset_email'])) {
    header('Location: forgot-password.html?erro=' . urlencode('Sessão expirada. Solicite um novo código'));
    exit;
}

$email = $_SESSION['reset_email'];
$codigo_digitado = trim($_POST['codigo']);

// Validar se o código tem 6 dígitos
if (strlen($codigo_digitado) !== 6 || !ctype_digit($codigo_digitado)) {
    header('Location: verify-code.html?erro=' . urlencode('Código inválido. Digite os 6 dígitos'));
    exit;
}

// Criar hash do código digitado (mesmo método usado no send-reset-code.php)
$codigo_hash = hash("sha256", $codigo_digitado);

// Conectar ao banco
$mysqli = require __DIR__ . "/database.php";

// Buscar usuário pelo email e verificar o código
$sql = "SELECT cod_cli, reset_token_hash, reset_token_expires_at 
        FROM cliente 
        WHERE mail_cli = ?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Verificar se o usuário existe
if (!$user) {
    header('Location: verify-code.html?erro=' . urlencode('Usuário não encontrado'));
    exit;
}

// Verificar se existe um código de reset
if (empty($user['reset_token_hash'])) {
    header('Location: verify-code.html?erro=' . urlencode('Nenhum código de recuperação pendente. Solicite um novo código'));
    exit;
}

// Verificar se o código expirou
$agora = date("Y-m-d H:i:s");
if ($agora > $user['reset_token_expires_at']) {
    header('Location: verify-code.html?erro=' . urlencode('Código expirado. Solicite um novo código'));
    exit;
}

// Verificar se o código está correto (comparar hashes)
if ($codigo_hash !== $user['reset_token_hash']) {
    header('Location: code-error.html');
    exit;
}

// ✅ CÓDIGO CORRETO E VÁLIDO!
// Salvar o ID do usuário na sessão para usar na próxima etapa
$_SESSION['reset_user_id'] = $user['cod_cli'];
$_SESSION['codigo_validado'] = true;

// Redirecionar para página de redefinir senha
header('Location: reset-password.html');
exit;
?>