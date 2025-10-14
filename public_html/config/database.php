<?php
// Configuração do banco de dados
// Detecta se está rodando localmente ou na Hostinger
$isLocal = (isset($_SERVER['HTTP_HOST']) && (
            strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || 
            strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false ||
            strpos($_SERVER['HTTP_HOST'], 'xampp') !== false));

// Preferir variáveis de ambiente (compatível com Laravel .env)
$envDriver   = getenv('DB_CONNECTION') ?: getenv('MYSQL_DRIVER');
$envHost     = getenv('DB_HOST');
$envPort     = getenv('DB_PORT');
$envName     = getenv('DB_DATABASE');
$envUser     = getenv('DB_USERNAME');
$envPass     = getenv('DB_PASSWORD');

if ($envDriver && strtolower($envDriver) === 'mysql' && $envHost && $envName && $envUser !== false) {
    $host = $envHost . (!empty($envPort) ? (":" . $envPort) : '');
    $dbname = $envName;
    $username = $envUser;
    $password = $envPass ?: '';
} else if ($isLocal) {
    // Defaults locais (XAMPP/WAMP)
    $host = '127.0.0.1';
    $dbname = 'saberon';
    $username = 'root';
    $password = '';
} else {
    // Produção (Hostinger) - credenciais fornecidas
    $host = 'localhost';
    $dbname = 'u494944867_saberon2';
    $username = 'u494944867_admin';
    $password = 'Blade1411@20';
}

try {
    // Tenta MySQL primeiro
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Fallback para SQLite usando o banco do Laravel
    $sqlitePath = realpath(__DIR__ . '/../../database/database.sqlite');
    if ($sqlitePath === false) {
        // Se o arquivo não existir, tenta criar
        $sqlitePath = __DIR__ . '/../../database/database.sqlite';
        @mkdir(dirname($sqlitePath), 0777, true);
        if (!file_exists($sqlitePath)) {
            @touch($sqlitePath);
        }
    }

    try {
        $pdo = new PDO('sqlite:' . $sqlitePath);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        // Garantir integridade referencial no SQLite
        $pdo->exec('PRAGMA foreign_keys = ON');

        // Criar tabelas mínimas se não existirem (compat com SQL legado)
        $pdo->exec("CREATE TABLE IF NOT EXISTS vitrines (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nome TEXT NOT NULL,
            status TEXT DEFAULT 'draft',
            ordem INTEGER DEFAULT 0,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP,
            updated_at TEXT DEFAULT CURRENT_TIMESTAMP
        )");
        $pdo->exec("CREATE TABLE IF NOT EXISTS vitrine_produtos (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            vitrine_id INTEGER NOT NULL,
            produto_id INTEGER,
            produto_nome TEXT NOT NULL,
            produto_tipo TEXT,
            conteudos_count INTEGER DEFAULT 0,
            status TEXT DEFAULT 'published',
            ordem INTEGER DEFAULT 0,
            created_at TEXT DEFAULT CURRENT_TIMESTAMP,
            updated_at TEXT,
            FOREIGN KEY(vitrine_id) REFERENCES vitrines(id) ON DELETE CASCADE
        )");
        $pdo->exec("CREATE TABLE IF NOT EXISTS produto_configuracoes (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            produto_id INTEGER NOT NULL,
            miniatura_url TEXT,
            cor_destaque TEXT DEFAULT '#ff6b9d',
            created_at TEXT DEFAULT CURRENT_TIMESTAMP,
            updated_at TEXT,
            FOREIGN KEY(produto_id) REFERENCES vitrine_produtos(id) ON DELETE CASCADE
        )");
    } catch (PDOException $e2) {
        die('Erro na conexão (MySQL e SQLite): ' . $e->getMessage() . ' | ' . $e2->getMessage());
    }
}
?>
