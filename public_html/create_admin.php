<?php
// Utilitário temporário para criar/atualizar um usuário admin
// Use uma vez e REMOVA este arquivo depois.

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/config/database.php';

$email = isset($_GET['email']) && filter_var($_GET['email'], FILTER_VALIDATE_EMAIL)
    ? $_GET['email']
    : 'admin@saberon.com';

$password = isset($_GET['password']) && strlen($_GET['password']) >= 6
    ? $_GET['password']
    : 'admin123';

$name = isset($_GET['name']) && strlen(trim($_GET['name'])) > 0
    ? trim($_GET['name'])
    : 'Administrador';

$role = 'admin';

try {
    // Garante existência da tabela users
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin','aluno','revendedor') DEFAULT 'aluno',
        phone VARCHAR(20),
        status VARCHAR(20) DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // Tenta localizar usuário existente
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $existing = $stmt->fetch();

    if ($existing) {
        $stmt = $pdo->prepare('UPDATE users SET name = ?, password = ?, role = ?, status = ? WHERE id = ?');
        $stmt->execute([
            $name,
            password_hash($password, PASSWORD_DEFAULT),
            $role,
            'active',
            $existing['id']
        ]);
        $msg = 'Usuário admin atualizado com sucesso.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role, status) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([
            $name,
            $email,
            password_hash($password, PASSWORD_DEFAULT),
            $role,
            'active'
        ]);
        $msg = 'Usuário admin criado com sucesso.';
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => true,
        'message' => $msg,
        'login' => [
            'email' => $email,
            'password' => $password
        ]
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
} catch (Exception $e) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
?>


