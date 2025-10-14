<?php
// Versão otimizada e à prova de falhas do vitrines.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/cache/php_errors.log');

// Carregamento seguro do init
try {
    require_once __DIR__ . '/config/init.php';
} catch (Exception $e) {
    error_log("Erro ao carregar init.php: " . $e->getMessage());
    die("Erro de inicialização. Verifique os logs.");
}

// Verificar se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Verificar se é admin
if ($_SESSION['user_role'] !== 'admin') {
    header('Location: dashboard.php');
    exit;
}

// Dados do usuário
$user = [
    'name' => $_SESSION['user_name'] ?? 'Admin',
    'email' => $_SESSION['user_email'] ?? '',
    'role' => $_SESSION['user_role']
];

// Processar ações POST de forma segura
if ($_POST && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    try {
        switch ($action) {
            case 'create_vitrine':
                $nome = trim($_POST['nome'] ?? '');
                if ($nome) {
                    $stmt = $pdo->prepare("INSERT INTO vitrines (titulo, status) VALUES (?, 'draft')");
                    $stmt->execute([$nome]);
                    $_SESSION['success_message'] = "Vitrine '{$nome}' criada com sucesso!";
                } else {
                    $_SESSION['error_message'] = "Nome da vitrine é obrigatório!";
                }
                break;
                
            case 'create_product':
                $vitrine_id = (int)($_POST['vitrine_id'] ?? 0);
                $produto_nome = trim($_POST['produto_nome'] ?? '');
                
                if ($vitrine_id && $produto_nome) {
                    $stmt = $pdo->prepare("INSERT INTO vitrine_produtos (vitrine_id, titulo, descricao, status) VALUES (?, ?, 'Produto', 'published')");
                    $stmt->execute([$vitrine_id, $produto_nome]);
                    $_SESSION['success_message'] = "Produto '{$produto_nome}' adicionado com sucesso!";
                } else {
                    $_SESSION['error_message'] = "Vitrine e nome do produto são obrigatórios!";
                }
                break;
                
            case 'update_status':
                $item_id = (int)($_POST['item_id'] ?? 0);
                $item_type = $_POST['item_type'] ?? '';
                $status = $_POST['status'] ?? '';
                
                if ($item_id && $item_type && $status) {
                    if ($item_type === 'vitrine') {
                        $stmt = $pdo->prepare("UPDATE vitrines SET status = ? WHERE id = ?");
                    } else {
                        $stmt = $pdo->prepare("UPDATE vitrine_produtos SET status = ? WHERE id = ?");
                    }
                    $stmt->execute([$status, $item_id]);
                    $_SESSION['success_message'] = "Status atualizado com sucesso!";
                }
                break;
                
            case 'duplicate_product':
                $produto_id = (int)($_POST['produto_id'] ?? 0);
                
                if ($produto_id) {
                    $stmt = $pdo->prepare("SELECT * FROM vitrine_produtos WHERE id = ?");
                    $stmt->execute([$produto_id]);
                    $produto_original = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($produto_original) {
                        $stmt = $pdo->prepare("INSERT INTO vitrine_produtos (vitrine_id, titulo, descricao, status) VALUES (?, ?, ?, ?)");
                        $stmt->execute([
                            $produto_original['vitrine_id'],
                            $produto_original['titulo'] . ' (Cópia)',
                            $produto_original['descricao'] ?? 'Produto',
                            'draft'
                        ]);
                        $_SESSION['success_message'] = "Produto duplicado com sucesso!";
                    }
                }
                break;
                
            case 'delete_product':
                $produto_id = (int)($_POST['produto_id'] ?? 0);
                
                if ($produto_id) {
                    $stmt = $pdo->prepare("SELECT titulo FROM vitrine_produtos WHERE id = ?");
                    $stmt->execute([$produto_id]);
                    $produto = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($produto) {
                        $stmt = $pdo->prepare("DELETE FROM vitrine_produtos WHERE id = ?");
                        $stmt->execute([$produto_id]);
                        $_SESSION['success_message'] = "Produto '{$produto['titulo']}' deletado com sucesso!";
                    }
                }
                break;
                
            case 'duplicate_vitrine':
                $vitrine_id = (int)($_POST['vitrine_id'] ?? 0);
                
                if ($vitrine_id) {
                    $stmt = $pdo->prepare("SELECT * FROM vitrines WHERE id = ?");
                    $stmt->execute([$vitrine_id]);
                    $vitrine_original = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($vitrine_original) {
                        $stmt = $pdo->prepare("INSERT INTO vitrines (titulo, status) VALUES (?, ?)");
                        $stmt->execute([
                            $vitrine_original['titulo'] . ' (Cópia)',
                            'draft'
                        ]);
                        $_SESSION['success_message'] = "Vitrine duplicada com sucesso!";
                    }
                }
                break;
                
            case 'delete_vitrine':
                $vitrine_id = (int)($_POST['vitrine_id'] ?? 0);
                
                if ($vitrine_id) {
                    $stmt = $pdo->prepare("SELECT titulo FROM vitrines WHERE id = ?");
                    $stmt->execute([$vitrine_id]);
                    $vitrine = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($vitrine) {
                        $stmt = $pdo->prepare("DELETE FROM vitrine_produtos WHERE vitrine_id = ?");
                        $stmt->execute([$vitrine_id]);
                        
                        $stmt = $pdo->prepare("DELETE FROM vitrines WHERE id = ?");
                        $stmt->execute([$vitrine_id]);
                        $_SESSION['success_message'] = "Vitrine '{$vitrine['titulo']}' e todos os seus produtos foram deletados com sucesso!";
                    }
                }
                break;
        }
        
        // Redirecionar para evitar reenvio do formulário
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
        
    } catch (PDOException $e) {
        error_log("Erro de banco: " . $e->getMessage());
        $_SESSION['error_message'] = "Erro no banco de dados: " . $e->getMessage();
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}

// Recuperar mensagens da sessão
$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';

// Limpar mensagens da sessão após exibir
unset($_SESSION['success_message']);
unset($_SESSION['error_message']);

// Buscar vitrines do banco de dados (consulta otimizada)
try {
    $stmt = $pdo->prepare("SELECT * FROM vitrines ORDER BY id DESC");
    $stmt->execute();
    $vitrines = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Buscar produtos das vitrines
    $stmt = $pdo->prepare("SELECT vp.*, v.titulo as vitrine_nome FROM vitrine_produtos vp JOIN vitrines v ON vp.vitrine_id = v.id ORDER BY vp.id ASC");
    $stmt->execute();
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    error_log("Erro nas consultas: " . $e->getMessage());
    $vitrines = [];
    $produtos = [];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vitrines - Saber ON</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/vitrines.css">
</head>
<body>
    <!-- Header simplificado -->
    <div class="header">
        <div class="header-content">
            <div class="logo-section">
                <div class="logo">Saber ON</div>
                <div class="logo-badge">Admin</div>
            </div>
            <div class="nav">
                <a href="dashboard.php" class="nav-item">Dashboard</a>
                <a href="vitrines.php" class="nav-item active">Vitrines</a>
                <a href="usuarios.php" class="nav-item">Usuários</a>
                <div class="user-dropdown">
                    <button class="user-btn" onclick="toggleUserMenu()">
                        <i class="fas fa-user"></i>
                        <?= htmlspecialchars($user['name']) ?>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div id="userMenu" class="user-menu">
                        <a href="perfil.php">Meu Perfil</a>
                        <a href="configuracoes.php">Configurações</a>
                        <a href="logout.php">Sair</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">Vitrines</h1>
            <button class="new-showcase-btn" onclick="openNovaVitrineModal()">
                <i class="fas fa-plus"></i>
                Nova Vitrine
            </button>
        </div>

        <div class="tabs">
            <button class="tab active" onclick="switchTab('produtos', this)">Produtos</button>
            <button class="tab" onclick="switchTab('entregas', this)">Entregas</button>
        </div>

        <?php if ($success_message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success_message) ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>

        <?php foreach ($vitrines as $vitrine): ?>
        <div class="showcase-section" data-vitrine-id="<?= $vitrine['id'] ?>">
            <div class="section-header">
                <div class="section-left">
                    <i class="fas fa-grip-vertical drag-handle"></i>
                    <i class="fas fa-chevron-down expand-icon"></i>
                    <h2 class="section-title"><?= htmlspecialchars($vitrine['titulo']) ?></h2>
                </div>
                <div class="section-right">
                    <div class="status-dropdown">
                        <button class="status-btn <?= $vitrine['status'] ?>" data-item-id="<?= $vitrine['id'] ?>" data-item-type="vitrine" onclick="toggleDropdown(this)">
                            <i class="fas <?= $vitrine['status'] === 'published' ? 'fa-globe' : ($vitrine['status'] === 'unlisted' ? 'fa-eye-slash' : 'fa-file-alt') ?>"></i>
                            <?= ucfirst($vitrine['status']) ?>
                        </button>
                        <div class="dropdown-menu">
                            <button class="dropdown-item" onclick="changeStatus(this, 'draft')">
                                <i class="fas fa-file-alt dropdown-icon draft"></i>
                                Rascunho
                            </button>
                            <button class="dropdown-item" onclick="changeStatus(this, 'unlisted')">
                                <i class="fas fa-eye-slash dropdown-icon unlisted"></i>
                                Não listado
                            </button>
                            <button class="dropdown-item" onclick="changeStatus(this, 'hidden')">
                                <i class="fas fa-eye-slash dropdown-icon hidden"></i>
                                Oculto
                            </button>
                        </div>
                    </div>
                    <div class="more-options-dropdown">
                        <button class="more-options" data-vitrine-id="<?= $vitrine['id'] ?>" onclick="toggleVitrineMenu(<?= $vitrine['id'] ?>)">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <div class="more-options-menu" id="vitrine-menu-<?= $vitrine['id'] ?>">
                            <button class="more-options-item" onclick="editVitrine(<?= $vitrine['id'] ?>)">
                                <i class="fas fa-edit"></i>
                                Editar
                            </button>
                            <button class="more-options-item" onclick="duplicateVitrine(<?= $vitrine['id'] ?>)">
                                <i class="fas fa-copy"></i>
                                Duplicar
                            </button>
                            <div class="dropdown-separator"></div>
                            <button class="more-options-item delete" onclick="deleteVitrine(<?= $vitrine['id'] ?>)">
                                <i class="fas fa-trash"></i>
                                Deletar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="content-items">
                <?php 
                $vitrine_produtos = array_filter($produtos, function($produto) use ($vitrine) {
                    return $produto['vitrine_id'] == $vitrine['id'];
                });
                ?>
                
                <?php foreach ($vitrine_produtos as $produto): ?>
                <div class="content-item" data-produto-id="<?= $produto['id'] ?>">
                    <i class="fas fa-grip-vertical drag-handle"></i>
                    <div class="item-thumbnail">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="item-info">
                        <div class="item-title"><?= htmlspecialchars($produto['titulo']) ?></div>
                        <div class="item-subtitle"><?= htmlspecialchars($produto['descricao']) ?></div>
                    </div>
                    <div class="item-stats">
                        <div class="stats-number"><?= $produto['conteudos_count'] ?? 0 ?></div>
                        <div class="stats-label">conteúdos</div>
                    </div>
                    <div class="item-badges">
                        <?php if ($vitrine['id'] == 1): ?>
                        <div class="free-badge">
                            <i class="fas fa-gift"></i>
                            Grátis
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="item-actions">
                        <div class="status-dropdown">
                            <button class="status-btn <?= $produto['status'] ?>" data-item-id="<?= $produto['id'] ?>" data-item-type="produto" onclick="toggleDropdown(this)">
                                <i class="fas <?= $produto['status'] === 'published' ? 'fa-globe' : ($produto['status'] === 'unlisted' ? 'fa-eye-slash' : 'fa-file-alt') ?>"></i>
                                <?= ucfirst($produto['status']) ?>
                            </button>
                            <div class="dropdown-menu">
                                <button class="dropdown-item" onclick="changeStatus(this, 'draft')">
                                    <i class="fas fa-file-alt dropdown-icon draft"></i>
                                    Rascunho
                                </button>
                                <button class="dropdown-item" onclick="changeStatus(this, 'unlisted')">
                                    <i class="fas fa-eye-slash dropdown-icon unlisted"></i>
                                    Não listado
                                </button>
                                <button class="dropdown-item" onclick="changeStatus(this, 'hidden')">
                                    <i class="fas fa-eye-slash dropdown-icon hidden"></i>
                                    Oculto
                                </button>
                            </div>
                        </div>
                        <div class="more-options-dropdown">
                            <button class="more-options" data-produto-id="<?= $produto['id'] ?>" onclick="toggleMenu(<?= $produto['id'] ?>)">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <div class="more-options-menu" id="menu-<?= $produto['id'] ?>">
                                <button class="more-options-item" onclick="openProvas(<?= $produto['id'] ?>)">
                                    <i class="fas fa-clipboard-list"></i>
                                    Provas
                                </button>
                                <button class="more-options-item" onclick="openCertificado(<?= $produto['id'] ?>)">
                                    <i class="fas fa-certificate"></i>
                                    Certificado
                                </button>
                                <button class="more-options-item" onclick="openExibicao(<?= $produto['id'] ?>)">
                                    <i class="fas fa-eye"></i>
                                    Exibição
                                </button>
                                <button class="more-options-item" onclick="openDefinicoes(<?= $produto['id'] ?>)">
                                    <i class="fas fa-cog"></i>
                                    Definições
                                </button>
                                <div class="dropdown-separator"></div>
                                <button class="more-options-item" onclick="duplicarProduto(<?= $produto['id'] ?>)">
                                    <i class="fas fa-copy"></i>
                                    Duplicar
                                </button>
                                <button class="more-options-item delete" onclick="deletarProduto(<?= $produto['id'] ?>)">
                                    <i class="fas fa-trash"></i>
                                    Deletar
                                </button>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right view-icon" onclick="visualizarProduto(<?= $produto['id'] ?>)"></i>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <button class="new-product-btn" onclick="newProduct(<?= $vitrine['id'] ?>)">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </main>

    <!-- Modal de Adicionar Vitrine -->
    <div id="addShowcaseModal" class="modal-overlay">
        <div class="modal">
            <h2 class="modal-title">Adicionar Vitrine</h2>
            <form class="modal-form" method="POST">
                <input type="hidden" name="action" value="create_vitrine">
                <div class="form-group">
                    <label for="showcaseName" class="form-label">Nome</label>
                    <input type="text" id="showcaseName" name="nome" class="form-input" placeholder="Digite o nome da vitrine" required>
                </div>
                <div class="modal-actions">
                    <button type="button" class="modal-btn cancel" onclick="closeModal()">Cancelar</button>
                    <button type="submit" class="modal-btn save">Salvar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal de Adicionar Produto -->
    <div id="addProductModal" class="modal-overlay">
        <div class="modal">
            <h2 class="modal-title">Adicionar Produto</h2>
            <form class="modal-form" method="POST">
                <input type="hidden" name="action" value="create_product">
                <input type="hidden" name="vitrine_id" id="productVitrineId">
                <div class="form-group">
                    <label for="productName" class="form-label">Nome</label>
                    <input type="text" id="productName" name="produto_nome" class="form-input" placeholder="Digite o nome do produto" required>
                </div>
                <div class="modal-actions">
                    <button type="button" class="modal-btn cancel" onclick="closeProductModal()">Cancelar</button>
                    <button type="submit" class="modal-btn save">Adicionar</button>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/vitrines.js"></script>
</body>
</html>
