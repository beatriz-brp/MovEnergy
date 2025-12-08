<?php
// Inicia a sessão no topo para poder acessar e exibir mensagens de erro
if (!isset($_SESSION)) {
    session_start();
}

// Lógica para capturar a mensagem de erro da URL (se houver)
$error_message = '';
if (isset($_GET['error'])) {
    switch($_GET['error']) {
        case 'empty_data':
        case 'invalid_credentials':
            $error_message = 'Email ou senha incorretos. Tente novamente.';
            break;
        case 'server_error':
            $error_message = 'Ocorreu um erro no servidor. Tente novamente mais tarde.';
            break;
        default:
            $error_message = 'Ocorreu um erro desconhecido.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MovEnergy - Entrar/Cadastrar</title>
    <link rel="stylesheet" href="src/styles/login.css">
    <link rel="stylesheet" href="src/styles/header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="icon" href="src/img/logo_energy.png" type="image/x-icon">
    <link rel="stylesheet" href="src/styles/style.css">
</head>

<body> 
     <div id="cursor" aria-hidden="true"></div>
    <link rel="stylesheet" href="src/styles/cursor.css">
    <script src="src/script/cursor.js"></script>
    <script defer src="src/script/header.js"></script>
    <div id="header"></div>
    
    <div class="particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>

    <div class="main-container" id="mainContainer">
        
        <div class="welcome-panel" id="loginWelcome">
            <div class="welcome-content">
                <div class="logo">
                    <div class="logo-icon"><i class="fa-solid fa-bolt"></i></div>
                </div>
                <h1 class="welcome-title">Bem-vindo de volta!</h1>
                <p class="welcome-subtitle">
                    Entre na sua conta para acessar todas as funcionalidades do <strong>MovEnergy</strong>
                </p>
                <!-- <div class="mode-switch"> -->
                    <!-- <p class="switch-text">Não tem uma conta?</p> -->
                    <!-- <button class="switch-btn" onclick="switchMode('signup')"> -->
                        <!-- Cadastre-se -->
                    <!-- </button> -->
                <!-- </div> -->
            </div>
        </div>

        <div class="welcome-panel signup-welcome hidden" id="signupWelcome">
            </div>

        <div class="form-panel">
            <div class="form-container" id="loginForm">
                
                <div class="mobile-logo">
                    <div class="logo">
                        <div class="logo-icon"><i class="fa-solid fa-bolt"></i></div>
                    </div>
                    <h2 class="brand-name">MovEnergy</h2>
                </div>

                <div class="form-header">
                    <h3 class="form-title">Entrar</h3>
                    <p class="form-subtitle">Acesse sua conta</p>
                </div>
                
                <?php if (!empty($error_message)): ?>
                    <div style="color: var(--error); background: rgba(239, 68, 68, 0.1); border: 1px solid var(--error); padding: 10px; border-radius: 5px; margin-bottom: 20px; font-size: 0.9em;">
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>

                <form id="loginFormElement" action="login_process.php" method="POST">
                    
                    <div class="form-group">
                        <label for="loginEmail">Email</label>
                        <div class="input-wrapper">
                            <input type="email" id="loginEmail" name="email" class="form-input" placeholder="seu@email.com" required>
                            <span class="input-icon">@</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="loginPassword">Senha</label>
                        <div class="input-wrapper">
                            <input type="password" id="loginPassword" name="senha" class="form-input" placeholder="••••••••" required>
                            <span class="input-icon password-toggle" onclick="togglePassword('loginPassword')">
                                <i class="fa-solid fa-eye"></i>
                            </span>
                        </div>
                    </div>

                    <div class="form-options">
                        <div class="checkbox-group">
                            <input type="checkbox" id="rememberMe" class="checkbox">
                            <label for="rememberMe" class="checkbox-label">Lembrar-me</label>
                        </div>
                        <a href="forgot-password.php">Esqueci minha senha</a>
                    </div>

                    <button type="submit" class="submit-btn" id="loginBtn">
                        <span class="btn-text">Entrar</span>
                    </button>
                </form>
                
                <!-- Ideia para implementaçôes futuras -->
                <!-- <div class="divider">
                    <span class="divider-text">ou</span>
                </div>

                <button class="google-btn" onclick="handleGoogleLogin()">
                    <span>Continuar com Google</span>
                </button> -->

                <!-- <div class="mobile-switch hidden"> -->
                    <!-- <p>Não tem uma conta? <a href="#" onclick="switchMode('signup')">Cadastre-se</a></p> -->
                <!-- </div> -->
            </div>

            <div class="form-container hidden" id="signupForm"></div>
        </div>
    </div>

    <div class="toast-container" id="toastContainer"></div>
    <script>
        async function includeHTML(id, file) {
            const el = document.getElementById(id);
            const response = await fetch(file);
            const html = await response.text();
            el.innerHTML = html;
        }

        includeHTML("header", "header.html");
    </script>
    <script src="src/scripts/login.js"></script>
    <?php include 'theme-toggle.html'; ?>
    <script defer src="src/script/theme-toggle.js"></script>
    </body>

</html>