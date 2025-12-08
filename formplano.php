<?php
session_start();

// Validar sessão de administrador (ajuste conforme seu sistema)
// if(!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
//     header("Location: login.php");
//     exit;
// }

include_once("conexao.php");

$id_plano = $_GET['id_plano'] ?? null;
$plano = [
    'nm_plano' => '',
    'val_plano' => 0,
    'vigencia_plano' => '',
    'desconto_max' => 0
];

// Buscar plano para edição
if($id_plano) {
    $stmt = $mysqli->prepare("SELECT * FROM plano WHERE id_plano = ?");
    $stmt->bind_param("i", $id_plano);
    $stmt->execute();
    $result = $stmt->get_result();
    $plano = $result->fetch_assoc();
    $stmt->close();
    
    if(!$plano) {
        header("Location: planos.php");
        exit;
    }
}

// Processar formulário
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nm_plano = htmlspecialchars(trim($_POST['nm_plano']), ENT_QUOTES, 'UTF-8');
    
    // CORREÇÃO: Processar valor corretamente
    $val_plano_raw = $_POST['val_plano'];
    // Remove "R$", pontos e espaços, depois substitui vírgula por ponto
    $val_plano_raw = str_replace(['R$', '.', ' '], '', $val_plano_raw);
    $val_plano_raw = str_replace(',', '.', $val_plano_raw);
    $val_plano = floatval($val_plano_raw);
    
    $vigencia_plano = htmlspecialchars(trim($_POST['vigencia_plano']), ENT_QUOTES, 'UTF-8');
    $desconto_max = intval($_POST['desconto_max']);
    
    $erros = [];
    
    if(strlen($nm_plano) < 3) {
        $erros[] = "Nome do plano deve ter no mínimo 3 caracteres!";
    }
    
    if($val_plano < 0.01) {
        $erros[] = "Valor deve ser maior que 0!";
    }
    
    if(strlen($vigencia_plano) < 3) {
        $erros[] = "Vigência é obrigatória!";
    }
    
    if($desconto_max < 0 || $desconto_max > 100) {
        $erros[] = "Desconto máximo deve estar entre 0 e 100%!";
    }
    
    // Verificar duplicatas
    if($id_plano) {
        $stmt = $mysqli->prepare("SELECT id_plano FROM plano WHERE nm_plano = ? AND id_plano != ?");
        $stmt->bind_param("si", $nm_plano, $id_plano);
    } else {
        $stmt = $mysqli->prepare("SELECT id_plano FROM plano WHERE nm_plano = ?");
        $stmt->bind_param("s", $nm_plano);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0) {
        $erros[] = "Este plano já existe!";
    }
    $stmt->close();
    
    if(count($erros) == 0) {
        if($id_plano) {
            // CORREÇÃO: Tipos corretos - s = string, d = double, i = integer
            $stmt = $mysqli->prepare("UPDATE plano SET nm_plano = ?, val_plano = ?, vigencia_plano = ?, desconto_max = ? WHERE id_plano = ?");
            $stmt->bind_param("sdsii", $nm_plano, $val_plano, $vigencia_plano, $desconto_max, $id_plano);
        } else {
            // CORREÇÃO: Tipos corretos
            $stmt = $mysqli->prepare("INSERT INTO plano (nm_plano, val_plano, vigencia_plano, desconto_max) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("sdsi", $nm_plano, $val_plano, $vigencia_plano, $desconto_max);
        }
        
        if($stmt->execute()) {
            $stmt->close();
            header("Location: planos.php");
            exit;
        } else {
            $erros[] = "Erro ao salvar plano: " . $stmt->error;
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id_plano ? 'Editar' : 'Novo' ?> Plano - MovEnergy</title>
    <link rel="stylesheet" href="src/styles/cadastro.css">
    <link rel="stylesheet" href="src/styles/header.css">
    <link rel="stylesheet" href="src/styles/footer.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
                <div class="icon-circle">👑</div>
                <h1><?= $id_plano ? 'Editar' : 'Novo' ?> Plano</h1>
                <p class="subtitle"><?= $id_plano ? 'Atualize os dados do plano' : 'Cadastre um novo plano no sistema' ?></p>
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
                        <label for="nm_plano">Nome do Plano *</label>
                        <input type="text" id="nm_plano" name="nm_plano" value="<?= htmlspecialchars($plano['nm_plano']) ?>" placeholder="Ex: Plano Gold" required minlength="3">
                    </div>

                    <div class="form-group">
                        <label for="val_plano">Valor Mensal *</label>
                        <input type="text" id="val_plano" name="val_plano" value="R$ <?= number_format($plano['val_plano'], 2, ',', '.') ?>" placeholder="R$ 0,00" required>
                    </div>

                    <div class="form-group">
                        <label for="vigencia_plano">Vigência *</label>
                        <select id="vigencia_plano" name="vigencia_plano" required>
                            <option value="">Selecione</option>
                            <option value="Mensal (30 dias)" <?= $plano['vigencia_plano'] == 'Mensal (30 dias)' ? 'selected' : '' ?>>Mensal (30 dias)</option>
                            <option value="Trimestral (90 dias)" <?= $plano['vigencia_plano'] == 'Trimestral (90 dias)' ? 'selected' : '' ?>>Trimestral (90 dias)</option>
                            <option value="Semestral (180 dias)" <?= $plano['vigencia_plano'] == 'Semestral (180 dias)' ? 'selected' : '' ?>>Semestral (180 dias)</option>
                            <option value="Anual (365 dias)" <?= $plano['vigencia_plano'] == 'Anual (365 dias)' ? 'selected' : '' ?>>Anual (365 dias)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="desconto_max">Desconto Máximo (%) *</label>
                        <input type="number" id="desconto_max" name="desconto_max" value="<?= htmlspecialchars($plano['desconto_max']) ?>" placeholder="Ex: 20" required min="0" max="100">
                    </div>
                </div>

                <button type="submit" class="btn-salvar"><?= $id_plano ? 'ATUALIZAR' : 'CADASTRAR' ?> PLANO</button>
                <a href="planos.php" class="btn-cancelar">CANCELAR</a>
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
    </script>
    <?php include 'theme-toggle.html'; ?>
    <script defer src="src/script/theme-toggle.js"></script>
</body>
</html>