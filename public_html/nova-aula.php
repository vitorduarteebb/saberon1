<?php
// Configurações de erro para produção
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
    'name' => $_SESSION['user_name'],
    'email' => $_SESSION['user_email'] ?? '',
    'role' => $_SESSION['user_role']
];

// Obter parâmetros da URL
$produto_id = (int)($_GET['produto_id'] ?? 0);
$modulo_id = (int)($_GET['modulo_id'] ?? 0);

if (!$produto_id || !$modulo_id) {
    header('Location: vitrines.php');
    exit;
}

// Buscar dados do produto e módulo
try {
    $stmt = $pdo->prepare("
        SELECT vp.*, v.titulo as vitrine_name 
        FROM vitrine_produtos vp 
        JOIN vitrines v ON vp.vitrine_id = v.id 
        WHERE vp.id = ?
    ");
    $stmt->execute([$produto_id]);
    $produto = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro na consulta do produto: " . $e->getMessage());
    $produto = null;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM produto_modulos WHERE id = ?");
    $stmt->execute([$modulo_id]);
    $modulo = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro na consulta do módulo: " . $e->getMessage());
    $modulo = null;
}

if (!$produto || !$modulo) {
    header('Location: vitrines.php');
    exit;
}

// Processar salvamento da aula
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'save_lesson') {
    error_log("DEBUG: POST recebido para salvar aula - " . print_r($_POST, true));
    
    $titulo = trim($_POST['titulo'] ?? '');
    $midia_url = trim($_POST['midia_url'] ?? '');
    $conteudo = trim($_POST['conteudo'] ?? '');
    $formato = trim($_POST['formato'] ?? 'padrao');
    $resumo = trim($_POST['resumo'] ?? '');
    
    error_log("DEBUG: Dados processados - titulo: '$titulo', produto_id: $produto_id, modulo_id: $modulo_id");
    
    if ($titulo) {
        try {
            // Criar tabela produto_aulas se não existir (estrutura simplificada)
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS produto_aulas (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    produto_id INT NOT NULL,
                    modulo_id INT NOT NULL,
                    titulo VARCHAR(255) NOT NULL,
                    conteudo TEXT,
                    ordem INT DEFAULT 0,
                    status VARCHAR(20) DEFAULT 'ativo',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            ");
            
            // Obter próxima ordem
            $stmt = $pdo->prepare("SELECT COALESCE(MAX(ordem), 0) + 1 as next_order FROM produto_aulas WHERE modulo_id = ?");
            $stmt->execute([$modulo_id]);
            $next_order = $stmt->fetch(PDO::FETCH_ASSOC)['next_order'];
            
            // Upload de miniatura removido para simplificar
            
            // Inserir nova aula (campos básicos apenas)
            $stmt = $pdo->prepare("
                INSERT INTO produto_aulas (produto_id, modulo_id, titulo, conteudo, ordem, status) 
                VALUES (?, ?, ?, ?, ?, 'ativo')
            ");
            $stmt->execute([$produto_id, $modulo_id, $titulo, $conteudo, $next_order]);
            
            // Log de debug
            error_log("Aula criada: produto_id=$produto_id, modulo_id=$modulo_id, titulo=$titulo, ordem=$next_order");
            
            // Verificar se realmente foi inserida
            $stmt = $pdo->prepare("SELECT * FROM produto_aulas WHERE titulo = ? AND produto_id = ? AND modulo_id = ?");
            $stmt->execute([$titulo, $produto_id, $modulo_id]);
            $aula_criada = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($aula_criada) {
                error_log("Aula confirmada no banco: ID=" . $aula_criada['id']);
                $_SESSION['success_message'] = "Aula '{$titulo}' salva com sucesso! (ID: {$aula_criada['id']})";
            } else {
                error_log("ERRO: Aula não encontrada no banco após inserção!");
                $_SESSION['error_message'] = "Erro: Aula não foi salva no banco de dados!";
            }
            
            // Redirecionar para evitar reenvio
            header('Location: produto-detalhes.php?id=' . $produto_id);
            exit;
        } catch (PDOException $e) {
            error_log("Erro ao salvar aula: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            $_SESSION['error_message'] = "Erro ao salvar aula: " . $e->getMessage();
        }
    } else {
        $_SESSION['error_message'] = "Título da aula é obrigatório!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Conteúdo - <?= htmlspecialchars($produto['titulo']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #0f0f0f;
            color: white;
            min-height: 100vh;
        }

        /* Header */
        .header {
            background-color: #000000;
            padding: 1rem 2rem;
            border-bottom: 1px solid #333;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #60a5fa;
        }

        .toggle-switch {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background-color: #1a1a1a;
            padding: 0.25rem 0.75rem;
            border-radius: 1rem;
            border: 1px solid #374151;
        }

        .toggle-switch input[type="checkbox"] {
            display: none;
        }

        .toggle-slider {
            width: 2rem;
            height: 1rem;
            background-color: #374151;
            border-radius: 1rem;
            position: relative;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .toggle-slider::before {
            content: '';
            position: absolute;
            width: 0.75rem;
            height: 0.75rem;
            border-radius: 50%;
            background-color: white;
            top: 0.125rem;
            left: 0.125rem;
            transition: transform 0.3s;
        }

        .toggle-switch input[type="checkbox"]:checked + .toggle-slider {
            background-color: #60a5fa;
        }

        .toggle-switch input[type="checkbox"]:checked + .toggle-slider::before {
            transform: translateX(1rem);
        }

        .toggle-label {
            font-size: 0.875rem;
            font-weight: 500;
            color: white;
        }

        /* Navigation */
        .nav {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-item {
            color: #9ca3af;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
            position: relative;
        }

        .nav-item:hover {
            color: white;
        }

        .nav-item.active {
            color: #3bbcf2;
        }

        .nav-item.active::after {
            content: '';
            position: absolute;
            bottom: -0.5rem;
            left: 0;
            right: 0;
            height: 2px;
            background: #3bbcf2;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .icon-btn {
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 0.375rem;
            transition: all 0.2s;
        }

        .icon-btn:hover {
            background-color: #374151;
            color: white;
        }

        .user-dropdown {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 0.375rem;
            transition: background-color 0.2s;
        }

        .user-dropdown:hover {
            background-color: #374151;
        }

        .user-avatar {
            width: 2rem;
            height: 2rem;
            background-color: #ff6b9d;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
        }

        /* Main Content */
        .main-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 2rem;
        }

        /* Content Area */
        .content-area {
            background-color: transparent;
            padding: 0;
        }

        .breadcrumb {
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .breadcrumb-link {
            color: #9ca3af;
            text-decoration: none;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.2s;
        }

        .breadcrumb-link:hover {
            color: white;
        }

        .breadcrumb-action {
            background: #3bbcf2;
            border: none;
            border-radius: 0.5rem;
            padding: 0.75rem 1.5rem;
            color: white;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
        }

        .breadcrumb-action:hover {
            background: #1ea6e0;
            transform: translateY(-1px);
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: bold;
            color: white;
            margin-bottom: 0.75rem;
        }

        .content-meta {
            color: #9ca3af;
            font-size: 1.125rem;
            margin-bottom: 2.5rem;
        }

        .content-tabs {
            display: flex;
            gap: 2rem;
            margin-bottom: 3rem;
            border-bottom: 1px solid #374151;
        }

        .tab {
            background: none;
            border: none;
            color: #9ca3af;
            font-weight: 500;
            padding: 1rem 0;
            cursor: pointer;
            position: relative;
            transition: color 0.2s;
            font-size: 1rem;
        }

        .tab:hover {
            color: white;
        }

        .tab.active {
            color: #3bbcf2;
        }

        .tab.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 3px;
            background: #3bbcf2;
        }

        /* Form Fields */
        .form-group {
            margin-bottom: 2rem;
        }

        .form-label {
            display: block;
            color: #9ca3af;
            font-weight: 500;
            margin-bottom: 0.75rem;
            font-size: 0.875rem;
        }

        .form-input {
            width: 100%;
            background-color: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 0.5rem;
            padding: 1rem;
            color: white;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: #3bbcf2;
        }

        .form-input::placeholder {
            color: #6b7280;
        }

        .form-textarea {
            width: 100%;
            background-color: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 0.5rem;
            padding: 1rem;
            color: white;
            font-size: 1rem;
            min-height: 300px;
            resize: vertical;
            transition: border-color 0.2s;
        }

        .form-textarea:focus {
            outline: none;
            border-color: #3bbcf2;
        }

        /* Editor Toolbar */
        .editor-toolbar {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem;
            background-color: #1a1a1a;
            border: 1px solid #374151;
            border-bottom: none;
            border-radius: 0.5rem 0.5rem 0 0;
        }

        .toolbar-btn {
            background: none;
            border: none;
            color: #9ca3af;
            padding: 0.5rem;
            border-radius: 0.25rem;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 2rem;
            height: 2rem;
        }

        .toolbar-btn:hover {
            background-color: #374151;
            color: white;
        }

        .toolbar-btn.active {
            background: #3bbcf2;
            color: #fff;
        }

        .toolbar-btn strong {
            font-weight: bold;
            font-size: 0.875rem;
        }

        .toolbar-btn i {
            font-size: 0.875rem;
        }

        .toolbar-btn span {
            font-size: 0.875rem;
            font-weight: bold;
        }

        .more-options {
            margin-left: auto;
        }

        /* Content Editor */
        .content-editor {
            width: 100%;
            background-color: #1a1a1a;
            border: 1px solid #374151;
            border-top: none;
            border-radius: 0 0 0.5rem 0.5rem;
            padding: 1rem;
            color: white;
            font-size: 1rem;
            min-height: 300px;
            resize: vertical;
            transition: border-color 0.2s;
            outline: none;
        }

        .content-editor:focus {
            border-color: #3bbcf2;
        }

        .content-editor:empty:before {
            content: attr(placeholder);
            color: #6b7280;
            pointer-events: none;
        }

        .content-editor p {
            margin: 0 0 1rem 0;
        }

        .content-editor h1, .content-editor h2, .content-editor h3 {
            margin: 0 0 1rem 0;
            font-weight: bold;
        }

        .content-editor ul, .content-editor ol {
            margin: 0 0 1rem 0;
            padding-left: 1.5rem;
        }

        .content-editor blockquote {
            margin: 0 0 1rem 0;
            padding-left: 1rem;
            border-left: 3px solid #3bbcf2;
            color: #9ca3af;
        }

        .content-editor code {
            background-color: #374151;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-family: 'Courier New', monospace;
        }

        .content-editor pre {
            background-color: #374151;
            padding: 1rem;
            border-radius: 0.5rem;
            overflow-x: auto;
            margin: 0 0 1rem 0;
        }

        .content-editor table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 0 1rem 0;
        }

        .content-editor th, .content-editor td {
            border: 1px solid #374151;
            padding: 0.5rem;
            text-align: left;
        }

        .content-editor th {
            background-color: #374151;
            font-weight: bold;
        }

        /* Thumbnail Preview */
        .thumbnail-preview {
            position: relative;
            margin-top: 1rem;
            border-radius: 0.5rem;
            overflow: hidden;
            border: 1px solid #374151;
        }

        .thumbnail-preview img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            display: block;
        }

        .remove-thumbnail {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            background-color: rgba(220, 38, 38, 0.9);
            border: none;
            border-radius: 50%;
            width: 2rem;
            height: 2rem;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .remove-thumbnail:hover {
            background-color: #dc2626;
            transform: scale(1.1);
        }

        /* Alert Messages */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
        }

        .alert-success {
            background-color: #065f46;
            color: #10b981;
            border: 1px solid #10b981;
        }

        .alert-error {
            background-color: #7f1d1d;
            color: #ef4444;
            border: 1px solid #ef4444;
        }

        .alert i {
            font-size: 1.125rem;
        }

        .platforms-list {
            margin-top: 0.75rem;
            font-size: 0.75rem;
            color: #6b7280;
            line-height: 1.5;
        }

        .connect-link {
            color: #ff6b9d;
            text-decoration: none;
            font-size: 0.875rem;
            margin-top: 0.75rem;
            display: inline-block;
            transition: color 0.2s;
        }

        .connect-link:hover {
            color: #ff5a8a;
        }

        /* Sidebar */
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .sidebar-section {
            background-color: #1a1a1a;
            border-radius: 0.75rem;
            padding: 1.5rem;
            border: 1px solid #374151;
        }

        .sidebar-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: white;
            margin-bottom: 1rem;
        }

        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .action-buttons-top {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .btn {
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .btn-primary {
            background: #ff6b9d;
            color: white;
        }

        .btn-primary:hover {
            background: #ff5a8a;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #374151;
            color: #9ca3af;
        }

        .btn-secondary:hover {
            background: #4b5563;
            color: white;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-outline {
            background: transparent;
            border: 1px solid #374151;
            color: #9ca3af;
        }

        .btn-outline:hover {
            background: #374151;
            color: white;
        }

        .form-select {
            width: 100%;
            background-color: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 0.5rem;
            padding: 0.75rem;
            color: white;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        .form-select:focus {
            outline: none;
            border-color: #3bbcf2;
        }

        .upload-area {
            border: 2px dashed #3bbcf2;
            border-radius: 0.5rem;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.2s;
            cursor: pointer;
            background-color: transparent;
            color: #9ca3af;
        }

        .upload-area:hover {
            border-color: #1ea6e0;
            background-color: rgba(59,188,242,.08);
        }

        .upload-icon {
            font-size: 1.5rem;
            color: #3bbcf2;
            margin-bottom: 0.5rem;
        }

        .upload-text {
            color: #3bbcf2;
            font-size: 0.875rem;
            font-weight: 500;
        }

        /* WhatsApp Float */
        .whatsapp-float {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: #25d366;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            transition: all 0.3s;
            z-index: 1000;
        }

        .whatsapp-float:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .main-content {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                order: -1;
            }
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }

            .nav {
                gap: 1rem;
            }

            .main-content {
                padding: 1rem;
            }

            .content-area {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo-section">
                <div class="logo">Saber ON</div>
                <div class="toggle-switch">
                    <input type="checkbox" id="theme-toggle" checked>
                    <label for="theme-toggle" class="toggle-slider"></label>
                    <span class="toggle-label">ON</span>
                </div>
            </div>
            
            <nav class="nav">
                <a href="dashboard.php" class="nav-item">Dashboard</a>
                <a href="vitrines.php" class="nav-item active">Vitrines</a>
                <a href="#" class="nav-item">Usuários</a>
                <!-- Vendas e Atendimento ocultos por solicitação -->
            </nav>
            
            <div class="header-actions">
                <button class="icon-btn" title="Configurações">
                    <i class="fas fa-cog"></i>
                </button>
                <button class="icon-btn" title="Modo claro/escuro">
                    <i class="fas fa-sun"></i>
                </button>
                <div class="user-dropdown">
                    <div class="user-avatar">
                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                    </div>
                    <i class="fas fa-chevron-down"></i>
                </div>
            </div>
        </div>
    </header>

    <main class="main-content">
        <!-- Content Area -->
        <div class="content-area">
            <div class="breadcrumb">
                <a href="produto-detalhes.php?id=<?= $produto_id ?>" class="breadcrumb-link">
                    <i class="fas fa-arrow-left"></i>
                    Voltar para <?= htmlspecialchars($produto['titulo']) ?>
                </a>
                <button class="breadcrumb-action">
                    <i class="fas fa-plus"></i>
                    Novo Conteúdo
                </button>
            </div>

            <h1 class="page-title">Novo conteúdo</h1>
            <div class="content-meta"><?= htmlspecialchars($modulo['nome']) ?> | Padrão</div>

            <div class="content-tabs">
                <button class="tab active">Conteúdo</button>
            </div>

            <!-- Mensagens de Sucesso/Erro -->
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?= htmlspecialchars($_SESSION['success_message']) ?>
                </div>
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= htmlspecialchars($_SESSION['error_message']) ?>
                </div>
                <?php unset($_SESSION['error_message']); ?>
            <?php endif; ?>

            <form id="contentForm" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="save_lesson">
                <input type="hidden" name="produto_id" value="<?= $produto_id ?>">
                <input type="hidden" name="modulo_id" value="<?= $modulo_id ?>">
                
                <div class="form-group">
                    <label for="titulo" class="form-label">Título</label>
                    <input type="text" id="titulo" name="titulo" class="form-input" value="Novo conteúdo" required>
                </div>

                <div class="form-group" id="media-url-group">
                    <label for="midia_url" class="form-label" id="media-label">Mídia URL</label>
                    <input type="url" id="midia_url" name="midia_url" class="form-input" placeholder="Insira o link completo com https://">
                    <div class="platforms-list" id="platforms-list">
                        Compatível com: Adilo, Builderall, Bunny, Dyntube, Eplay, Gumlet, HostVSL, Hotmart, Instagram, JWPlayer, KillerPlayer, Loom, PandaVideo, SafeVideo, ScreencastMatic, SmartPlayer, Spotify, Spotlightr, Strapcast, Streamyard, Ted, VTurb, Vadoo, VdoCipher, Videofront, Vidyard, Vimeo, Voomly, Wistia e Youtube
                    </div>
                    <a href="#" class="connect-link">Conectar conteúdo existente</a>
                </div>

                <div class="form-group">
                    <label for="conteudo" class="form-label">Conteúdo</label>
                    
                    <!-- Editor Toolbar -->
                    <div class="editor-toolbar">
                        <button type="button" class="toolbar-btn" onclick="insertContent('+')" title="Adicionar">
                            <i class="fas fa-plus"></i>
                        </button>
                        <button type="button" class="toolbar-btn" onclick="formatText('bold')" title="Negrito">
                            <strong>T</strong>
                        </button>
                        <button type="button" class="toolbar-btn" onclick="formatText('heading')" title="Cabeçalho">
                            <strong>H</strong>
                        </button>
                        <button type="button" class="toolbar-btn" onclick="insertLink()" title="Link">
                            <i class="fas fa-link"></i>
                        </button>
                        <button type="button" class="toolbar-btn" onclick="insertContent('document')" title="Documento">
                            <i class="fas fa-file-alt"></i>
                        </button>
                        <button type="button" class="toolbar-btn" onclick="insertImage()" title="Imagem">
                            <i class="fas fa-image"></i>
                        </button>
                        <button type="button" class="toolbar-btn" onclick="formatText('bullet')" title="Lista com marcadores">
                            <i class="fas fa-list-ul"></i>
                        </button>
                        <button type="button" class="toolbar-btn" onclick="formatText('number')" title="Lista numerada">
                            <i class="fas fa-list-ol"></i>
                        </button>
                        <button type="button" class="toolbar-btn" onclick="insertTable()" title="Tabela">
                            <i class="fas fa-table"></i>
                        </button>
                        <button type="button" class="toolbar-btn" onclick="insertContent('warning')" title="Aviso">
                            <i class="fas fa-exclamation-triangle"></i>
                        </button>
                        <button type="button" class="toolbar-btn" onclick="insertContent('divider')" title="Divisor">
                            <span>--</span>
                        </button>
                        <button type="button" class="toolbar-btn" onclick="insertContent('quote')" title="Citação">
                            <i class="fas fa-quote-right"></i>
                        </button>
                        <button type="button" class="toolbar-btn" onclick="formatText('code')" title="Código">
                            <i class="fas fa-code"></i>
                        </button>
                        <button type="button" class="toolbar-btn" onclick="formatText('json')" title="JSON">
                            <i class="fas fa-brackets-curly"></i>
                        </button>
                        <button type="button" class="toolbar-btn more-options" onclick="showMoreOptions()" title="Mais opções">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                    </div>
                    
                    <!-- Content Editor -->
                    <div class="content-editor" id="contentEditor" contenteditable="true" placeholder="Digite o conteúdo da aula..."></div>
                    <textarea id="conteudo" name="conteudo" style="display: none;"></textarea>
                </div>
            </form>
        </div>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Action Buttons -->
            <div class="sidebar-section">
                <div class="action-buttons-top">
                    <button class="btn btn-secondary">
                        <i class="fas fa-save"></i>
                        Salvar Texto
                    </button>
                    <button class="btn btn-outline">
                        <i class="fas fa-file-alt"></i>
                        Rascunho
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <button class="btn btn-danger">
                        <i class="fas fa-trash"></i>
                        Deletar
                    </button>
                </div>
                
                <div class="form-group">
                    <label for="formato" class="form-label">Formato</label>
                    <select id="formato" name="formato" class="form-select">
                        <option value="padrao">Padrão</option>
                        <option value="prova">Prova</option>
                        <option value="live-youtube">Live - Youtube</option>
                        <option value="live-vimeo">Live - Vimeo</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="resumo" class="form-label">Resumo</label>
                    <textarea id="resumo" name="resumo" class="form-textarea" style="min-height: 100px;" placeholder="Digite um resumo da aula..."></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Miniatura</label>
                    <div class="upload-area" onclick="document.getElementById('thumbnail-upload').click()">
                        <i class="fas fa-arrow-up upload-icon"></i>
                        <div class="upload-text">Enviar</div>
                    </div>
                    <input type="file" id="thumbnail-upload" name="miniatura" accept="image/*" style="display: none;">
                    <div id="thumbnail-preview" class="thumbnail-preview" style="display: none;">
                        <img id="preview-image" src="" alt="Preview">
                        <button type="button" class="remove-thumbnail" onclick="removeThumbnail()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>

                <div class="action-buttons">
                    <button type="button" class="btn btn-outline">
                        <i class="fas fa-eye"></i>
                        Pré-visualizar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Salvar Aula
                    </button>
                </div>
            </div>
        </div>
    </main>

    <a href="https://wa.me/5511999999999" target="_blank" class="whatsapp-float">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script>
        // Funcionalidade do toggle de tema
        document.getElementById('theme-toggle').addEventListener('change', function() {
            console.log(`Tema alterado para: ${this.checked ? 'Escuro' : 'Claro'}`);
        });

        // Função para inserir conteúdo
        function insertContent(type) {
            const editor = document.getElementById('contentEditor');
            const selection = window.getSelection();
            
            switch(type) {
                case '+':
                    // Adicionar novo parágrafo
                    const p = document.createElement('p');
                    p.innerHTML = '<br>';
                    editor.appendChild(p);
                    break;
                case 'document':
                    // Inserir documento
                    const doc = document.createElement('div');
                    doc.innerHTML = '<p><strong>📄 Documento</strong></p><p>Conteúdo do documento aqui...</p>';
                    editor.appendChild(doc);
                    break;
                case 'warning':
                    // Inserir aviso
                    const warning = document.createElement('div');
                    warning.innerHTML = '<div style="background: #ff6b9d20; border-left: 3px solid #ff6b9d; padding: 1rem; margin: 1rem 0;"><strong>⚠️ Aviso:</strong> Texto do aviso aqui...</div>';
                    editor.appendChild(warning);
                    break;
                case 'divider':
                    // Inserir divisor
                    const divider = document.createElement('hr');
                    divider.style.border = '1px solid #374151';
                    divider.style.margin = '1rem 0';
                    editor.appendChild(divider);
                    break;
                case 'quote':
                    // Inserir citação
                    const quote = document.createElement('blockquote');
                    quote.innerHTML = 'Citação aqui...';
                    editor.appendChild(quote);
                    break;
            }
            
            // Atualizar textarea oculta
            updateHiddenTextarea();
        }

        // Função para formatar texto
        function formatText(type) {
            const editor = document.getElementById('contentEditor');
            const selection = window.getSelection();
            
            if (selection.rangeCount > 0) {
                const range = selection.getRangeAt(0);
                
                switch(type) {
                    case 'bold':
                        document.execCommand('bold');
                        break;
                    case 'heading':
                        const heading = document.createElement('h2');
                        heading.innerHTML = 'Novo Cabeçalho';
                        range.deleteContents();
                        range.insertNode(heading);
                        break;
                    case 'bullet':
                        document.execCommand('insertUnorderedList');
                        break;
                    case 'number':
                        document.execCommand('insertOrderedList');
                        break;
                    case 'code':
                        const code = document.createElement('code');
                        code.innerHTML = 'código aqui';
                        range.deleteContents();
                        range.insertNode(code);
                        break;
                    case 'json':
                        const pre = document.createElement('pre');
                        pre.innerHTML = '{\n  "exemplo": "json"\n}';
                        range.deleteContents();
                        range.insertNode(pre);
                        break;
                }
            }
            
            // Atualizar textarea oculta
            updateHiddenTextarea();
        }

        // Função para inserir link
        function insertLink() {
            const url = prompt('Digite a URL do link:');
            if (url) {
                const link = document.createElement('a');
                link.href = url;
                link.textContent = url;
                link.target = '_blank';
                
                const editor = document.getElementById('contentEditor');
                const selection = window.getSelection();
                if (selection.rangeCount > 0) {
                    const range = selection.getRangeAt(0);
                    range.deleteContents();
                    range.insertNode(link);
                } else {
                    editor.appendChild(link);
                }
            }
            
            // Atualizar textarea oculta
            updateHiddenTextarea();
        }

        // Função para inserir imagem
        function insertImage() {
            const url = prompt('Digite a URL da imagem:');
            if (url) {
                const img = document.createElement('img');
                img.src = url;
                img.style.maxWidth = '100%';
                img.style.height = 'auto';
                img.style.margin = '1rem 0';
                
                const editor = document.getElementById('contentEditor');
                const selection = window.getSelection();
                if (selection.rangeCount > 0) {
                    const range = selection.getRangeAt(0);
                    range.deleteContents();
                    range.insertNode(img);
                } else {
                    editor.appendChild(img);
                }
            }
            
            // Atualizar textarea oculta
            updateHiddenTextarea();
        }

        // Função para inserir tabela
        function insertTable() {
            const rows = prompt('Número de linhas:', '3');
            const cols = prompt('Número de colunas:', '3');
            
            if (rows && cols) {
                const table = document.createElement('table');
                
                // Cabeçalho
                const thead = document.createElement('thead');
                const headerRow = document.createElement('tr');
                for (let i = 0; i < cols; i++) {
                    const th = document.createElement('th');
                    th.textContent = `Coluna ${i + 1}`;
                    headerRow.appendChild(th);
                }
                thead.appendChild(headerRow);
                table.appendChild(thead);
                
                // Corpo
                const tbody = document.createElement('tbody');
                for (let i = 0; i < rows; i++) {
                    const tr = document.createElement('tr');
                    for (let j = 0; j < cols; j++) {
                        const td = document.createElement('td');
                        td.textContent = `Linha ${i + 1}, Col ${j + 1}`;
                        tr.appendChild(td);
                    }
                    tbody.appendChild(tr);
                }
                table.appendChild(tbody);
                
                const editor = document.getElementById('contentEditor');
                editor.appendChild(table);
            }
            
            // Atualizar textarea oculta
            updateHiddenTextarea();
        }

        // Função para mostrar mais opções
        function showMoreOptions() {
            alert('Mais opções em desenvolvimento!');
        }

        // Função para atualizar textarea oculta
        function updateHiddenTextarea() {
            const editor = document.getElementById('contentEditor');
            const textarea = document.getElementById('conteudo');
            textarea.value = editor.innerHTML;
        }

        // Event listener para atualizar textarea quando editor muda
        document.addEventListener('DOMContentLoaded', function() {
            const editor = document.getElementById('contentEditor');
            editor.addEventListener('input', updateHiddenTextarea);
            editor.addEventListener('paste', function() {
                setTimeout(updateHiddenTextarea, 100);
            });
            
            // Event listener para mudança de formato
            const formatoSelect = document.getElementById('formato');
            formatoSelect.addEventListener('change', function() {
                updateFormatInterface(this.value);
            });
            
            // Inicializar interface baseada no formato atual
            updateFormatInterface(formatoSelect.value);
        });

        // Função para atualizar interface baseada no formato
        function updateFormatInterface(formato) {
            const mediaLabel = document.getElementById('media-label');
            const mediaInput = document.getElementById('midia_url');
            const platformsList = document.getElementById('platforms-list');
            const contentMeta = document.querySelector('.content-meta');
            
            switch(formato) {
                case 'live-youtube':
                    mediaLabel.textContent = 'Youtube Live URL';
                    mediaInput.placeholder = 'Insira o link completo com https://';
                    platformsList.innerHTML = 'Copie e cole o link da sua live no <strong>Youtube</strong>';
                    contentMeta.textContent = 'Bônus Vendas | Live - Youtube';
                    break;
                case 'live-vimeo':
                    mediaLabel.textContent = 'Vimeo Live URL';
                    mediaInput.placeholder = 'Insira o link completo com https://';
                    platformsList.innerHTML = 'Copie e cole o link da sua live no <strong>Vimeo</strong>';
                    contentMeta.textContent = 'Bônus Vendas | Live - Vimeo';
                    break;
                case 'prova':
                    mediaLabel.textContent = 'Mídia URL';
                    mediaInput.placeholder = 'Insira o link completo com https://';
                    platformsList.innerHTML = 'Compatível com: Adilo, Builderall, Bunny, Dyntube, Eplay, Gumlet, HostVSL, Hotmart, Instagram, JWPlayer, KillerPlayer, Loom, PandaVideo, SafeVideo, ScreencastMatic, SmartPlayer, Spotify, Spotlightr, Strapcast, Streamyard, Ted, VTurb, Vadoo, VdoCipher, Videofront, Vidyard, Vimeo, Voomly, Wistia e Youtube';
                    contentMeta.textContent = 'Bônus Vendas | Prova';
                    break;
                default: // padrão
                    mediaLabel.textContent = 'Mídia URL';
                    mediaInput.placeholder = 'Insira o link completo com https://';
                    platformsList.innerHTML = 'Compatível com: Adilo, Builderall, Bunny, Dyntube, Eplay, Gumlet, HostVSL, Hotmart, Instagram, JWPlayer, KillerPlayer, Loom, PandaVideo, SafeVideo, ScreencastMatic, SmartPlayer, Spotify, Spotlightr, Strapcast, Streamyard, Ted, VTurb, Vadoo, VdoCipher, Videofront, Vidyard, Vimeo, Voomly, Wistia e Youtube';
                    contentMeta.textContent = 'Bônus Vendas | Padrão';
                    break;
            }
        }

        // Funcionalidade dos botões da sidebar
        document.querySelectorAll('.btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const text = this.textContent.trim();
                console.log(`Botão clicado: ${text}`);
                
                if (text.includes('Deletar')) {
                    if (confirm('Tem certeza que deseja deletar este conteúdo?')) {
                        document.getElementById('conteudo').value = '';
                        document.getElementById('contentEditor').innerHTML = '';
                        alert('Conteúdo deletado!');
                    }
                } else if (text.includes('Salvar')) {
                    updateHiddenTextarea();
                    // Submeter o formulário
                    document.getElementById('contentForm').submit();
                } else if (text.includes('Pré-visualizar')) {
                    updateHiddenTextarea();
                    const content = document.getElementById('conteudo').value;
                    if (content.trim()) {
                        const newWindow = window.open('', '_blank');
                        newWindow.document.write(`
                            <html>
                                <head>
                                    <title>Pré-visualização</title>
                                    <style>
                                        body { 
                                            font-family: Arial, sans-serif; 
                                            max-width: 800px; 
                                            margin: 0 auto; 
                                            padding: 2rem;
                                            background-color: #1a1a1a;
                                            color: white;
                                        }
                                        table { border-collapse: collapse; width: 100%; }
                                        th, td { border: 1px solid #374151; padding: 0.5rem; }
                                        th { background-color: #374151; }
                                        code { background-color: #374151; padding: 0.25rem 0.5rem; border-radius: 0.25rem; }
                                        blockquote { border-left: 3px solid #ff6b9d; padding-left: 1rem; color: #9ca3af; }
                                    </style>
                                </head>
                                <body>
                                    <h1>Pré-visualização do Conteúdo</h1>
                                    <div>${content}</div>
                                </body>
                            </html>
                        `);
                    } else {
                        alert('Digite algum conteúdo antes de pré-visualizar!');
                    }
                } else {
                    alert(`Funcionalidade "${text}" em desenvolvimento!`);
                }
            });
        });

        // Funcionalidade do upload de miniatura
        document.getElementById('thumbnail-upload').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Verificar se é uma imagem
                if (!file.type.startsWith('image/')) {
                    alert('Por favor, selecione apenas arquivos de imagem!');
                    return;
                }
                
                // Verificar tamanho do arquivo (máximo 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('O arquivo deve ter no máximo 5MB!');
                    return;
                }
                
                // Criar URL para pré-visualização
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('thumbnail-preview');
                    const previewImage = document.getElementById('preview-image');
                    
                    previewImage.src = e.target.result;
                    preview.style.display = 'block';
                    
                    // Esconder área de upload
                    document.querySelector('.upload-area').style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        });

        // Função para remover miniatura
        function removeThumbnail() {
            const preview = document.getElementById('thumbnail-preview');
            const uploadArea = document.querySelector('.upload-area');
            const fileInput = document.getElementById('thumbnail-upload');
            
            preview.style.display = 'none';
            uploadArea.style.display = 'block';
            fileInput.value = '';
        }

        // Funcionalidade do link conectar conteúdo
        document.querySelector('.connect-link').addEventListener('click', function(e) {
            e.preventDefault();
            alert('Funcionalidade de conectar conteúdo existente em desenvolvimento!');
        });
    </script>
</body>
</html>
