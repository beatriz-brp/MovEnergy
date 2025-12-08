<?php
include_once("conexao.php");

// Processar exclusão
if(isset($_GET['delete'])) {
    $cd_marca = intval($_GET['delete']);
    $stmt = $mysqli->prepare("DELETE FROM marca WHERE cd_marca = ?");
    $stmt->bind_param("i", $cd_marca);
    $stmt->execute();
    $stmt->close();
    header("Location: marcas.php");
    exit;
}

// Buscar marcas
$pesquisa = $_GET['pesquisa'] ?? '';
if($pesquisa) {
    $stmt = $mysqli->prepare("SELECT * FROM marca WHERE ds_marca LIKE ? ORDER BY ds_marca ASC");
    $param = "%$pesquisa%";
    $stmt->bind_param("s", $param);
} else {
    $stmt = $mysqli->prepare("SELECT * FROM marca ORDER BY ds_marca ASC");
}
$stmt->execute();
$result = $stmt->get_result();
$marcas = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Marcas - MovEnergy</title>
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
            <h1 class="title">Gerenciamento de Marcas</h1>
        </div>
        
        <div class="actions-container">
            <a href="formmarca.php" class="btn-novo-cliente">🏷️ Cadastrar Nova Marca</a>
            
            <form action="marcas.php" method="get" class="search-form">
                <input type="text" 
                       placeholder="🔍 Pesquisar por nome..." 
                       name="pesquisa" 
                       value="<?= htmlspecialchars($pesquisa) ?>" 
                       class="search-input">
                <button type="submit" class="btn-search">Pesquisar</button>
                <?php if($pesquisa): ?>
                    <a href="marcas.php" class="btn-clear">Limpar</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h2>Lista de Marcas</h2>
                <span class="total-count"><?= count($marcas) ?> marca(s)</span>
            </div>
            
            <?php if(count($marcas) > 0): ?>
                <table class="clients-table">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nome da Marca</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($marcas as $marca): ?>
                        <tr>
                            <td><?= htmlspecialchars($marca['cd_marca']) ?></td>
                            <td><?= htmlspecialchars($marca['ds_marca']) ?></td>
                            <td>
                                <div class="actions-cell">
                                    <a href="formmarca.php?cd_marca=<?= $marca['cd_marca'] ?>" class="btn-action btn-edit">Editar</a>
                                    <a href="marcas.php?delete=<?= $marca['cd_marca'] ?>" 
                                       class="btn-action btn-delete"
                                       onclick="return confirm('Deseja realmente excluir esta marca?')">Excluir</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-results">
                    <div class="no-results-icon">🏷️</div>
                    <p class="no-results-text">
                        <?= $pesquisa ? 'Nenhuma marca encontrada para "' . htmlspecialchars($pesquisa) . '"' : 'Nenhuma marca cadastrada.' ?>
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