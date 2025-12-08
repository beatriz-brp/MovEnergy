<?php
include_once("conexao.php");

// Processar exclusão
if(isset($_GET['delete'])) {
    $cod_cli = intval($_GET['delete']);
    $stmt = $mysqli->prepare("DELETE FROM cliente WHERE cod_cli = ?");
    $stmt->bind_param("i", $cod_cli);
    $stmt->execute();
    $stmt->close();
    header("Location: clientes.php");
    exit;
}

// Buscar clientes
$pesquisa = $_GET['pesquisa'] ?? '';
if($pesquisa) {
    $stmt = $mysqli->prepare("SELECT * FROM cliente WHERE nm_cli LIKE ? ORDER BY nm_cli ASC");
    $param = "%$pesquisa%";
    $stmt->bind_param("s", $param);
} else {
    $stmt = $mysqli->prepare("SELECT * FROM cliente ORDER BY nm_cli ASC");
}
$stmt->execute();
$result = $stmt->get_result();
$clientes = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Clientes - MovEnergy</title>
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
            <h1 class="title">Gerenciamento de Clientes</h1>
        </div>
        
        <div class="actions-container">
            <a href="formcliente.php" class="btn-novo-cliente">Cadastrar Novo Cliente</a>
            
            <form action="clientes.php" method="get" class="search-form">
                <input type="text" 
                       placeholder="🔍 Pesquisar por nome..." 
                       name="pesquisa" 
                       value="<?= htmlspecialchars($pesquisa) ?>" 
                       class="search-input">
                <button type="submit" class="btn-search">Pesquisar</button>
                <?php if($pesquisa): ?>
                    <a href="clientes.php" class="btn-clear">Limpar</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h2>Lista de Clientes</h2>
                <span class="total-count"><?= count($clientes) ?> cliente(s)</span>
            </div>
            
            <?php if(count($clientes) > 0): ?>
                <table class="clients-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>CPF</th>
                            <th>Telefone</th>
                            <th>Email</th>
                            <th>Aptidão</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($clientes as $cliente): ?>
                        <tr>
                            <td><?= htmlspecialchars($cliente['cod_cli']) ?></td>
                            <td><?= htmlspecialchars($cliente['nm_cli']) ?></td>
                            <td><?= htmlspecialchars($cliente['cpf_cli']) ?></td>
                            <td><?= htmlspecialchars($cliente['tel_cli']) ?></td>
                            <td><?= htmlspecialchars($cliente['mail_cli']) ?></td>
                            <td>
                                <span class="badge-aptidao <?= $cliente['ie_aptidao'] == 'S' ? 'badge-apto' : 'badge-inapto' ?>">
                                    <?= $cliente['ie_aptidao'] == 'S' ? 'Apto' : 'Inapto' ?>
                                </span>
                            </td>
                            <td>
                                <div class="actions-cell">
                                    <a href="formcliente.php?cod_cli=<?= $cliente['cod_cli'] ?>" class="btn-action btn-edit">Editar</a>
                                    <a href="clientes.php?delete=<?= $cliente['cod_cli'] ?>" 
                                       class="btn-action btn-delete"
                                       onclick="return confirm('Deseja realmente excluir este cliente?')">Excluir</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-results">
                    <div class="no-results-icon">🔍</div>
                    <p class="no-results-text">
                        <?= $pesquisa ? 'Nenhum cliente encontrado para "' . htmlspecialchars($pesquisa) . '"' : 'Nenhum cliente cadastrado.' ?>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <div id="footer"></div>

    <script defer src="src/script/header.js"></script>
    <script defer src="src/script/footer.js"></script>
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