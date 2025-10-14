<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Login - Saber ON</title>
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
            background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('<?php echo e(asset("PRÉDIOS.png")); ?>') no-repeat center center;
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
        .logo-img { height: 35px; width: auto; display:block; margin: 0 auto 0.5rem auto; }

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
            }

            .left-section {
                flex: 0 0 40%;
            }

            .right-section {
                flex: 0 0 60%;
            }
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
                <?php if(file_exists(public_path('LOGO SABER ON - AZUL.png'))): ?>
                    <img src="<?php echo e(asset('LOGO SABER ON - AZUL.png')); ?>" alt="Saber ON" class="logo-img">
                <?php else: ?>
                    <div class="logo-text">Saber</div>
                    <div class="logo-switch">ON<div class="switch-handle"></div></div>
                <?php endif; ?>
            </div>

            <!-- Navigation Tabs -->
            <div class="nav-tabs">
                <a href="#" class="nav-tab active">Acessar sua conta</a>
            </div>

            <!-- Error Message -->
            <?php if($errors->any()): ?>
            <div class="error-message" style="background: #dc3545; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; text-align: center;">
                <?php echo e($errors->first()); ?>

            </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
            <div class="error-message" style="background: #dc3545; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; text-align: center;">
                <?php echo e(session('error')); ?>

            </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="Digite seu e-mail" required value="<?php echo e(old('email')); ?>">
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

            <div class="forgot-password">
                <a href="#">Esqueceu sua senha?</a>
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH C:\Users\oem\OneDrive\Área de Trabalho\saberon2\resources\views\auth\login.blade.php ENDPATH**/ ?>