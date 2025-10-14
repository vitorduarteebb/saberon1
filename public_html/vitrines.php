<?php
// =======================
// Configuração de erros (produção)
// =======================
error_reporting(E_ALL);
ini_set('display_errors', 0); // produção: 0
ini_set('log_errors', 1);
if (!is_dir(__DIR__ . '/cache')) {
    @mkdir(__DIR__ . '/cache', 0775, true);
}
ini_set('error_log', __DIR__ . '/cache/php_errors.log');

// =======================
// Sessão e CSRF
// =======================
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$CSRF = $_SESSION['csrf_token'];

// =======================
// Carregamento do init
// =======================
$init = __DIR__ . '/config/init.php';
if (!file_exists($init)) {
    error_log("init.php não encontrado em $init");
    die("Erro de inicialização. Verifique os logs.");
}
require_once $init;

// Garante que PDO lance exceções (caso não esteja no init.php)
if (isset($pdo) && $pdo instanceof PDO) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET NAMES utf8mb4");
}

// =======================
// Autenticação/autorização
// =======================
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
if (($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: dashboard.php');
    exit;
}

// Dados do usuário (se precisar no header)
$user = [
    'name'  => $_SESSION['user_name'] ?? '',
    'email' => $_SESSION['user_email'] ?? '',
    'role'  => $_SESSION['user_role'] ?? ''
];

// =======================
// Tabelas essenciais
// =======================
try {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS vitrines (
            id INT AUTO_INCREMENT PRIMARY KEY,
            titulo VARCHAR(255) NOT NULL,
            descricao TEXT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'ativo',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS vitrine_produtos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            vitrine_id INT NOT NULL,
            titulo VARCHAR(255) NOT NULL,
            descricao TEXT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'draft',
            ordem INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_vitrine_id (vitrine_id),
            INDEX idx_status (status),
            INDEX idx_vitrine_ordem (vitrine_id, ordem),
            CONSTRAINT fk_vitrine_produtos_vitrine
                FOREIGN KEY (vitrine_id) REFERENCES vitrines(id)
                ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
} catch (Throwable $e) {
    error_log('Falha ao garantir tabelas essenciais: ' . $e->getMessage());
}

// =======================
// Funções auxiliares
// =======================
function is_ajax(): bool {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function verify_csrf_from_post(): void {
    $tok = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $tok)) {
        http_response_code(403);
        die('CSRF inválido');
    }
}

function verify_csrf_from_header_or_post(): void {
    $tok = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? '');
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $tok)) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['ok' => false, 'error' => 'CSRF inválido']);
        exit;
    }
}

// =======================
// Processar ações (POST)
// =======================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    switch ($action) {
        case 'create_vitrine':
            verify_csrf_from_post();
            $nome = trim($_POST['nome'] ?? '');
            if ($nome === '') {
                $_SESSION['error_message'] = "Nome da vitrine é obrigatório!";
            } else {
                try {
                    $stmt = $pdo->prepare("INSERT INTO vitrines (titulo, status) VALUES (?, 'ativo')");
                    $stmt->execute([$nome]);
                    $_SESSION['success_message'] = "Vitrine '{$nome}' criada com sucesso!";
                } catch (PDOException $e) {
                    $_SESSION['error_message'] = "Erro ao criar vitrine: " . $e->getMessage();
                }
            }
            if (!is_ajax()) {
                header('Location: ' . $_SERVER['PHP_SELF']);
            }
            exit;

        case 'create_product':
            verify_csrf_from_post();
            $vitrine_id = (int)($_POST['vitrine_id'] ?? 0);
            $titulo     = trim($_POST['titulo'] ?? '');
            $descricao  = trim($_POST['descricao'] ?? '');

            if (!$vitrine_id || $titulo === '') {
                $_SESSION['error_message'] = "Vitrine e título são obrigatórios!";
            } else {
                try {
                    // define ordem para o fim da lista
                    $stmt = $pdo->prepare("SELECT COALESCE(MAX(ordem),0)+1 FROM vitrine_produtos WHERE vitrine_id = ?");
                    $stmt->execute([$vitrine_id]);
                    $ordem = (int)$stmt->fetchColumn();

                    $stmt = $pdo->prepare("
                        INSERT INTO vitrine_produtos (vitrine_id, titulo, descricao, status, ordem)
                        VALUES (?, ?, ?, 'draft', ?)
                    ");
                    $stmt->execute([$vitrine_id, $titulo, $descricao, $ordem]);
                    $_SESSION['success_message'] = "Produto '{$titulo}' criado com sucesso!";
                } catch (PDOException $e) {
                    $_SESSION['error_message'] = "Erro ao criar produto: " . $e->getMessage();
                }
            }
            if (!is_ajax()) {
                // Mantém a vitrine selecionada no redirect, se vier no form
                $redir = $_SERVER['PHP_SELF'];
                if (!empty($_GET['vitrine_id'])) {
                    $redir .= '?vitrine_id=' . (int)$_GET['vitrine_id'];
                } else {
                    $redir .= '?vitrine_id=' . $vitrine_id;
                }
                header('Location: ' . $redir);
            }
            exit;

        case 'reorder_products':
            // AJAX esperado
            verify_csrf_from_header_or_post();

            // Recebemos JSON string em $_POST['produtos']
            $produtos = json_decode($_POST['produtos'] ?? '[]', true);
            if (!is_array($produtos)) $produtos = [];

            try {
                $pdo->beginTransaction();
                $stmt = $pdo->prepare("UPDATE vitrine_produtos SET ordem = ? WHERE id = ?");
                foreach ($produtos as $index => $produto_id) {
                    $stmt->execute([$index + 1, (int)$produto_id]);
                }
                $pdo->commit();

                header('Content-Type: application/json');
                echo json_encode(['ok' => true, 'message' => 'Ordem atualizada']);
                exit;
            } catch (PDOException $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                header('Content-Type: application/json', true, 500);
                echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
                exit;
            }

        default:
            // ação desconhecida
            if (is_ajax()) {
                header('Content-Type: application/json', true, 400);
                echo json_encode(['ok' => false, 'error' => 'Ação inválida']);
                exit;
            } else {
                $_SESSION['error_message'] = "Ação inválida.";
                header('Location: ' . $_SERVER['PHP_SELF']);
                exit;
            }
    }
}

// =======================
// Leitura de dados
// =======================
// Vitrines
try {
    $stmt = $pdo->query("
        SELECT v.*,
               (SELECT COUNT(*) FROM vitrine_produtos vp WHERE vp.vitrine_id = v.id) AS produtos_count
        FROM vitrines v
        ORDER BY v.created_at DESC
    ");
    $vitrines = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro ao buscar vitrines: " . $e->getMessage());
    $vitrines = [];
}

// Vitrine selecionada
$vitrineSelecionadaId = isset($_GET['vitrine_id']) ? (int)$_GET['vitrine_id'] : 0;
if ($vitrineSelecionadaId === 0 && !empty($vitrines)) {
    $vitrineSelecionadaId = (int)$vitrines[0]['id'];
}

// Produtos da vitrine selecionada
$produtos = [];
if ($vitrineSelecionadaId) {
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM vitrine_produtos
            WHERE vitrine_id = ?
            ORDER BY ordem ASC, id ASC
        ");
        $stmt->execute([$vitrineSelecionadaId]);
        $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Erro ao buscar produtos: " . $e->getMessage());
    }
}

// Mapeamento de status de produto -> classe CSS
function produto_status_class(string $status): string {
    $map = [
        'draft'     => 'status-draft',
        'published' => 'status-published',
        'unlisted'  => 'status-unlisted',
        'hidden'    => 'status-hidden'
    ];
    return $map[$status] ?? 'status-unlisted';
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vitrines - Saber ON</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #0f0f0f; color: #fff; min-height: 100vh; }
        .header { background: #000; border-bottom: 1px solid #333; padding: 1rem 2rem; position: sticky; top: 0; z-index: 2000; height: 64px; max-width: 1080px; margin: 0 auto; left: 0; right: 0; }
        .header-content { display: flex; justify-content: space-between; align-items: center; max-width: 1080px; margin: 0 auto; }
        .logo-section { display: flex; align-items: center; gap: 1rem; }
        .logo { font-size: 1.5rem; font-weight: bold; color: #60a5fa; }
        .logo-badge { background: #3b82f6; color: #fff; padding: 0.25rem 0.5rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; }
        .logo-img { height: 35px; width: auto; display: block; }
        .nav { display: flex; gap: 2rem; align-items: center; }
        .nav-item { color: #9ca3af; text-decoration: none; font-weight: 500; transition: color 0.2s; padding: 0.5rem 0; }
        .nav-item:hover { color: white; }
        .nav-item.active { color: #60a5fa; border-bottom: 2px solid #60a5fa; }
        .header-actions { display: flex; align-items: center; gap: 1rem; }
        .icon-btn { background: none; border: none; color: #9ca3af; cursor: pointer; padding: 0.5rem; border-radius: 0.375rem; transition: color 0.2s; font-size: 1.125rem; }
        .icon-btn:hover { color: white; }
        .user-btn { background: #1a1a1a; border: 1px solid #333; color: #fff; padding: 0.5rem 0.75rem; border-radius: 999px; display: flex; gap: 0.5rem; align-items: center; cursor: pointer; transition: all 0.2s; }
        .user-btn:hover { background: #374151; }
        .user-menu { position: absolute; top: 100%; right: 0; background: #1a1a1a; border: 1px solid #374151; border-radius: 0.5rem; padding: 0.5rem 0; min-width: 200px; display: none; z-index: 1000; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3); margin-top: 0.5rem; }
        .user-menu.active { display: block; }
        .user-menu a { display: block; padding: 0.75rem 1rem; color: #e5e7eb; text-decoration: none; transition: background-color 0.2s; font-size: 0.875rem; }
        .user-menu a:hover { background: #374151; color: white; }

        .main-content { max-width: 1080px; margin: 0 auto; padding: 2rem; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .page-title { font-size: 2rem; font-weight: 700; color: #fff; }
        .new-showcase-btn { background: #3b82f6; color: #fff; border: none; padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-weight: 600; cursor: pointer; transition: background 0.2s; display: flex; align-items: center; gap: 0.5rem; }
        .new-showcase-btn:hover { background: #2563eb; }

        .vitrines-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .vitrine-card { background: #1a1a1a; border: 1px solid #374151; border-radius: 0.75rem; padding: 1.5rem; transition: all 0.2s; cursor: pointer; }
        .vitrine-card:hover { border-color: #60a5fa; transform: translateY(-2px); }
        .vitrine-title { font-size: 1.25rem; font-weight: 600; color: #fff; margin-bottom: 0.5rem; }
        .vitrine-stats { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
        .vitrine-count { color: #9ca3af; font-size: 0.875rem; }
        .vitrine-status { padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; }
        .vitrine-status.ativo { background: rgba(34, 197, 94, 0.1); color: #22c55e; border: 1px solid rgba(34, 197, 94, 0.3); }
        .vitrine-status.inativo { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); }

        .produtos-section { background: #1a1a1a; border: 1px solid #374151; border-radius: 0.75rem; padding: 1.5rem; }
        .produtos-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .produtos-title { font-size: 1.25rem; font-weight: 600; color: #fff; }
        .add-product-btn { background: #10b981; color: #fff; border: none; padding: 0.5rem 1rem; border-radius: 0.5rem; font-weight: 600; cursor: pointer; transition: background 0.2s; display: flex; align-items: center; gap: 0.5rem; }
        .add-product-btn:hover { background: #059669; }

        .produtos-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1rem; }
        .produto-card { background: #0f0f0f; border: 1px solid #374151; border-radius: 0.5rem; padding: 1rem; transition: all 0.2s; cursor: move; }
        .produto-card:hover { border-color: #60a5fa; }
        .produto-card.dragging { opacity: 0.5; transform: rotate(5deg); }
        .produto-icon { width: 40px; height: 40px; background: #374151; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; margin-bottom: 0.75rem; color: #60a5fa; }
        .produto-title { font-size: 1rem; font-weight: 600; color: #fff; margin-bottom: 0.5rem; }
        .produto-desc { font-size: 0.875rem; color: #9ca3af; margin-bottom: 0.75rem; }
        .produto-actions { display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap; }
        .btn { padding: 0.375rem 0.75rem; border-radius: 0.375rem; font-size: 0.875rem; font-weight: 500; cursor: pointer; transition: all 0.2s; border: none; text-decoration: none; display: inline-flex; align-items: center; gap: 0.375rem; }
        .btn-primary { background: #3b82f6; color: #fff; }
        .btn-primary:hover { background: #2563eb; }
        .btn-secondary { background: #6b7280; color: #fff; }
        .btn-secondary:hover { background: #4b5563; }
        .btn-success { background: #10b981; color: #fff; }
        .btn-success:hover { background: #059669; }
        .btn-danger { background: #ef4444; color: #fff; }
        .btn-danger:hover { background: #dc2626; }

        .status-badge { padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; }
        .status-published { background: rgba(34, 197, 94, 0.1); color: #22c55e; border: 1px solid rgba(34, 197, 94, 0.3); }
        .status-draft { background: rgba(251, 191, 36, 0.1); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.3); }
        .status-unlisted { background: rgba(107, 114, 128, 0.1); color: #6b7280; border: 1px solid rgba(107, 114, 128, 0.3); }
        .status-hidden { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); }

        .modal { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.8); backdrop-filter: blur(5px); z-index: 10000; display: none; align-items: center; justify-content: center; }
        .modal.active { display: flex; }
        .modal-content { background: #1a1a1a; border: 1px solid #374151; border-radius: 1rem; padding: 2rem; width: 90%; max-width: 500px; position: relative; }
        .modal-close { position: absolute; top: 1rem; right: 1rem; background: #374151; border: none; color: #60a5fa; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 1.125rem; transition: all 0.2s; }
        .modal-close:hover { background: #4b5563; color: white; }
        .modal-title { font-size: 1.5rem; font-weight: 600; color: #e5e7eb; margin-bottom: 1rem; }
        .form-group { margin-bottom: 1rem; }
        .form-label { display: block; font-size: 0.875rem; font-weight: 500; color: #d1d5db; margin-bottom: 0.5rem; }
        .form-input { width: 100%; background: #374151; border: 1px solid #4b5563; border-radius: 0.5rem; padding: 0.75rem; color: #fff; font-size: 1rem; transition: border-color 0.2s; }
        .form-input:focus { outline: none; border-color: #60a5fa; }
        .form-textarea { width: 100%; background: #374151; border: 1px solid #4b5563; border-radius: 0.5rem; padding: 0.75rem; color: #fff; font-size: 1rem; transition: border-color 0.2s; resize: vertical; min-height: 100px; }
        .form-textarea:focus { outline: none; border-color: #60a5fa; }
        .form-select { width: 100%; background: #374151; border: 1px solid #4b5563; border-radius: 0.5rem; padding: 0.75rem; color: #fff; font-size: 1rem; transition: border-color 0.2s; }
        .form-select:focus { outline: none; border-color: #60a5fa; }
        .modal-actions { display: flex; gap: 1rem; justify-content: flex-end; margin-top: 1.5rem; }

        .alert { padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; }
        .alert-success { background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); color: #22c55e; }
        .alert-error { background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444; }

        @media (max-width: 768px) {
            .header-content { flex-direction: column; gap: 1rem; }
            .nav { gap: 1rem; }
            .main-content { padding: 1rem; }
            .vitrines-grid { grid-template-columns: 1fr; }
            .produtos-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">Vitrines</h1>
            <button class="new-showcase-btn" onclick="openVitrineModal()">
                <i class="fas fa-plus"></i>
                Nova Vitrine
            </button>
        </div>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($_SESSION['success_message']) ?>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars($_SESSION['error_message']) ?>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <!-- Vitrines Grid -->
        <div class="vitrines-grid">
            <?php foreach ($vitrines as $vitrine): ?>
                <div class="vitrine-card" onclick="window.location='?vitrine_id=<?= (int)$vitrine['id'] ?>'">
                    <h3 class="vitrine-title"><?= htmlspecialchars($vitrine['titulo']) ?></h3>
                    <div class="vitrine-stats">
                        <span class="vitrine-count"><?= (int)$vitrine['produtos_count'] ?> produtos</span>
                        <span class="vitrine-status <?= htmlspecialchars($vitrine['status']) ?>"><?= ucfirst(htmlspecialchars($vitrine['status'])) ?></span>
                    </div>
                    <?php if (!empty($vitrine['descricao'])): ?>
                        <p style="color: #9ca3af; font-size: 0.875rem;"><?= htmlspecialchars($vitrine['descricao']) ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Produtos Section -->
        <?php if ($vitrineSelecionadaId): ?>
            <div class="produtos-section">
                <div class="produtos-header">
                    <h2 class="produtos-title">Produtos da Vitrine #<?= (int)$vitrineSelecionadaId ?></h2>
                    <button class="add-product-btn" onclick="openProductModal()">
                        <i class="fas fa-plus"></i>
                        Adicionar Produto
                    </button>
                </div>

                <div class="produtos-grid" id="produtosGrid" data-csrf="<?= htmlspecialchars($CSRF) ?>">
                    <?php foreach ($produtos as $produto): ?>
                        <div class="produto-card" draggable="true" data-id="<?= (int)$produto['id'] ?>">
                            <div class="produto-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h3 class="produto-title"><?= htmlspecialchars($produto['titulo']) ?></h3>
                            <?php if (!empty($produto['descricao'])): ?>
                                <p class="produto-desc"><?= htmlspecialchars($produto['descricao']) ?></p>
                            <?php endif; ?>
                            <div class="produto-actions">
                                <?php $cls = produto_status_class($produto['status']); ?>
                                <span class="status-badge <?= $cls ?>">
                                    <?= ucfirst(htmlspecialchars($produto['status'])) ?>
                                </span>
                                <a href="produto-detalhes.php?id=<?= (int)$produto['id'] ?>" class="btn btn-primary">
                                    <i class="fas fa-edit"></i>
                                    Editar
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <!-- Modal Nova Vitrine -->
    <div id="vitrineModal" class="modal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeVitrineModal()">
                <i class="fas fa-times"></i>
            </button>
            <h2 class="modal-title">Nova Vitrine</h2>
            <form method="POST">
                <input type="hidden" name="action" value="create_vitrine">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($CSRF) ?>">
                <div class="form-group">
                    <label class="form-label">Nome da Vitrine</label>
                    <input type="text" name="nome" class="form-input" required maxlength="255">
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeVitrineModal()">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Criar Vitrine</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Novo Produto -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeProductModal()">
                <i class="fas fa-times"></i>
            </button>
            <h2 class="modal-title">Novo Produto</h2>
            <form method="POST">
                <input type="hidden" name="action" value="create_product">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($CSRF) ?>">
                <div class="form-group">
                    <label class="form-label">Vitrine</label>
                    <select name="vitrine_id" class="form-select" required>
                        <?php foreach ($vitrines as $vitrine): ?>
                            <option value="<?= (int)$vitrine['id'] ?>" <?= $vitrineSelecionadaId===(int)$vitrine['id']?'selected':'' ?>>
                                <?= htmlspecialchars($vitrine['titulo']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Título do Produto</label>
                    <input type="text" name="titulo" class="form-input" required maxlength="255">
                </div>
                <div class="form-group">
                    <label class="form-label">Descrição</label>
                    <textarea name="descricao" class="form-textarea" maxlength="5000"></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeProductModal()">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Criar Produto</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // ======= Modais =======
        function openVitrineModal() {
            document.getElementById('vitrineModal').classList.add('active');
        }
        function closeVitrineModal() {
            document.getElementById('vitrineModal').classList.remove('active');
        }
        function openProductModal() {
            document.getElementById('productModal').classList.add('active');
        }
        function closeProductModal() {
            document.getElementById('productModal').classList.remove('active');
        }

        // ======= Drag and Drop =======
        let draggedElement = null;

        document.addEventListener('DOMContentLoaded', function() {
            const produtosGrid = document.getElementById('produtosGrid');
            if (!produtosGrid) return;

            const produtoCards = produtosGrid.querySelectorAll('.produto-card');

            produtoCards.forEach(card => {
                card.addEventListener('dragstart', function(e) {
                    draggedElement = this;
                    this.classList.add('dragging');
                    e.dataTransfer.effectAllowed = 'move';
                });

                card.addEventListener('dragend', function() {
                    this.classList.remove('dragging');
                    draggedElement = null;
                });

                card.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    e.dataTransfer.dropEffect = 'move';
                });

                card.addEventListener('drop', function(e) {
                    e.preventDefault();
                    if (draggedElement && draggedElement !== this) {
                        const parent = this.parentNode;
                        const draggedIndex = Array.from(parent.children).indexOf(draggedElement);
                        const targetIndex = Array.from(parent.children).indexOf(this);

                        if (draggedIndex < targetIndex) {
                            parent.insertBefore(draggedElement, this.nextSibling);
                        } else {
                            parent.insertBefore(draggedElement, this);
                        }
                        saveProductOrder();
                    }
                });
            });
        });

        function saveProductOrder() {
            const grid = document.getElementById('produtosGrid');
            if (!grid) return;

            const csrf = grid.dataset.csrf;
            const produtos = Array.from(grid.children).map(card => card.dataset.id);

            fetch('', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-Token': csrf
                },
                body: 'action=reorder_products&produtos=' + encodeURIComponent(JSON.stringify(produtos))
            })
            .then(r => r.json())
            .then(json => {
                if (!json.ok) throw new Error(json.error || 'Falha ao salvar');
                console.log('Ordem salva:', json.message);
            })
            .catch(err => {
                console.error('Erro ao salvar ordem:', err);
                alert('Não foi possível salvar a nova ordem dos produtos.');
            });
        }

        // ======= Fechar modais (ESC e overlay) =======
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeVitrineModal();
                closeProductModal();
            }
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList && e.target.classList.contains('modal')) {
                e.target.classList.remove('active');
            }
        });
    </script>
</body>
</html>
