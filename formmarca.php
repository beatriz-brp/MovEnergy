<?php
session_start();
include_once("conexao.php");

$cd_marca = $_GET['cd_marca'] ?? null;
$marca = [
    'ds_marca' => ''
];

// Buscar marca para edição
if($cd_marca) {
    $stmt = $mysqli->prepare("SELECT * FROM marca WHERE cd_marca = ?");
    $stmt->bind_param("i", $cd_marca);
    $stmt->execute();
    $result = $stmt->get_result();
    $marca = $result->fetch_assoc();
    $stmt->close();
    
    if(!$marca) {
        header("Location: marcas.php");
        exit;
    }
}

// Processar formulário
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ds_marca = htmlspecialchars(trim($_POST['ds_marca']), ENT_QUOTES, 'UTF-8');
    
    $erros = [];
    
    if(strlen($ds_marca) < 2) {
        $erros[] = "Nome da marca deve ter no mínimo 2 caracteres!";
    }
    
    // Verificar se a marca já existe (exceto se for edição da mesma marca)
    if($cd_marca) {
        $stmt = $mysqli->prepare("SELECT cd_marca FROM marca WHERE ds_marca = ? AND cd_marca != ?");
        $stmt->bind_param("si", $ds_marca, $cd_marca);
    } else {
        $stmt = $mysqli->prepare("SELECT cd_marca FROM marca WHERE ds_marca = ?");
        $stmt->bind_param("s", $ds_marca);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    if($result->num_rows > 0) {
        $erros[] = "Esta marca já está cadastrada!";
    }
    $stmt->close();
    
    if(count($erros) == 0) {
        if($cd_marca) {
            // Atualizar
            $stmt = $mysqli->prepare("UPDATE marca SET ds_marca = ? WHERE cd_marca = ?");
            $stmt->bind_param("si", $ds_marca, $cd_marca);
            $mensagem = "Marca atualizada com sucesso!";
        } else {
            // Inserir
            $stmt = $mysqli->prepare("INSERT INTO marca (ds_marca) VALUES (?)");
            $stmt->bind_param("s", $ds_marca);
            $mensagem = "Marca cadastrada com sucesso!";
        }
        
        if($stmt->execute()) {
            $stmt->close();
            echo "<script>window.alert('$mensagem');</script>";
            echo "<script>location.href='marcas.php';</script>";
            exit;
        } else {
            $erros[] = "Erro ao salvar marca: " . $mysqli->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $cd_marca ? 'Editar' : 'Cadastrar' ?> Marca - MovEnergy</title>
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
        <div class="cadastro-box cadastro-box-small">
            <div class="header-box">
                <div class="icon-circle">🏷️</div>
                <h1><?= $cd_marca ? 'Editar' : 'Nova' ?> Marca</h1>
                <p class="subtitle"><?= $cd_marca ? 'Atualize os dados da marca' : 'Cadastre uma marca de equipamento' ?></p>
            </div>

            <?php if(isset($erros) && count($erros) > 0): ?>
            <div class="message-box error-box">
                <?php foreach($erros as $erro): ?>
                    <p><?= htmlspecialchars($erro) ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="form-group-single">
                    <label for="ds_marca">Nome da Marca *</label>
                    <input type="text" 
                           id="ds_marca" 
                           name="ds_marca" 
                           value="<?= htmlspecialchars($marca['ds_marca']) ?>" 
                           placeholder="Ex: TechGym, LifeFitness..." 
                           required 
                           minlength="2"
                           maxlength="100">
                </div>

                <button type="submit" class="btn-salvar">
                    <?= $cd_marca ? 'ATUALIZAR' : 'CADASTRAR' ?> MARCA
                </button>
                <a href="marcas.php" class="btn-cancelar">CANCELAR</a>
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