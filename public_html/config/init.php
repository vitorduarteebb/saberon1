<?php
// Inicialização do sistema
// Reforço de sessão para produção (evita perda de sessão e loops de redirect)
if (session_status() === PHP_SESSION_NONE) {
    // Caminho de sessão dedicado e gravável
    $sessionDir = __DIR__ . '/../cache/sessions';
    if (!is_dir($sessionDir)) {
        @mkdir($sessionDir, 0755, true);
    }
    if (is_dir($sessionDir) && is_writable($sessionDir)) {
        ini_set('session.save_path', $sessionDir);
    }

    // Parâmetros de cookie
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_secure', $isHttps ? '1' : '0');
    ini_set('session.cookie_samesite', 'Lax');

    // Garante path do cookie como raiz
    $params = session_get_cookie_params();
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => $params['domain'] ?? '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    // Nome custom para evitar conflito de caminhos antigos
    session_name('SABERSESSID');
    session_start();
}

// Incluir configuração do banco
require_once __DIR__ . '/database.php';

// Função para verificar login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Função para verificar se é admin
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Função para fazer login
function login($email, $password) {
    global $pdo;
    
    try {
        error_log("Tentativa de login para: " . $email);
        
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            error_log("Usuário não encontrado: " . $email);
            return false;
        }
        
        error_log("Usuário encontrado: " . $user['name']);
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            // Garante persistência do cookie de sessão antes do redirect
            if (function_exists('session_regenerate_id')) {
                session_regenerate_id(true);
            }
            session_write_close();
            error_log("Login bem-sucedido para: " . $email);
            return true;
        } else {
            error_log("Senha incorreta para: " . $email);
            return false;
        }
    } catch (Exception $e) {
        error_log("Erro na função login: " . $e->getMessage());
        return false;
    }
}

// Função para fazer logout
function logout() {
    session_destroy();
    header('Location: login-vitrine.php');
    exit;
}

// Função para obter dados do usuário atual
function getCurrentUser() {
    if (!isLoggedIn()) return null;
    
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'email' => $_SESSION['user_email'],
        'role' => $_SESSION['user_role']
    ];
}
?>
