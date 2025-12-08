<?php
session_start();
include_once("conexao.php");

$cod_func = $_GET['cod_func'] ?? null;
$funcionario = [
    'nm_func' => '',
    'cpf_func' => '',
    'mail_func' => '',
    'dt_nasci' => '',
    'senha' => ''
];

// Buscar funcionário para edição
if($cod_func) {
    $stmt = $mysqli->prepare("SELECT * FROM funcionario WHERE cod_func = ?");
    $stmt->bind_param("i", $cod_func);
    $stmt->execute();
    $result = $stmt->get_result();
    $funcionario = $result->fetch_assoc();
    $stmt->close();
    
    if(!$funcionario) {
        header("Location: funcionarios.php");
        exit;
    }
}

// Função de validação de CPF
function validarCPF($cpf) {
    $cpf = preg_replace('/\D/', '', $cpf);
    
    if(strlen($cpf) != 11) return false;
    if(preg_match('/(\d)\1{10}/', $cpf)) return false;
    
    $soma = 0;
    for($i = 0; $i < 9; $i++) {
        $soma += intval($cpf[$i]) * (10 - $i);
    }
    $resto = ($soma * 10) % 11;
    if($resto == 10 || $resto == 11) $resto = 0;
    if($resto != intval($cpf[9])) return false;
    
    $soma = 0;
    for($i = 0; $i < 10; $i++) {
        $soma += intval($cpf[$i]) * (11 - $i);
    }
    $resto = ($soma * 10) % 11;
    if($resto == 10 || $resto == 11) $resto = 0;
    if($resto != intval($cpf[10])) return false;
    
    return true;
}

// Processar formulário
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nm_func = htmlspecialchars(trim($_POST['nm_func']), ENT_QUOTES, 'UTF-8');
    $cpf_func = preg_replace('/\D/', '', $_POST['cpf_func']);
    $mail_func = filter_var(trim($_POST['mail_func']), FILTER_SANITIZE_EMAIL);
    $dt_nasci = $_POST['dt_nasci'];
    
    $erros = [];
    
    if(strlen($nm_func) < 3) {
        $erros[] = "Nome deve ter no mínimo 3 caracteres!";
    }
    
    if(strlen($cpf_func) != 11 || !validarCPF($cpf_func)) {
        $erros[] = "CPF inválido!";
    }
    
    if(!filter_var($mail_func, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "Email inválido!";
    }
    
    if(!empty($dt_nasci)) {
        $data_nasc = new DateTime($dt_nasci);
        $hoje = new DateTime();
        $idade = $hoje->diff($data_nasc)->y;
        
        if($idade < 18 || $idade > 100) {
            $erros[] = "Idade deve estar entre 18 e 100 anos!";
        }
    }
    
    // Verificar duplicatas (exceto quando editando)
    if($cod_func) {
        $stmt = $mysqli->prepare("SELECT cod_func FROM funcionario WHERE mail_func = ? AND cod_func != ?");
        $stmt->bind_param("si", $mail_func, $cod_func);
    } else {
        $stmt = $mysqli->prepare("SELECT cod_func FROM funcionario WHERE mail_func = ?");
        $stmt->bind_param("s", $mail_func);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0) {
        $erros[] = "Este e-mail já está cadastrado!";
    }
    $stmt->close();
    
    if($cod_func) {
        $stmt = $mysqli->prepare("SELECT cod_func FROM funcionario WHERE cpf_func = ? AND cod_func != ?");
        $stmt->bind_param("si", $cpf_func, $cod_func);
    } else {
        $stmt = $mysqli->prepare("SELECT cod_func FROM funcionario WHERE cpf_func = ?");
        $stmt->bind_param("s", $cpf_func);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0) {
        $erros[] = "Este CPF já está cadastrado!";
    }
    $stmt->close();
    
    if(count($erros) == 0) {
        if($cod_func) {
            // Editar (sem alterar senha)
            $stmt = $mysqli->prepare("UPDATE funcionario SET nm_func = ?, cpf_func = ?, mail_func = ?, dt_nasci = ? WHERE cod_func = ?");
            $stmt->bind_param("ssssi", $nm_func, $cpf_func, $mail_func, $dt_nasci, $cod_func);
        } else {
            // Inserir novo
            $senha = $_POST['senha'] ?? '';
            if(strlen($senha) < 8 || !preg_match('/[A-Z]/', $senha) || !preg_match('/[a-z]/', $senha) || 
               !preg_match('/[0-9]/', $senha) || !preg_match('/[^A-Za-z0-9]/', $senha)) {
                $erros[] = "Senha deve ter no mínimo 8 caracteres com letras maiúsculas, minúsculas, números e caracteres especiais!";
            } else {
                $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
                $stmt = $mysqli->prepare("INSERT INTO funcionario (nm_func, cpf_func, mail_func, senha, dt_nasci) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $nm_func, $cpf_func, $mail_func, $senha_hash, $dt_nasci);
            }
        }
        
        if(count($erros) == 0 && isset($stmt)) {
            if($stmt->execute()) {
                $stmt->close();
                $_SESSION['sucesso'] = "Funcionário " . ($cod_func ? "atualizado" : "cadastrado") . " com sucesso!";
                header("Location: funcionarios.php");
                exit;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $cod_func ? 'Editar' : 'Cadastrar' ?> Funcionário - MovEnergy</title>
    <link rel="stylesheet" href="src/styles/cadastro.css">
    <link rel="stylesheet" href="src/styles/header.css">
    <link rel="stylesheet" href="src/styles/footer.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="src/styles/style.css">
    <link rel="icon" href="src/img/logo_energy.png" type="image/x-icon">
</head>
<body>
    <div id="header"></div>

    <div id="cursor" aria-hidden="true"></div>
    <link rel="stylesheet" href="src/styles/cursor.css">
    <script src="src/script/cursor.js"></script>

    <main class="main-container">
        <div class="cadastro-box">
            <div class="header-box">
                <div class="icon-circle">👔</div>
                <h1><?= $cod_func ? 'Editar' : 'Novo' ?> Funcionário</h1>
                <p class="subtitle"><?= $cod_func ? 'Atualize os dados do funcionário' : 'Cadastre um novo funcionário no sistema' ?></p>
            </div>

            <?php if(isset($erros) && count($erros) > 0): ?>
            <div class="message-box error-box">
                <?php foreach($erros as $erro): ?>
                    <p><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($erro) ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nm_func">
                            <i class="fas fa-user"></i> Nome Completo *
                        </label>
                        <input type="text" id="nm_func" name="nm_func" value="<?= htmlspecialchars($funcionario['nm_func']) ?>" placeholder="Ex: João Silva" required minlength="3" maxlength="50">
                    </div>

                    <div class="form-group">
                        <label for="cpf_func">
                            <i class="fas fa-id-card"></i> CPF *
                        </label>
                        <input type="text" id="cpf_func" name="cpf_func" value="<?= htmlspecialchars($funcionario['cpf_func']) ?>" placeholder="000.000.000-00" maxlength="14" required <?= $cod_func ? 'readonly style="opacity: 0.6; cursor: not-allowed;"' : '' ?> onkeyup="formatarCPF(this)">
                        <?php if($cod_func): ?>
                        <small style="color: rgba(255,255,255,0.5); font-size: 0.8rem;">
                            <i class="fas fa-lock"></i> O CPF não pode ser alterado
                        </small>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="mail_func">
                            <i class="fas fa-envelope"></i> E-mail *
                        </label>
                        <input type="email" id="mail_func" name="mail_func" value="<?= htmlspecialchars($funcionario['mail_func']) ?>" placeholder="exemplo@email.com" required maxlength="30">
                    </div>

                    <div class="form-group">
                        <label for="dt_nasci">
                            <i class="fas fa-calendar"></i> Data de Nascimento
                        </label>
                        <input type="date" id="dt_nasci" name="dt_nasci" value="<?= htmlspecialchars($funcionario['dt_nasci']) ?>">
                    </div>

                    <?php if(!$cod_func): ?>
                    <div class="form-group">
                        <label for="senha">
                            <i class="fas fa-lock"></i> Senha *
                        </label>
                        <input type="password" id="senha" name="senha" placeholder="Mínimo 8 caracteres" minlength="8" required>
                        <small class="password-hint">
                            <i class="fas fa-info-circle"></i> Deve conter: MAIÚSCULA, minúscula, número e caractere especial
                        </small>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-salvar">
                        <i class="fas fa-save"></i> <?= $cod_func ? 'ATUALIZAR' : 'CADASTRAR' ?> FUNCIONÁRIO
                    </button>
                    <a href="funcionarios.php" class="btn-cancelar">
                        <i class="fas fa-times"></i> CANCELAR
                    </a>
                </div>
            </form>
        </div>
    </main>

    <div id="footer"></div>

    <script defer src="src/script/header.js"></script>
    <script>
        async function includeHTML(id, file) {
            const el = document.getElementById(id);
            const response = await fetch(file);
            el.innerHTML = await response.text();
        }
        includeHTML("header", "headerAdmin.html");
        includeHTML("footer", "footer.html");

        // Formatador de CPF
        function formatarCPF(input) {
            let valor = input.value.replace(/\D/g, '');
            if(valor.length > 11) valor = valor.substring(0, 11);
            if(valor.length > 9) {
                valor = valor.substring(0, 3) + '.' + valor.substring(3, 6) + '.' + valor.substring(6, 9) + '-' + valor.substring(9);
            } else if(valor.length > 6) {
                valor = valor.substring(0, 3) + '.' + valor.substring(3, 6) + '.' + valor.substring(6);
            } else if(valor.length > 3) {
                valor = valor.substring(0, 3) + '.' + valor.substring(3);
            }
            input.value = valor;
        }
    </script>
    <?php include 'theme-toggle.html'; ?>
    <script defer src="src/script/theme-toggle.js"></script>
</body>
</html>