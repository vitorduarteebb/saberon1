<?php
// Setup de conteúdo (cria/ajusta tabelas usadas em vitrines)
// Rode UMA VEZ e remova por segurança

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/config/database.php';

header('Content-Type: application/json; charset=utf-8');

function ensureTable(PDO $pdo, string $sqlCreate) {
    $pdo->exec($sqlCreate);
}

function ensureColumn(PDO $pdo, string $table, string $column, string $definition) {
    $stmt = $pdo->prepare("SHOW COLUMNS FROM `$table` LIKE ?");
    $stmt->execute([$column]);
    if (!$stmt->fetch()) {
        $pdo->exec("ALTER TABLE `$table` ADD COLUMN $definition");
    }
}

try {
    // Tabela vitrines
    ensureTable($pdo, "CREATE TABLE IF NOT EXISTS vitrines (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        status ENUM('published','draft','unlisted','hidden') DEFAULT 'draft',
        ordem INT DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Garantir colunas
    ensureColumn($pdo, 'vitrines', 'name', "`name` VARCHAR(255) NOT NULL");
    ensureColumn($pdo, 'vitrines', 'status', "`status` ENUM('published','draft','unlisted','hidden') DEFAULT 'draft'");
    ensureColumn($pdo, 'vitrines', 'ordem', "`ordem` INT DEFAULT 0");
    ensureColumn($pdo, 'vitrines', 'created_at', "`created_at` DATETIME DEFAULT CURRENT_TIMESTAMP");
    ensureColumn($pdo, 'vitrines', 'updated_at', "`updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");

    // Tabela vitrine_produtos
    ensureTable($pdo, "CREATE TABLE IF NOT EXISTS vitrine_produtos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        vitrine_id INT NOT NULL,
        produto_id INT NULL,
        produto_nome VARCHAR(255) NOT NULL,
        produto_tipo VARCHAR(100) NULL,
        conteudos_count INT DEFAULT 0,
        status ENUM('published','draft','unlisted','hidden') DEFAULT 'published',
        ordem INT DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        CONSTRAINT fk_vitrine_produtos_vitrine FOREIGN KEY (vitrine_id) REFERENCES vitrines(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    ensureColumn($pdo, 'vitrine_produtos', 'produto_id', "`produto_id` INT NULL");
    ensureColumn($pdo, 'vitrine_produtos', 'produto_tipo', "`produto_tipo` VARCHAR(100) NULL");
    ensureColumn($pdo, 'vitrine_produtos', 'conteudos_count', "`conteudos_count` INT DEFAULT 0");
    ensureColumn($pdo, 'vitrine_produtos', 'status', "`status` ENUM('published','draft','unlisted','hidden') DEFAULT 'published'");
    ensureColumn($pdo, 'vitrine_produtos', 'ordem', "`ordem` INT DEFAULT 0");
    ensureColumn($pdo, 'vitrine_produtos', 'created_at', "`created_at` DATETIME DEFAULT CURRENT_TIMESTAMP");
    ensureColumn($pdo, 'vitrine_produtos', 'updated_at', "`updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");

    // Tabela produto_configuracoes
    ensureTable($pdo, "CREATE TABLE IF NOT EXISTS produto_configuracoes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        produto_id INT NOT NULL,
        miniatura_url VARCHAR(500) NULL,
        cor_destaque VARCHAR(7) DEFAULT '#ff6b9d',
        ocultar_barra_secoes BOOLEAN DEFAULT FALSE,
        exibir_progresso BOOLEAN DEFAULT TRUE,
        exibir_indices BOOLEAN DEFAULT TRUE,
        exibir_modulos_reduzida BOOLEAN DEFAULT FALSE,
        marcar_como_visto BOOLEAN DEFAULT FALSE,
        ativar_visto BOOLEAN DEFAULT FALSE,
        ocultar_apos_progresso BOOLEAN DEFAULT FALSE,
        tempo_progresso INT DEFAULT 30,
        navegacao VARCHAR(50) DEFAULT 'tipo',
        exibir_titulo BOOLEAN DEFAULT TRUE,
        proximo_produto_texto VARCHAR(255) NULL,
        proximo_produto_id INT NULL,
        plural_conteudos VARCHAR(50) DEFAULT 'aulas',
        singular_conteudos VARCHAR(50) DEFAULT 'aula',
        modo_teatro BOOLEAN DEFAULT FALSE,
        video_destaque BOOLEAN DEFAULT FALSE,
        layout VARCHAR(50) DEFAULT '',
        formato VARCHAR(50) DEFAULT '',
        carrossel_modulos BOOLEAN DEFAULT FALSE,
        exibir_titulos BOOLEAN DEFAULT TRUE,
        formato_miniatura VARCHAR(50) DEFAULT 'automatico',
        ativar_banner BOOLEAN DEFAULT FALSE,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        CONSTRAINT fk_produto_configuracoes_produto FOREIGN KEY (produto_id) REFERENCES vitrine_produtos(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    echo json_encode(['success' => true, 'message' => 'Tabelas verificadas/criadas com sucesso']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>


