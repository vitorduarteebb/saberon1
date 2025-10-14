<?php
// Script ULTRA SIMPLES para criar apenas a tabela vitrines
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Criando tabela vitrines...<br>";

try {
    require_once 'config/init.php';
    
    // Criar apenas a tabela vitrines
    $pdo->exec("
        CREATE TABLE vitrines (
            id INT AUTO_INCREMENT PRIMARY KEY,
            titulo VARCHAR(255) NOT NULL,
            descricao TEXT,
            status VARCHAR(20) DEFAULT 'ativo',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    echo "✅ Tabela vitrines criada!<br>";
    
    // Inserir uma vitrine de exemplo
    $pdo->exec("INSERT INTO vitrines (titulo, descricao) VALUES ('Vitrine Principal', 'Vitrine principal do sistema')");
    echo "✅ Vitrine de exemplo inserida!<br>";
    
    echo "<br><strong>SUCESSO! Agora você pode acessar vitrines.php</strong><br>";
    echo "<a href='vitrines.php' style='background: #3b82f6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Ir para Vitrines</a>";
    
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage();
}
?>
