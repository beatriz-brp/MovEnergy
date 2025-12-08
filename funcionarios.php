<?php
include_once("conexao.php");

// Processar exclusão
if(isset($_GET['delete'])) {
    $cod_func = intval($_GET['delete']);
    $stmt = $mysqli->prepare("DELETE FROM funcionario WHERE cod_func = ?");
    $stmt->bind_param("i", $cod_func);
    $stmt->execute();
    $stmt->close();
    header("Location: funcionarios.php");
    exit;
}

// Buscar funcionários
$pesquisa = $_GET['pesquisa'] ?? '';
if($pesquisa) {
    $stmt = $mysqli->prepare("SELECT * FROM funcionario WHERE nm_func LIKE ? OR cpf_func LIKE ? OR mail_func LIKE ? ORDER BY nm_func ASC");
    $param = "%$pesquisa%";
    $stmt->bind_param("sss", $param, $param, $param);
} else {
    $stmt = $mysqli->prepare("SELECT * FROM funcionario ORDER BY nm_func ASC");
}
$stmt->execute();
$result = $stmt->get_result();
$funcionarios = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Funcionários - MovEnergy</title>
    <link rel="stylesheet" href="src/styles/header.css">
    <link rel="stylesheet" href="src/styles/footer.css">
    <link rel="stylesheet" href="src/styles/clientes-list.css">
    <link rel="shortcut icon" type="imagex/png" href="src/img/logo_energy.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="src/styles/style.css">
</head>
<body>
    <div id="header"></div>

    <main>
        <div class="page-header">
            <h1 class="title">Gerenciamento de Funcionários</h1>
        </div>
        
        <div class="actions-container">
            <a href="formfuncionario.php" class="btn-novo-cliente">
                <i class="fas fa-user-tie"></i> Novo Funcionário
            </a>
            
            <form action="funcionarios.php" method="get" class="search-form">
                <input type="text" 
                       placeholder="🔍 Pesquisar por nome, CPF ou email..." 
                       name="pesquisa" 
                       value="<?= htmlspecialchars($pesquisa) ?>" 
                       class="search-input">
                <button type="submit" class="btn-search">Pesquisar</button>
                <?php if($pesquisa): ?>
                    <a href="funcionarios.php" class="btn-clear">Limpar</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h2>Lista de Funcionários</h2>
                <span class="total-count"><?= count($funcionarios) ?> funcionário(s)</span>
            </div>
            
            <?php if(count($funcionarios) > 0): ?>
                <table class="clients-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>CPF</th>
                            <th>Email</th>
                            <th>Data Nascimento</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($funcionarios as $func): 
                            $cpf_formatado = substr($func['cpf_func'], 0, 3) . '.' . substr($func['cpf_func'], 3, 3) . '.' . substr($func['cpf_func'], 6, 3) . '-' . substr($func['cpf_func'], 9, 2);
                            $data_nascimento = date('d/m/Y', strtotime($func['dt_nasci']));
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($func['cod_func']) ?></td>
                            <td><?= htmlspecialchars($func['nm_func']) ?></td>
                            <td><?= htmlspecialchars($cpf_formatado) ?></td>
                            <td><?= htmlspecialchars($func['mail_func'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($data_nascimento) ?></td>
                            <td>
                                <div class="actions-cell">
                                    <a href="formfuncionario.php?cod_func=<?= $func['cod_func'] ?>" class="btn-action btn-edit">Editar</a>
                                    <a href="funcionarios.php?delete=<?= $func['cod_func'] ?>" 
                                       class="btn-action btn-delete"
                                       onclick="return confirm('Deseja realmente excluir este funcionário?')">Excluir</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-results">
                    <div class="no-results-icon">👔</div>
                    <p class="no-results-text">
                        <?= $pesquisa ? 'Nenhum funcionário encontrado para "' . htmlspecialchars($pesquisa) . '"' : 'Nenhum funcionário cadastrado.' ?>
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