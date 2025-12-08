<?php
$mail_cli = $_GET['mail_cli'] ?? ''; // Pegar o email da URL
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Esqueci Minha Senha</title>
    <link rel="stylesheet" href="src/styles/header.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="src/styles/forgot-password.css">
    <link rel="stylesheet" href="src/styles/style.css">
</head>
<body>
    <div id="cursor" aria-hidden="true"></div>
    <link rel="stylesheet" href="src/styles/cursor.css">
    <script src="src/script/cursor.js"></script>
    <div id="header"></div>
    
    <div class="container">
        <div class="form-box">
            <h1>Esqueci Minha Senha</h1>
            <p>Digite seu e-mail cadastrado para receber o código de recuperação</p>
            
            <form id="forgotPasswordForm" method="POST" action="send-reset-code.php">
                <div class="input-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($mail_cli) ?>" required placeholder="seu@email.com">
                </div>
                <button type="submit" class="btn-primary">Enviar Código</button>
            </form>
            
            <div class="back-to-login">
                <a href="login.php">Voltar para o login</a>
            </div>
        </div>
    </div>
    
    <div id="footer"></div>
    
    <script>
        async function includeHTML(id, file) {
            const el = document.getElementById(id);
            const response = await fetch(file);
            const html = await response.text();
            el.innerHTML = html;
        }
        includeHTML("header", "header.html");
        includeHTML("footer", "footer.html"); 
    </script>
    <?php include 'theme-toggle.html'; ?>
    <script defer src="src/script/theme-toggle.js"></script>
</body>
</html>