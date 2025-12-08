<?php
session_start();
include_once("conexao.php");

$id_equip = $_GET['id_equip'] ?? null;
$equipamento = [
    'nm_equip' => '',
    'voltagem' => '',
    'modelo' => '',
    'potencia_base' => '',
    'id_categoria' => '',
    'cd_marca' => ''
];

// Buscar equipamento para edição
if($id_equip) {
    $stmt = $mysqli->prepare("SELECT * FROM equipamento WHERE id_equip = ?");
    $stmt->bind_param("i", $id_equip);
    $stmt->execute();
    $result = $stmt->get_result();
    $equipamento = $result->fetch_assoc();
    $stmt->close();
    
    if(!$equipamento) {
        header("Location: equipamentos.php");
        exit;
    }
}

// Processar formulário
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nm_equip = htmlspecialchars(trim($_POST['nm_equip']), ENT_QUOTES, 'UTF-8');
    $voltagem = $_POST['voltagem'];
    $modelo = htmlspecialchars(trim($_POST['modelo']), ENT_QUOTES, 'UTF-8');
    $potencia_base = intval($_POST['potencia_base']);
    $id_categoria = intval($_POST['id_categoria']);
    $cd_marca = intval($_POST['cd_marca']);
    
    $erros = [];
    
    if(strlen($nm_equip) < 3) {
        $erros[] = "Nome do equipamento deve ter no mínimo 3 caracteres!";
    }
    
    if(strlen($modelo) < 2) {
        $erros[] = "Modelo deve ter no mínimo 2 caracteres!";
    }
    
    if($potencia_base < 50 || $potencia_base > 10000) {
        $erros[] = "Potência deve estar entre 50W e 10.000W!";
    }
    
    if(count($erros) == 0) {
        if($id_equip) {
            // Atualizar
            $stmt = $mysqli->prepare("UPDATE equipamento SET nm_equip = ?, voltagem = ?, modelo = ?, potencia_base = ?, id_categoria = ?, cd_marca = ? WHERE id_equip = ?");
            $stmt->bind_param("sssiii", $nm_equip, $voltagem, $modelo, $potencia_base, $id_categoria, $cd_marca, $id_equip);
        } else {
            // Inserir
            $stmt = $mysqli->prepare("INSERT INTO equipamento (nm_equip, voltagem, modelo, potencia_base, id_categoria, cd_marca) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssiii", $nm_equip, $voltagem, $modelo, $potencia_base, $id_categoria, $cd_marca);
        }
        
        $stmt->execute();
        $stmt->close();
        header("Location: equipamentos.php");
        exit;
    }
}

// Buscar categorias e marcas para os selects
$categorias = $mysqli->query("SELECT * FROM categoria_equip ORDER BY ds_categoria ASC");
$marcas = $mysqli->query("SELECT * FROM marca ORDER BY ds_marca ASC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id_equip ? 'Editar' : 'Cadastrar' ?> Equipamento - MovEnergy</title>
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
                <div class="icon-circle">⚡</div>
                <h1><?= $id_equip ? 'Editar' : 'Novo' ?> Equipamento</h1>
                <p class="subtitle"><?= $id_equip ? 'Atualize os dados do equipamento' : 'Cadastre um equipamento no sistema' ?></p>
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
                        <label for="nm_equip">Nome do Equipamento *</label>
                        <input type="text" id="nm_equip" name="nm_equip" value="<?= htmlspecialchars($equipamento['nm_equip']) ?>" placeholder="Ex: Esteira Ergométrica" required minlength="3">
                    </div>

                    <div class="form-group">
                        <label for="voltagem">Voltagem *</label>
                        <select id="voltagem" name="voltagem" required>
                            <option value="">Selecione</option>
                            <option value="110" <?= $equipamento['voltagem'] == '110' ? 'selected' : '' ?>>110V</option>
                            <option value="220" <?= $equipamento['voltagem'] == '220' ? 'selected' : '' ?>>220V</option>
                            <option value="bivolt" <?= $equipamento['voltagem'] == 'bivolt' ? 'selected' : '' ?>>Bivolt</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="modelo">Modelo *</label>
                        <input type="text" id="modelo" name="modelo" value="<?= htmlspecialchars($equipamento['modelo']) ?>" placeholder="Ex: Pro X1" required minlength="2">
                    </div>

                    <div class="form-group">
                        <label for="potencia_base">Potência Base (W) *</label>
                        <input type="number" id="potencia_base" name="potencia_base" value="<?= htmlspecialchars($equipamento['potencia_base']) ?>" placeholder="Ex: 1500" required min="50" max="10000">
                    </div>

                    <div class="form-group">
                        <label for="id_categoria">Categoria *</label>
                        <select id="id_categoria" name="id_categoria" required>
                            <option value="">Selecione</option>
                            <?php while($cat = $categorias->fetch_assoc()): ?>
                                <option value="<?= $cat['id_categoria'] ?>" <?= $equipamento['id_categoria'] == $cat['id_categoria'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['ds_categoria']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="cd_marca">Marca *</label>
                        <select id="cd_marca" name="cd_marca" required>
                            <option value="">Selecione</option>
                            <?php while($marca = $marcas->fetch_assoc()): ?>
                                <option value="<?= $marca['cd_marca'] ?>" <?= $equipamento['cd_marca'] == $marca['cd_marca'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($marca['ds_marca']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn-salvar"><?= $id_equip ? 'ATUALIZAR' : 'CADASTRAR' ?> EQUIPAMENTO</button>
                <a href="equipamentos.php" class="btn-cancelar">CANCELAR</a>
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

            if (id === "header") {
                document.dispatchEvent(new Event("headerLoaded"));
            }
        }
        
        includeHTML("header", "headerAdmin.html");
        includeHTML("footer", "footer.html");
    </script>
    <?php include 'theme-toggle.html'; ?>
    <script defer src="src/script/theme-toggle.js"></script>
</body>
</html>