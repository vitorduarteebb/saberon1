<?php
// Setup das tabelas necessárias para vitrines.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔧 Setup das Tabelas - Vitrines</h2>";

try {
    require_once __DIR__ . '/config/database.php';
    echo "✅ Conexão com banco: OK<br>";
} catch (Exception $e) {
    echo "❌ Erro de conexão: " . $e->getMessage() . "<br>";
    exit;
}

// Criar tabela vitrines
echo "<br><strong>Criando tabela vitrines...</strong><br>";
try {
    $sql = "CREATE TABLE IF NOT EXISTS vitrines (
        id INT AUTO_INCREMENT PRIMARY KEY,
        titulo VARCHAR(255) NOT NULL,
        descricao TEXT,
        status ENUM('draft', 'published', 'unlisted', 'hidden') DEFAULT 'draft',
        data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        configuracoes_exibicao JSON,
        INDEX idx_status (status)
    )";
    
    $pdo->exec($sql);
    echo "✅ Tabela vitrines criada com sucesso<br>";
} catch (Exception $e) {
    echo "❌ Erro ao criar vitrines: " . $e->getMessage() . "<br>";
}

// Criar tabela vitrine_produtos
echo "<br><strong>Criando tabela vitrine_produtos...</strong><br>";
try {
    $sql = "CREATE TABLE IF NOT EXISTS vitrine_produtos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        vitrine_id INT NOT NULL,
        titulo VARCHAR(255) NOT NULL,
        descricao TEXT,
        preco DECIMAL(10,2) DEFAULT 0.00,
        status ENUM('draft', 'published', 'unlisted', 'hidden') DEFAULT 'draft',
        conteudos_count INT DEFAULT 0,
        data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (vitrine_id) REFERENCES vitrines(id) ON DELETE CASCADE,
        INDEX idx_vitrine_id (vitrine_id),
        INDEX idx_status (status)
    )";
    
    $pdo->exec($sql);
    echo "✅ Tabela vitrine_produtos criada com sucesso<br>";
} catch (Exception $e) {
    echo "❌ Erro ao criar vitrine_produtos: " . $e->getMessage() . "<br>";
}

// Criar tabela produto_configuracoes
echo "<br><strong>Criando tabela produto_configuracoes...</strong><br>";
try {
    $sql = "CREATE TABLE IF NOT EXISTS produto_configuracoes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        produto_id INT NOT NULL,
        tipo_configuracao VARCHAR(100) NOT NULL,
        valor_configuracao JSON,
        data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (produto_id) REFERENCES vitrine_produtos(id) ON DELETE CASCADE,
        INDEX idx_produto_id (produto_id)
    )";
    
    $pdo->exec($sql);
    echo "✅ Tabela produto_configuracoes criada com sucesso<br>";
} catch (Exception $e) {
    echo "❌ Erro ao criar produto_configuracoes: " . $e->getMessage() . "<br>";
}

// Verificar se as tabelas foram criadas
echo "<br><strong>Verificação das tabelas criadas:</strong><br>";
$tables = ['vitrines', 'vitrine_produtos', 'produto_configuracoes'];
foreach ($tables as $table) {
    try {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Tabela '$table': existe<br>";
        } else {
            echo "❌ Tabela '$table': NÃO existe<br>";
        }
    } catch (Exception $e) {
        echo "❌ Erro ao verificar '$table': " . $e->getMessage() . "<br>";
    }
}

// Inserir dados de exemplo
echo "<br><strong>Inserindo dados de exemplo...</strong><br>";

// Verificar se já existem dados
$stmt = $pdo->query("SELECT COUNT(*) as total FROM vitrines");
$count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

if ($count > 0) {
    echo "ℹ️ Já existem $count vitrines. Pulando inserção.<br>";
} else {
    // Inserir vitrines de exemplo
    $vitrines = [
        [
            'titulo' => 'Vitrine Principal',
            'descricao' => 'Vitrine principal do sistema',
            'status' => 'published'
        ],
        [
            'titulo' => 'Vitrine de Cursos',
            'descricao' => 'Cursos disponíveis',
            'status' => 'published'
        ]
    ];
    
    foreach ($vitrines as $vitrine) {
        $sql = "INSERT INTO vitrines (titulo, descricao, status) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $vitrine['titulo'],
            $vitrine['descricao'],
            $vitrine['status']
        ]);
        echo "✅ Vitrine inserida: {$vitrine['titulo']}<br>";
    }
}

// Inserir produtos de exemplo
$stmt = $pdo->query("SELECT COUNT(*) as total FROM vitrine_produtos");
$count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

if ($count > 0) {
    echo "ℹ️ Já existem $count produtos. Pulando inserção.<br>";
} else {
    // Buscar IDs das vitrines
    $stmt = $pdo->query("SELECT id FROM vitrines LIMIT 2");
    $vitrineIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (count($vitrineIds) > 0) {
        $produtos = [
            [
                'vitrine_id' => $vitrineIds[0],
                'titulo' => 'Curso de PHP',
                'descricao' => 'Aprenda PHP do básico ao avançado',
                'preco' => 199.90,
                'status' => 'published'
            ],
            [
                'vitrine_id' => $vitrineIds[0],
                'titulo' => 'Curso de Laravel',
                'descricao' => 'Framework PHP moderno',
                'preco' => 299.90,
                'status' => 'published'
            ],
            [
                'vitrine_id' => $vitrineIds[1],
                'titulo' => 'Curso de JavaScript',
                'descricao' => 'JavaScript moderno e ES6+',
                'preco' => 249.90,
                'status' => 'published'
            ]
        ];
        
        foreach ($produtos as $produto) {
            $sql = "INSERT INTO vitrine_produtos (vitrine_id, titulo, descricao, preco, status) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $produto['vitrine_id'],
                $produto['titulo'],
                $produto['descricao'],
                $produto['preco'],
                $produto['status']
            ]);
            echo "✅ Produto inserido: {$produto['titulo']}<br>";
        }
    }
}

echo "<br><strong>🎉 Setup concluído com sucesso!</strong><br>";
echo "<a href='teste_vitrines.php'>Testar novamente</a><br>";
echo "<a href='vitrines.php'>Acessar página de vitrines</a><br>";
?>
