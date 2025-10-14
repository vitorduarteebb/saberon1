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
            height: 100vh;
            display: flex;
            overflow: hidden;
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
            background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('PRÉDIOS.png?cache=<?= microtime(true) ?>') no-repeat center center;
            background-size: cover;
            opacity: 1;
            z-index: 1;
        }

        /* lua removida */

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
            font-size: 1rem;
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

        /* Responsive */
        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }

            .left-section {
                flex: 0 0 40%;
            }

            .right-section {
                flex: 0 0 60%;
            }

            .moon {
                width: 80px;
                height: 80px;
            }
        }
    </style>
</head>
<body>
    <!-- Left Section - Background -->
    <div class="left-section">
        <div class="cityscape"></div>
        <div class="moon"></div>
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

            <!-- Login Form -->
            <form id="form-login" action="index.php" method="POST">
                <div class="form-group">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="Digite seu e-mail" required>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Senha</label>
                    <input type="password" id="password" name="password" class="form-input" placeholder="Digite sua senha" required>
                </div>

                <div class="remember-me">
                    <input type="checkbox" id="remember" class="checkbox">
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
