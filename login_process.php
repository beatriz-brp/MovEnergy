<?php
// 1. INICIAR SESSÃO E INCLUIR CONEXÃO
if (!isset($_SESSION)) {
    session_start();
}
include("conexao.php");

// 2. VERIFICAR SE OS DADOS FORAM ENVIADOS VIA POST
if (empty($_POST["email"]) || empty($_POST["senha"])) {
    header("Location: login.php?error=empty_data");
    exit;
}

// 3. TRATAMENTO DOS DADOS
$email = $_POST["email"];
$senha = $_POST["senha"]; // NÃO ESCAPAR A SENHA AINDA

$email_safe = $mysqli->real_escape_string($email);

// 4. PRIMEIRO: TENTAR LOGIN COMO FUNCIONÁRIO (ADMIN)
$sql_funcionario = "SELECT * FROM funcionario WHERE mail_func = '$email_safe'";
$query_funcionario = $mysqli->query($sql_funcionario) or die("Falha na execução da query: " . $mysqli->error);

if ($query_funcionario->num_rows == 1) {
    // FUNCIONÁRIO ENCONTRADO! VERIFICAR SENHA
    $funcionario = $query_funcionario->fetch_assoc();
    
    // Verificar se a senha está correta usando password_verify()
    if (password_verify($senha, $funcionario["senha"])) {
        // SENHA CORRETA! É UM ADMIN
        $_SESSION["id"] = $funcionario["cod_func"];
        $_SESSION["nome"] = $funcionario["nm_func"];
        $_SESSION["tipo"] = "admin"; // <--- IDENTIFICA COMO ADMIN
        
        // Redireciona para o painel administrativo
        header("Location: dashboard_admin.php");
        exit;
    }
}

// 5. SEGUNDO: TENTAR LOGIN COMO CLIENTE (USUÁRIO)
$sql_cliente = "SELECT * FROM cliente WHERE mail_cli = '$email_safe'";
$query_cliente = $mysqli->query($sql_cliente) or die("Falha na execução da query: " . $mysqli->error);

if ($query_cliente->num_rows == 1) {
    // CLIENTE ENCONTRADO! VERIFICAR SENHA
    $cliente = $query_cliente->fetch_assoc();
    
    // Verificar se a senha está correta usando password_verify()
    if (password_verify($senha, $cliente["senha"])) {
        // SENHA CORRETA! É UM USUÁRIO
        $_SESSION["id"] = $cliente["cod_cli"];
        $_SESSION["nome"] = $cliente["nm_cli"];
        $_SESSION["tipo"] = "cliente"; // <--- IDENTIFICA COMO CLIENTE
        
        // Redireciona para o painel do cliente
        header("Location: dashboard_cliente.php");
        exit;
    }
}

// 6. SE NÃO ENCONTROU NEM FUNCIONÁRIO NEM CLIENTE
header("Location: login.php?error=invalid_credentials");
exit;

?>