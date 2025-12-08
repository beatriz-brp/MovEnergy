<?php
// CORREÇÃO: Adicionar session_start() no início do arquivo
session_start();
include_once("conexao.php");

// Processar exclusão
if(isset($_GET['delete'])) {
    $id_plano = intval($_GET['delete']);
    
    // Verificar se plano está sendo usado em matrículas
    $stmt = $mysqli->prepare("SELECT COUNT(*) as total FROM matricula WHERE id_plano = ?");
    $stmt->bind_param("i", $id_plano);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    
    if($row['total'] > 0) {
        $_SESSION['erro'] = "Não é possível deletar este plano, pois está vinculado a matrículas!";
    } else {
        $stmt = $mysqli->prepare("DELETE FROM plano WHERE id_plano = ?");
        $stmt->bind_param("i", $id_plano);
        $stmt->execute();
        $stmt->close();
        $_SESSION['sucesso'] = "Plano deletado com sucesso!";
    }
    header("Location: planos.php");
    exit;
}

// Buscar planos
$pesquisa = $_GET['pesquisa'] ?? '';
if($pesquisa) {
    $stmt = $mysqli->prepare("SELECT * FROM plano WHERE nm_plano LIKE ? OR val_plano LIKE ? ORDER BY nm_plano ASC");
    $param = "%$pesquisa%";
    $stmt->bind_param("ss", $param, $param);
} else {
    $stmt = $mysqli->prepare("SELECT * FROM plano ORDER BY nm_plano ASC");
}
$stmt->execute();
$result = $stmt->get_result();
$planos = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$sucesso = $_SESSION['sucesso'] ?? null;
$erro = $_SESSION['erro'] ?? null;
unset($_SESSION['sucesso'], $_SESSION['erro']);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Planos - MovEnergy</title>
    <link rel="stylesheet" href="src/styles/header.css">
    <link rel="stylesheet" href="src/styles/footer.css">
    <link rel="stylesheet" href="src/styles/clientes-list.css">
    <link rel="shortcut icon" type="image/png" href="src/img/logo_energy.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="src/styles/style.css">
</head>
<body>
    <div id="header"></div>

    <main>
        <div class="page-header">
            <h1 class="title">Gerenciamento de Planos</h1>
        </div>

        <?php if($sucesso): ?>
        <div style="background: rgba(16, 185, 129, 0.1); border: 2px solid rgba(16, 185, 129, 0.5); color: #10b981; padding: 15px; border-radius: 10px; margin: 20px 30px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-check-circle"></i>
            <span><?= htmlspecialchars($sucesso) ?></span>
        </div>
        <?php endif; ?>

        <?php if($erro): ?>
        <div style="background: rgba(239, 68, 68, 0.1); border: 2px solid rgba(239, 68, 68, 0.5); color: #ef4444; padding: 15px; border-radius: 10px; margin: 20px 30px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-exclamation-circle"></i>
            <span><?= htmlspecialchars($erro) ?></span>
        </div>
        <?php endif; ?>
        
        <div class="actions-container">
            <a href="formplano.php" class="btn-novo-cliente">
                <i class="fas fa-crown"></i> Novo Plano
            </a>
            
            <form action="planos.php" method="get" class="search-form">
                <input type="text" 
                       placeholder="🔍 Pesquisar por nome..." 
                       name="pesquisa" 
                       value="<?= htmlspecialchars($pesquisa) ?>" 
                       class="search-input">
                <button type="submit" class="btn-search">Pesquisar</button>
                <?php if($pesquisa): ?>
                    <a href="planos.php" class="btn-clear">Limpar</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-container">
            <div class="table-header">
                <h2>Lista de Planos</h2>
                <span class="total-count"><?= count($planos) ?> plano(s)</span>
            </div>
            
            <?php if(count($planos) > 0): ?>
                <table class="clients-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Valor Mensal</th>
                            <th>Vigência</th>
                            <th>Desconto Máx</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($planos as $plano): ?>
                        <tr>
                            <td><?= htmlspecialchars($plano['id_plano']) ?></td>
                            <td><?= htmlspecialchars($plano['nm_plano']) ?></td>
                            <td>R$ <?= number_format($plano['val_plano'], 2, ',', '.') ?></td>
                            <td><?= htmlspecialchars($plano['vigencia_plano']) ?></td>
                            <td><?= htmlspecialchars($plano['desconto_max']) ?>%</td>
                            <td>
                                <div class="actions-cell">
                                    <a href="formplano.php?id_plano=<?= $plano['id_plano'] ?>" class="btn-action btn-edit">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <a href="planos.php?delete=<?= $plano['id_plano'] ?>" 
                                       class="btn-action btn-delete"
                                       onclick="return confirm('Deseja realmente excluir este plano?')">
                                        <i class="fas fa-trash"></i> Excluir
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-results">
                    <div class="no-results-icon">👑</div>
                    <p class="no-results-text">
                        <?= $pesquisa ? 'Nenhum plano encontrado para "' . htmlspecialchars($pesquisa) . '"' : 'Nenhum plano cadastrado.' ?>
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