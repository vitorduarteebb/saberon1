<?php
// SCRIPT COMPLETO PARA CRIAR TODAS AS TABELAS DO SISTEMA
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔧 CRIANDO TODAS AS TABELAS DO SISTEMA</h1>";

try {
    require_once 'config/init.php';
    
    // 1. TABELA VITRINES
    $pdo->exec("CREATE TABLE IF NOT EXISTS vitrines (
        id INT AUTO_INCREMENT PRIMARY KEY,
        titulo VARCHAR(255) NOT NULL,
        descricao TEXT,
        status VARCHAR(20) DEFAULT 'ativo',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    echo "✅ vitrines<br>";
    
    // 2. TABELA VITRINE_PRODUTOS
    $pdo->exec("CREATE TABLE IF NOT EXISTS vitrine_produtos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        vitrine_id INT NOT NULL,
        titulo VARCHAR(255) NOT NULL,
        descricao TEXT,
        status VARCHAR(20) DEFAULT 'draft',
        ordem INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_vitrine_id (vitrine_id),
        INDEX idx_status (status)
    )");
    echo "✅ vitrine_produtos<br>";
    
    // 3. TABELA PRODUTO_MODULOS
    $pdo->exec("CREATE TABLE IF NOT EXISTS produto_modulos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        produto_id INT NOT NULL,
        titulo VARCHAR(255) NOT NULL,
        descricao TEXT,
        tipo VARCHAR(50) DEFAULT 'modulo',
        ordem INT DEFAULT 0,
        status VARCHAR(20) DEFAULT 'ativo',
        public_id VARCHAR(6) UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_produto_id (produto_id),
        INDEX idx_status (status)
    )");
    echo "✅ produto_modulos<br>";
    
    // 4. TABELA PRODUTO_AULAS
    $pdo->exec("CREATE TABLE IF NOT EXISTS produto_aulas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        produto_id INT NOT NULL,
        modulo_id INT NOT NULL,
        titulo VARCHAR(255) NOT NULL,
        conteudo TEXT,
        ordem INT DEFAULT 0,
        status VARCHAR(20) DEFAULT 'ativo',
        public_id VARCHAR(6) UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_produto_id (produto_id),
        INDEX idx_modulo_id (modulo_id),
        INDEX idx_status (status)
    )");
    echo "✅ produto_aulas<br>";
    
    // 5. TABELA USERS
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(50) DEFAULT 'aluno',
        reseller_id INT NULL,
        phone VARCHAR(20),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_email (email),
        INDEX idx_role (role),
        INDEX idx_reseller_id (reseller_id)
    )");
    echo "✅ users<br>";
    
    // 6. TABELA RESELLERS
    $pdo->exec("CREATE TABLE IF NOT EXISTS resellers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        cota_maxima INT DEFAULT 100,
        status VARCHAR(20) DEFAULT 'ativo',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_status (status)
    )");
    echo "✅ resellers<br>";
    
    // 7. TABELA PACOTES_ACESSO
    $pdo->exec("CREATE TABLE IF NOT EXISTS pacotes_acesso (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(255) NOT NULL,
        modalidade_venda VARCHAR(50) DEFAULT 'venda_unica',
        postback_url TEXT,
        status VARCHAR(20) DEFAULT 'ativo',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_status (status)
    )");
    echo "✅ pacotes_acesso<br>";
    
    // 8. TABELA PACOTE_VITRINES
    $pdo->exec("CREATE TABLE IF NOT EXISTS pacote_vitrines (
        id INT AUTO_INCREMENT PRIMARY KEY,
        pacote_id INT NOT NULL,
        vitrine_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_pacote_id (pacote_id),
        INDEX idx_vitrine_id (vitrine_id)
    )");
    echo "✅ pacote_vitrines<br>";
    
    // 9. TABELA USER_FAVORITES
    $pdo->exec("CREATE TABLE IF NOT EXISTS user_favorites (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        produto_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_user_produto (user_id, produto_id),
        INDEX idx_user_id (user_id),
        INDEX idx_produto_id (produto_id)
    )");
    echo "✅ user_favorites<br>";
    
    // 10. TABELA ACESSOS
    $pdo->exec("CREATE TABLE IF NOT EXISTS acessos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        produto_id INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_user_id (user_id),
        INDEX idx_produto_id (produto_id),
        INDEX idx_created_at (created_at)
    )");
    echo "✅ acessos<br>";
    
    // INSERIR DADOS BÁSICOS
    $stmt = $pdo->query("SELECT COUNT(*) FROM vitrines");
    $count = $stmt->fetchColumn();
    
    if ($count == 0) {
        // Inserir vitrines
        $pdo->exec("INSERT INTO vitrines (titulo, descricao) VALUES 
            ('Vitrine Principal', 'Vitrine principal do sistema'),
            ('Vitrine Secundária', 'Vitrine secundária para testes')");
        
        // Inserir produtos
        $pdo->exec("INSERT INTO vitrine_produtos (vitrine_id, titulo, descricao, status) VALUES 
            (1, 'Curso de Vendas', 'Aprenda técnicas avançadas de vendas', 'published'),
            (1, 'Marketing Digital', 'Domine as ferramentas de marketing digital', 'draft'),
            (2, 'Gestão de Equipes', 'Liderança e gestão de equipes', 'published')");
        
        // Inserir módulos
        $pdo->exec("INSERT INTO produto_modulos (produto_id, titulo, descricao, tipo, ordem) VALUES 
            (1, 'Módulo 1: Fundamentos', 'Conceitos básicos de vendas', 'modulo', 1),
            (1, 'Módulo 2: Técnicas Avançadas', 'Técnicas avançadas de vendas', 'modulo', 2),
            (2, 'Módulo 1: Introdução ao Marketing', 'Introdução ao marketing digital', 'modulo', 1)");
        
        // Inserir aulas
        $pdo->exec("INSERT INTO produto_aulas (produto_id, modulo_id, titulo, conteudo, ordem) VALUES 
            (1, 1, 'Aula 1: O que são vendas?', 'Conteúdo da primeira aula', 1),
            (1, 1, 'Aula 2: Processo de vendas', 'Conteúdo da segunda aula', 2),
            (1, 2, 'Aula 1: Técnicas de persuasão', 'Conteúdo da terceira aula', 1),
            (2, 3, 'Aula 1: Introdução ao Marketing Digital', 'Conteúdo da quarta aula', 1)");
        
        // Inserir revendedores
        $pdo->exec("INSERT INTO resellers (name, cota_maxima, status) VALUES 
            ('Revendedor Principal', 1000, 'ativo'),
            ('Revendedor Secundário', 500, 'ativo')");
        
        // Inserir usuário admin
        $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'");
        $adminCount = $stmt->fetchColumn();
        
        if ($adminCount == 0) {
            $pdo->exec("INSERT INTO users (name, email, password, role) VALUES 
                ('Admin', 'admin@saberon.com', '" . password_hash('admin123', PASSWORD_DEFAULT) . "', 'admin')");
        }
        
        echo "<br>✅ DADOS BÁSICOS INSERIDOS<br>";
    }
    
    echo "<br><h2>🎉 TODAS AS TABELAS CRIADAS COM SUCESSO!</h2>";
    echo "<p style='color: green; font-weight: bold;'>Sistema pronto para uso!</p>";
    echo "<p><a href='vitrines.php' style='background: #3b82f6; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-weight: bold;'>IR PARA VITRINES</a></p>";
    echo "<p><a href='dashboard.php' style='background: #10b981; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-weight: bold;'>IR PARA DASHBOARD</a></p>";
    
} catch (Exception $e) {
    echo "<br>❌ ERRO: " . $e->getMessage();
    echo "<br>Stack trace: " . $e->getTraceAsString();
}
?>
