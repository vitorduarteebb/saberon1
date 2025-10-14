<?php
// Inserir dados de exemplo para vitrines
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Inserindo dados de exemplo para vitrines</h2>";

try {
    require_once __DIR__ . '/config/database.php';
    echo "✅ Conexão com banco: OK<br>";
} catch (Exception $e) {
    echo "❌ Erro de conexão: " . $e->getMessage() . "<br>";
    exit;
}

// Verificar se já existem dados
$stmt = $pdo->query("SELECT COUNT(*) as total FROM vitrines");
$count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

if ($count > 0) {
    echo "ℹ️ Já existem $count vitrines no banco. Pulando inserção.<br>";
} else {
    echo "📝 Inserindo dados de exemplo...<br>";
    
    // Inserir vitrines de exemplo
    $vitrines = [
        [
            'titulo' => 'Vitrine Principal',
            'descricao' => 'Vitrine principal do sistema',
            'status' => 'published',
            'data_criacao' => date('Y-m-d H:i:s'),
            'configuracoes_exibicao' => json_encode([
                'layout' => 'grid',
                'items_per_page' => 12,
                'show_description' => true
            ])
        ],
        [
            'titulo' => 'Vitrine de Cursos',
            'descricao' => 'Cursos disponíveis',
            'status' => 'published',
            'data_criacao' => date('Y-m-d H:i:s'),
            'configuracoes_exibicao' => json_encode([
                'layout' => 'list',
                'items_per_page' => 8,
                'show_description' => false
            ])
        ]
    ];
    
    foreach ($vitrines as $vitrine) {
        $sql = "INSERT INTO vitrines (titulo, descricao, status, data_criacao, configuracoes_exibicao) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $vitrine['titulo'],
            $vitrine['descricao'],
            $vitrine['status'],
            $vitrine['data_criacao'],
            $vitrine['configuracoes_exibicao']
        ]);
        echo "✅ Vitrine inserida: {$vitrine['titulo']}<br>";
    }
}

// Verificar produtos
$stmt = $pdo->query("SELECT COUNT(*) as total FROM vitrine_produtos");
$count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

if ($count > 0) {
    echo "ℹ️ Já existem $count produtos em vitrines. Pulando inserção.<br>";
} else {
    echo "📝 Inserindo produtos de exemplo...<br>";
    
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
                'status' => 'published',
                'data_criacao' => date('Y-m-d H:i:s')
            ],
            [
                'vitrine_id' => $vitrineIds[0],
                'titulo' => 'Curso de Laravel',
                'descricao' => 'Framework PHP moderno',
                'preco' => 299.90,
                'status' => 'published',
                'data_criacao' => date('Y-m-d H:i:s')
            ],
            [
                'vitrine_id' => $vitrineIds[1],
                'titulo' => 'Curso de JavaScript',
                'descricao' => 'JavaScript moderno e ES6+',
                'preco' => 249.90,
                'status' => 'published',
                'data_criacao' => date('Y-m-d H:i:s')
            ]
        ];
        
        foreach ($produtos as $produto) {
            $sql = "INSERT INTO vitrine_produtos (vitrine_id, titulo, descricao, preco, status, data_criacao) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $produto['vitrine_id'],
                $produto['titulo'],
                $produto['descricao'],
                $produto['preco'],
                $produto['status'],
                $produto['data_criacao']
            ]);
            echo "✅ Produto inserido: {$produto['titulo']}<br>";
        }
    }
}

// Verificar configurações
$stmt = $pdo->query("SELECT COUNT(*) as total FROM produto_configuracoes");
$count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

if ($count > 0) {
    echo "ℹ️ Já existem $count configurações. Pulando inserção.<br>";
} else {
    echo "📝 Inserindo configurações de exemplo...<br>";
    
    // Buscar IDs dos produtos
    $stmt = $pdo->query("SELECT id FROM vitrine_produtos LIMIT 3");
    $produtoIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    foreach ($produtoIds as $produtoId) {
        $sql = "INSERT INTO produto_configuracoes (produto_id, tipo_configuracao, valor_configuracao, data_criacao) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $produtoId,
            'certificado',
            json_encode(['gerar_automatico' => true, 'template' => 'padrao']),
            date('Y-m-d H:i:s')
        ]);
        echo "✅ Configuração inserida para produto $produtoId<br>";
    }
}

echo "<br><strong>Dados inseridos com sucesso!</strong><br>";
echo "Agora teste: <a href='vitrines.php'>vitrines.php</a><br>";
echo "Ou debug: <a href='debug_vitrines.php'>debug_vitrines.php</a><br>";
?>
