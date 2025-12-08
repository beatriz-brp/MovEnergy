<?php
include_once("conexao.php");

// Processar exclusão
if(isset($_GET['delete'])) {
    $nr_patrimonio = intval($_GET['delete']);
    $stmt = $mysqli->prepare("DELETE FROM equipamento WHERE nr_patrimonio = ?");
    $stmt->bind_param("i", $nr_patrimonio);
    $stmt->execute();
    $stmt->close();
    header("Location: equipamentos.php");
    exit;
}

// Buscar equipamentos
$pesquisa = $_GET['pesquisa'] ?? '';
if($pesquisa) {
    $stmt = $mysqli->prepare("SELECT * FROM equipamento WHERE nm_equip LIKE ? ORDER BY nm_equip ASC");
    $param = "%$pesquisa%";
    $stmt->bind_param("s", $param);
} else {
    $stmt = $mysqli->prepare("SELECT * FROM equipamento ORDER BY nm_equip ASC");
}
$stmt->execute();
$result = $stmt->get_result();
$equipamentos = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Equipamentos - MovEnergy</title>
    <link rel="stylesheet" href="src/styles/header.css">
    <link rel="stylesheet" href="src/styles/footer.css">
    <link rel="stylesheet" href="src/styles/clientes-list.css">
    <link rel="shortcut icon" type="imagex/png" href="src/img/logo_energy.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="src/styles/style.css">
</head>
<body>
    <div id="header"></div>

    <main>
        <div class="page-header">
            <h1 class="title">Gerenciamento de Equipamentos</h1>
        </div>
        
        <div class="actions-container">
            <a href="formequipamento.php" class="btn-novo-cliente">⚡ Cadastrar Novo Equipamento</a>
            
            <form action="equipamentos.php" method="get" class="search-form">
                <input type="text" 
                       placeholder="🔍 Pesquisar por nome..." 
                       name="pesquisa" 
                       value="<?= htmlspecialchars($pesquisa) ?>" 
                       class="search-input">
                <button type="submit" class="btn-search">Pesquisar</button>
                <?php if($pesquisa): ?>
                    <a href="equipamentos.php" class="btn-clear">Limpar</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h2>Lista de Equipamentos</h2>
                <span class="total-count"><?= count($equipamentos) ?> equipamento(s)</span>
            </div>
            
            <?php if(count($equipamentos) > 0): ?>
                <table class="clients-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Modelo</th>
                            <th>Voltagem</th>
                            <th>Potência (W)</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($equipamentos as $equip): ?>
                        <tr>
                            <td><?= htmlspecialchars($equip['nr_patrimonio']) ?></td>
                            <td><?= htmlspecialchars($equip['nm_equip']) ?></td>
                            <td><?= htmlspecialchars($equip['modelo']) ?></td>
                            <td><?= htmlspecialchars($equip['voltagem']) ?></td>
                            <td><?= htmlspecialchars($equip['potencia_base']) ?>W</td>
                            <td>
                                <div class="actions-cell">
                                    <a href="formequipamento.php?nr_patrimonio=<?= $equip['nr_patrimonio'] ?>" class="btn-action btn-edit">Editar</a>
                                    <a href="equipamentos.php?delete=<?= $equip['nr_patrimonio'] ?>" 
                                       class="btn-action btn-delete"
                                       onclick="return confirm('Deseja realmente excluir este equipamento?')">Excluir</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-results">
                    <div class="no-results-icon">⚡</div>
                    <p class="no-results-text">
                        <?= $pesquisa ? 'Nenhum equipamento encontrado para "' . htmlspecialchars($pesquisa) . '"' : 'Nenhum equipamento cadastrado.' ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <div id="footer"></div>

    <script defer src="src/script/header.js"></script>
    <script>
    async function includeHTML(id, file) {
        const el = document.getElementById(id);
        const response = await fetch(file);
        el.innerHTML = await response.text();
        if (id === "header" && window.__initHeader) window.__initHeader();
    }
    includeHTML("header", "headerAdmin.html");
    includeHTML("footer", "footer.html");
    </script>
    <?php include 'theme-toggle.html'; ?>
    <script defer src="src/script/theme-toggle.js"></script>
</body>
</html>