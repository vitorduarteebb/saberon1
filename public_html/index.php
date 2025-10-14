<?php
// Diagnóstico temporário de erro em produção
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/cache/php_errors.log');
error_reporting(E_ALL);

ob_start(); // Iniciar buffer de output

// Carregamento resiliente do init
$initCandidates = [
    __DIR__ . '/config/init.php',           // public_html/config/init.php
    __DIR__ . '/../config/init.php',        // public_html/../config/init.php
    __DIR__ . '/sistema/config/init.php',   // public_html/sistema/config/init.php
];

$initLoaded = false;
foreach ($initCandidates as $candidate) {
    if (file_exists($candidate)) {
        require_once $candidate;
        $initLoaded = true;
        break;
    }
}

if (!$initLoaded) {
    http_response_code(500);
    echo 'Erro crítico: arquivo de inicialização não encontrado. Verifique se "public_html/config/init.php" existe e foi enviado.';
    error_log('Init não encontrado. Tentativas: ' . implode(', ', $initCandidates));
    exit;
}

// Se já estiver logado, redirecionar para dashboard
if (isLoggedIn()) {
    ob_clean();
    header('Location: dashboard.php');
    exit;
}

// Processar login
$error = '';
if ($_POST) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Debug: Log da tentativa de login
    error_log("Tentativa de login: " . $email);
    
    try {
        if (login($email, $password)) {
            // Debug: verificar se sessão foi criada
            error_log("Login bem-sucedido, redirecionando para dashboard");
            error_log("Sessão criada: user_id=" . ($_SESSION['user_id'] ?? 'não definido'));
            
            // Limpar buffer de output antes do redirect
            ob_clean();
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Credenciais inválidas. Verifique seu email e senha.';
            error_log("Login falhou para: " . $email);
        }
    } catch (Exception $e) {
        $error = 'Erro no sistema de login: ' . $e->getMessage();
        error_log("Erro de login: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saber On – Login</title>
    <link rel="icon" href="public/LOGO SABER ON - AZUL.png" type="image/png">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100dvh;
            display: flex;
            overflow: hidden;
            -webkit-tap-highlight-color: transparent;
        }

        /* Left Section - Background */
        .left-section {
            flex: 0 0 60%;
            background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460);
            position: relative;
            overflow: hidden;
        }

        .cityscape {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            /* Reduzir filtro para deixar a imagem mais clara */
            background: linear-gradient(rgba(0,0,0,0.18), rgba(0,0,0,0.18)), url('PRÉDIOS.png?cache=<?= microtime(true) ?>') no-repeat center center;
            background-size: cover;
            opacity: 1;
            z-index: 1;
        }


        .copyright {
            position: absolute;
            bottom: 20px;
            left: 20px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.8rem;
        }

        /* Right Section - Login Form */
        .right-section {
            flex: 0 0 40%;
            background: #1a1a1a;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
        }

        .logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo-text { display:none; }
        .logo-img { height: 105px; width: auto; display:block; margin: 0 auto 0.5rem auto; }

        .logo-switch {
            display: inline-flex;
            align-items: center;
            background: #3b82f6;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .switch-handle {
            width: 20px;
            height: 20px;
            background: white;
            border-radius: 50%;
            margin-left: 0.5rem;
            position: relative;
        }

        .switch-handle::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 8px;
            height: 8px;
            background: #3b82f6;
            border-radius: 50%;
        }

        /* Navigation Tabs */
        .nav-tabs {
            display: flex;
            margin-bottom: 2rem;
            border-bottom: 1px solid #374151;
        }

        .nav-tab {
            padding: 0.75rem 1rem;
            color: #9ca3af;
            text-decoration: none;
            font-weight: 500;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
        }

        .nav-tab.active {
            color: #60a5fa;
            border-bottom-color: #60a5fa;
        }

        .nav-tab:hover {
            color: white;
        }

        /* Form */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            color: #e5e7eb;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            background: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.5rem;
            color: white;
            font-size: 16px; /* evita zoom no iOS */
            transition: border-color 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: #60a5fa;
        }

        .form-input::placeholder {
            color: #9ca3af;
        }

        /* Remember Me */
        .remember-me {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
        }

        .checkbox {
            width: 18px;
            height: 18px;
            background: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.25rem;
            margin-right: 0.75rem;
            cursor: pointer;
            position: relative;
        }

        .checkbox:checked {
            background: #60a5fa;
            border-color: #60a5fa;
        }

        .checkbox:checked::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .checkbox-label {
            color: #e5e7eb;
            font-size: 0.9rem;
            cursor: pointer;
        }

        /* Login Button */
        .login-btn {
            width: 100%;
            padding: 0.875rem 1rem;
            background: #000000;
            color: white;
            border: none;
            border-radius: 0.5rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-bottom: 1rem;
        }

        .login-btn:hover {
            background: #1a1a1a;
        }

        /* Forgot Password */
        .forgot-password {
            text-align: center;
        }

        .forgot-password a {
            color: #60a5fa;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .forgot-password a:hover {
            text-decoration: underline;
        }

        /* Error Message */
        .error-message {
            color: #f87171;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            text-align: center;
            padding: 0.5rem;
            background: rgba(248, 113, 113, 0.1);
            border-radius: 0.5rem;
            border: 1px solid rgba(248, 113, 113, 0.2);
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                flex-direction: column;
                overflow: auto; /* permite rolar com barra/URL iOS */
            }

            .left-section {
                flex: 0 0 auto;
                height: 32vh; /* banner curto no topo */
            }

            .copyright { display:none; }

            .right-section {
                flex: 0 0 auto;
                min-height: 68vh;
                padding: 1.25rem;
            }

            .login-container { max-width: 480px; margin: 0 auto; }

            .logo { margin-bottom: 1.25rem; }
            .logo-img { height: 72px; }

            .nav-tabs { gap: .5rem; margin-bottom: 1.25rem; }
            .nav-tab { padding: .75rem .5rem; font-size: .95rem; }

            .form-group { margin-bottom: 1rem; }
            .login-btn { padding: 0.9rem 1rem; font-size: 1rem; }
        }
    </style>
</head>
<body>
    <!-- Left Section - Background -->
    <div class="left-section">
        <div class="cityscape"></div>
        <div class="copyright">
            Copyright © 2025 - Saber<br>
            Todos os direitos reservados
        </div>
    </div>

    <!-- Right Section - Login Form -->
    <div class="right-section">
        <div class="login-container">
            <!-- Logo -->
            <div class="logo">
                <?php $logoRelPath = 'public/LOGO SABER ON - AZUL.png'; $logoExists = file_exists($logoRelPath) || file_exists(__DIR__ . '/' . $logoRelPath); ?>
                <?php if ($logoExists): ?>
                    <img src="<?= $logoRelPath ?>" alt="Saber ON" class="logo-img">
                <?php else: ?>
                    <div class="logo-text">Saber</div>
                    <div class="logo-switch">ON<div class="switch-handle"></div></div>
                <?php endif; ?>
            </div>

            <!-- Navigation Tabs -->
            <div class="nav-tabs">
                <a href="#" class="nav-tab active" id="tab-login">Acessar sua conta</a>
                <a href="#" class="nav-tab" id="tab-register">Crie sua conta</a>
            </div>

            <!-- Error Message -->
            <?php if ($error): ?>
            <div class="error-message" style="background: #dc3545; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; text-align: center;">
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form id="form-login" method="POST">
                <div class="form-group">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="Digite seu e-mail" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Senha</label>
                    <input type="password" id="password" name="password" class="form-input" placeholder="Digite sua senha" required>
                </div>

                <div class="remember-me">
                    <input type="checkbox" id="remember" name="remember" class="checkbox">
                    <label for="remember" class="checkbox-label">Lembrar de mim</label>
                </div>

                <button type="submit" class="login-btn">Entrar</button>
            </form>

            <!-- Register Form -->
            <form id="form-register" method="POST" action="register.php" style="display:none;">
                <div class="form-group">
                    <label for="reg_name" class="form-label">Nome</label>
                    <input type="text" id="reg_name" name="name" class="form-input" placeholder="Digite seu nome" required>
                </div>

                <div class="form-group">
                    <label for="reg_email" class="form-label">E-mail</label>
                    <input type="email" id="reg_email" name="email" class="form-input" placeholder="Digite seu e-mail" required>
                </div>

                <div class="form-group">
                    <label for="reg_password" class="form-label">Senha</label>
                    <input type="password" id="reg_password" name="password" class="form-input" placeholder="Crie uma senha" required>
                </div>

                <div class="form-group">
                    <label for="reg_password_confirm" class="form-label">Confirmar senha</label>
                    <input type="password" id="reg_password_confirm" name="password_confirmation" class="form-input" placeholder="Repita a senha" required>
                </div>

                <button type="submit" class="login-btn">Criar conta</button>
            </form>

            <div class="forgot-password">
                <a href="#">Esqueceu sua senha?</a>
            </div>
        </div>
    </div>

    <script>
    // Tabs: Login vs Registro
    (function(){
        const tabLogin = document.getElementById('tab-login');
        const tabRegister = document.getElementById('tab-register');
        const formLogin = document.getElementById('form-login');
        const formRegister = document.getElementById('form-register');

        function activate(tab){
            if(tab === 'login'){
                tabLogin.classList.add('active');
                tabRegister.classList.remove('active');
                formLogin.style.display = '';
                formRegister.style.display = 'none';
            } else {
                tabRegister.classList.add('active');
                tabLogin.classList.remove('active');
                formLogin.style.display = 'none';
                formRegister.style.display = '';
            }
        }

        if(tabLogin && tabRegister){
            tabLogin.addEventListener('click', function(e){ e.preventDefault(); activate('login'); });
            tabRegister.addEventListener('click', function(e){ e.preventDefault(); activate('register'); });
        }
    })();
    </script>
</body>
</html>