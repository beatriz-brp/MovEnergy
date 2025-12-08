<?php
session_start();
include_once("conexao.php");

// DETECTAR SE É ADMIN OU CLIENTE
$is_admin = isset($_SESSION['tipo']) && $_SESSION['tipo'] === 'admin';
$is_cliente = isset($_SESSION['tipo']) && $_SESSION['tipo'] === 'cliente';

// SE FOR CLIENTE, SÓ PODE EDITAR SEU PRÓPRIO CADASTRO
if($is_cliente) {
    $cod_cli = $_SESSION['id']; // Forçar ID do cliente logado
} else {
    // ADMIN pode editar qualquer cliente ou criar novo
    $cod_cli = $_GET['cod_cli'] ?? null;
}

$cliente = [
    'nm_cli' => '', 
    'cpf_cli' => '', 
    'tel_cli' => '', 
    'mail_cli' => '',
    'senha' => '',
    'cep' => '',
    'nr_casa' => '',
    'dt_nasci' => '',
    'ie_aptidao' => ''
];

// Buscar cliente para edição
if($cod_cli) {
    $stmt = $mysqli->prepare("SELECT * FROM cliente WHERE cod_cli = ?");
    $stmt->bind_param("i", $cod_cli);
    $stmt->execute();
    $result = $stmt->get_result();
    $cliente = $result->fetch_assoc();
    $stmt->close();
    
    if(!$cliente) {
        if($is_admin) {
            header("Location: clientes.php");
        } else {
            header("Location: dashboard_cliente.php");
        }
        exit;
    }
}

// Processar formulário
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nm_cli = htmlspecialchars(trim($_POST['nm_cli']), ENT_QUOTES, 'UTF-8');
    $cpf_cli = preg_replace('/\D/', '', $_POST['cpf_cli']);
    $tel_cli = preg_replace('/\D/', '', $_POST['tel_cli']);
    $mail_cli = filter_var(trim($_POST['mail_cli']), FILTER_SANITIZE_EMAIL);
    $cep = preg_replace('/\D/', '', $_POST['cep']);
    $nr_casa = filter_var($_POST['nr_casa'], FILTER_SANITIZE_NUMBER_INT);
    $dt_nasci = $_POST['dt_nasci'];
    $ie_aptidao = $_POST['ie_aptidao'];
    
    // Validações
    $erros = [];
    
    if(strlen($nm_cli) < 3) {
        $erros[] = "Nome deve ter no mínimo 3 caracteres!";
    }
    
    if(strlen($cpf_cli) != 11 || !validarCPF_formcliente($cpf_cli)) {
        $erros[] = "CPF inválido!";
    }
    
    if(strlen($tel_cli) < 10 || strlen($tel_cli) > 11) {
        $erros[] = "Telefone inválido!";
    }
    
    if(!filter_var($mail_cli, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "Email inválido!";
    }
    
    if(strlen($cep) != 8) {
        $erros[] = "CEP inválido!";
    }
    
    $data_nasc = new DateTime($dt_nasci);
    $hoje = new DateTime();
    $idade = $hoje->diff($data_nasc)->y;
    
    if($idade < 16 || $idade > 120) {
        $erros[] = "Idade deve estar entre 16 e 120 anos!";
    }
    
    if($ie_aptidao != 'S' && $ie_aptidao != 'N') {
        $erros[] = "Aptidão física inválida!";
    }
    
    // Verificar duplicatas (exceto quando está editando o mesmo registro)
    if($cod_cli) {
        $stmt = $mysqli->prepare("SELECT cod_cli FROM cliente WHERE mail_cli = ? AND cod_cli != ?");
        $stmt->bind_param("si", $mail_cli, $cod_cli);
    } else {
        $stmt = $mysqli->prepare("SELECT cod_cli FROM cliente WHERE mail_cli = ?");
        $stmt->bind_param("s", $mail_cli);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0) {
        $erros[] = "Este e-mail já está cadastrado!";
    }
    $stmt->close();
    
    if($cod_cli) {
        $stmt = $mysqli->prepare("SELECT cod_cli FROM cliente WHERE cpf_cli = ? AND cod_cli != ?");
        $stmt->bind_param("si", $cpf_cli, $cod_cli);
    } else {
        $stmt = $mysqli->prepare("SELECT cod_cli FROM cliente WHERE cpf_cli = ?");
        $stmt->bind_param("s", $cpf_cli);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0) {
        $erros[] = "Este CPF já está cadastrado!";
    }
    $stmt->close();
    
    if(count($erros) == 0) {
        if($cod_cli) {
            // Atualizar
            $stmt = $mysqli->prepare("UPDATE cliente SET nm_cli = ?, cpf_cli = ?, tel_cli = ?, mail_cli = ?, cep = ?, nr_casa = ?, dt_nasci = ?, ie_aptidao = ? WHERE cod_cli = ?");
            $stmt->bind_param("ssssssssi", $nm_cli, $cpf_cli, $tel_cli, $mail_cli, $cep, $nr_casa, $dt_nasci, $ie_aptidao, $cod_cli);
            
            // Atualizar nome na sessão se for o próprio cliente
            if($is_cliente) {
                $_SESSION['nome'] = $nm_cli;
            }
        } else {
            // Inserir (só admin pode)
            if(!$is_admin) {
                $erros[] = "Você não tem permissão para cadastrar novos clientes!";
            } else {
                $senha = $_POST['senha'];
                if(strlen($senha) < 8 || !preg_match('/[A-Z]/', $senha) || !preg_match('/[a-z]/', $senha) || 
                   !preg_match('/[0-9]/', $senha) || !preg_match('/[^A-Za-z0-9]/', $senha)) {
                    $erros[] = "Senha deve ter no mínimo 8 caracteres com letras maiúsculas, minúsculas, números e caracteres especiais!";
                } else {
                    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
                    $stmt = $mysqli->prepare("INSERT INTO cliente (nm_cli, cpf_cli, tel_cli, mail_cli, senha, cep, nr_casa, dt_nasci, ie_aptidao) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("sssssssss", $nm_cli, $cpf_cli, $tel_cli, $mail_cli, $senha_hash, $cep, $nr_casa, $dt_nasci, $ie_aptidao);
                }
            }
        }
        
        if(count($erros) == 0) {
            $stmt->execute();
            $stmt->close();
            
            // Redirecionar conforme o tipo de usuário
            if($is_admin) {
                header("Location: clientes.php");
            } else {
                header("Location: dashboard_cliente.php?sucesso=1");
            }
            exit;
        }
    }
}

// Função de validação de CPF (renomeada para evitar conflito)
function validarCPF_formcliente($cpf) {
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
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $is_cliente ? 'Editar Perfil' : ($cod_cli ? 'Editar' : 'Cadastrar') . ' Cliente' ?> - MovEnergy</title>
    <link rel="stylesheet" href="src/styles/cadastro.css">
    <link rel="stylesheet" href="src/styles/header.css">
    <link rel="stylesheet" href="src/styles/footer.css">
    <link rel="stylesheet" href="src/styles/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
                <div class="icon-circle" aria-hidden="true">👤</div>
                <h1><?= $is_cliente ? 'Meu Perfil' : ($cod_cli ? 'Editar' : 'Novo') . ' Cliente' ?></h1>
                <p class="subtitle"><?= $is_cliente ? 'Atualize seus dados pessoais' : ($cod_cli ? 'Atualize os dados do cliente' : 'Cadastre um cliente no sistema') ?></p>
            </div>

            <?php if(isset($erros) && count($erros) > 0): ?>
            <div class="message-box error-box">
                <?php foreach($erros as $erro): ?>
                    <p><?= htmlspecialchars($erro) ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nm_cli">Nome Completo *</label>
                        <input type="text" id="nm_cli" name="nm_cli" value="<?= htmlspecialchars($cliente['nm_cli']) ?>" placeholder="Ex: João Silva" required minlength="3">
                    </div>

                    <div class="form-group">
                        <label for="cpf_cli">CPF *</label>
                        <input type="text" id="cpf_cli" name="cpf_cli" value="<?= htmlspecialchars($cliente['cpf_cli']) ?>" placeholder="000.000.000-00" maxlength="14" required <?= $is_cliente ? 'readonly style="opacity: 0.6; cursor: not-allowed;"' : '' ?>>
                        <?php if($is_cliente): ?>
                        <small style="color: rgba(255,255,255,0.5); font-size: 0.8rem;">O CPF não pode ser alterado</small>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="tel_cli">Telefone *</label>
                        <input type="text" id="tel_cli" name="tel_cli" value="<?= htmlspecialchars($cliente['tel_cli']) ?>" placeholder="(00) 00000-0000" maxlength="15" required>
                    </div>

                    <div class="form-group">
                        <label for="dt_nasci">Data de Nascimento *</label>
                        <input type="date" id="dt_nasci" name="dt_nasci" value="<?= htmlspecialchars($cliente['dt_nasci']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="mail_cli">E-mail *</label>
                        <input type="email" id="mail_cli" name="mail_cli" value="<?= htmlspecialchars($cliente['mail_cli']) ?>" placeholder="exemplo@email.com" required>
                    </div>

                    <?php if(!$cod_cli && $is_admin): ?>
                    <div class="form-group">
                        <label for="senha">Senha *</label>
                        <input type="password" id="senha" name="senha" placeholder="Mínimo 8 caracteres" minlength="8" required>
                        <small class="password-hint">Deve conter: letra maiúscula, minúscula, número e caractere especial</small>
                    </div>
                    <?php elseif($cod_cli): ?>
                    <div class="form-group">
                        <label>Senha</label>
                        <a href="forgot-password.php?mail_cli=<?= $cliente['mail_cli'] ?>" class="btn-link">Alterar Senha</a>
                    </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="cep">CEP *</label>
                        <input type="text" id="cep" name="cep" value="<?= htmlspecialchars($cliente['cep']) ?>" placeholder="00000-000" maxlength="9" required>
                    </div>

                    <div class="form-group">
                        <label for="nr_casa">Número *</label>
                        <input type="number" id="nr_casa" name="nr_casa" value="<?= htmlspecialchars($cliente['nr_casa']) ?>" placeholder="123" required min="1">
                    </div>

                    <div class="form-group">
                        <label for="ie_aptidao">Aptidão Física *</label>
                        <select id="ie_aptidao" name="ie_aptidao" required <?= $is_cliente ? 'disabled style="opacity: 0.6; cursor: not-allowed;"' : '' ?>>
                            <option value="">Selecione</option>
                            <option value="S" <?= $cliente['ie_aptidao'] == 'S' ? 'selected' : '' ?>>Apto</option>
                            <option value="N" <?= $cliente['ie_aptidao'] == 'N' ? 'selected' : '' ?>>Inapto</option>
                        </select>
                        <?php if($is_cliente): ?>
                        <input type="hidden" name="ie_aptidao" value="<?= $cliente['ie_aptidao'] ?>">
                        <small style="color: rgba(255,255,255,0.5); font-size: 0.8rem;">Apenas a academia pode alterar sua aptidão</small>
                        <?php endif; ?>
                    </div>
                </div>

                <button type="submit" class="btn-salvar">
                    <?= $is_cliente ? 'SALVAR ALTERAÇÕES' : ($cod_cli ? 'ATUALIZAR' : 'CADASTRAR') . ' CLIENTE' ?>
                </button>
                <a href="<?= $is_admin ? 'clientes.php' : 'dashboard_cliente.php' ?>" class="btn-cancelar">
                    <?= $is_cliente ? 'VOLTAR' : 'CANCELAR' ?>
                </a>
            </form>
        </div>
    </main>

    <div id="footer"></div>

    <script defer src="src/script/header.js"></script>
    <script defer src="src/script/footer.js"></script>
    <script>
        async function includeHTML(id, file) {
            const el = document.getElementById(id);
            const headerFile = <?= $is_admin ? '"headerAdmin.html"' : '"headerUsuario.html"' ?>;
            
            if(id === 'header') {
                const response = await fetch(headerFile);
                const html = await response.text();
                el.innerHTML = html;
            } else {
                const response = await fetch(file);
                const html = await response.text();
                el.innerHTML = html;
            }
        }

        includeHTML("header", "headerUsuario.html");
        includeHTML("footer", "footer.html"); 
    </script>
    <?php include 'theme-toggle.html'; ?>
    <script defer src="src/script/theme-toggle.js"></script>
</body>
</html>