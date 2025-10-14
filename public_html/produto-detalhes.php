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

// Geração de IDs públicos curtos (6 caracteres)
function generatePublicId($length = 6) {
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // sem caracteres ambíguos
    $max = strlen($alphabet) - 1;
    $id = '';
    for ($i = 0; $i < $length; $i++) {
        $id .= $alphabet[random_int(0, $max)];
    }
    return $id;
}

// Verificar se o usuário está logado
error_log("Debug: Verificando sessão. user_id: " . (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'não definido'));
error_log("Debug: user_role: " . (isset($_SESSION['user_role']) ? $_SESSION['user_role'] : 'não definido'));

if (!isset($_SESSION['user_id'])) {
    error_log("Debug: Usuário não logado, redirecionando para index.php");
    header('Location: index.php');
    exit;
}

// Verificar se é admin (temporariamente desabilitado para debug)
if (isset($_SESSION['user_role']) && $_SESSION['user_role'] !== 'admin') {
    error_log("Debug: Usuário não é admin. Role: " . $_SESSION['user_role']);
    // header('Location: dashboard.php');
    // exit;
}

// Dados do usuário
$user = [
    'name' => $_SESSION['user_name'],
    'email' => $_SESSION['user_email'] ?? '',
    'role' => $_SESSION['user_role']
];

// Obter ID do produto da URL
$produto_id = (int)($_GET['id'] ?? 0);

if (!$produto_id) {
    header('Location: vitrines.php');
    exit;
}

// Processar criação de novo módulo
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'create_module') {
    $module_name = trim($_POST['module_name'] ?? '');
    $module_type = trim($_POST['module_type'] ?? '');
    // Normalizar valores aceitos do tipo
    if ($module_type === 'temporada') $module_type = 'modulo';
    if ($module_type === 'parte') $module_type = 'bonus';
    
    // Se não foi fornecido nome, usar um padrão baseado no tipo
    if (empty($module_name)) {
        $defaultMap = ['modulo' => 'Módulo', 'bonus' => 'Bônus'];
        $label = $defaultMap[$module_type] ?? ucfirst($module_type);
        $module_name = $label . ' ' . date('Y-m-d H:i');
    }
    
    if ($module_type) {
        try {
            // Criar tabela produto_modulos se não existir (usando exec, não prepare)
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS produto_modulos (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    public_id VARCHAR(12) UNIQUE,
                    produto_id INT NOT NULL,
                    nome VARCHAR(255) NOT NULL,
                    tipo VARCHAR(50) NOT NULL,
                    status VARCHAR(50) DEFAULT 'draft',
                    numero INT DEFAULT 0,
                    visualizacoes INT DEFAULT 0,
                    likes INT DEFAULT 0,
                    dislikes INT DEFAULT 0,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            ");
            // Garantir coluna public_id exista
            try { $pdo->exec("ALTER TABLE produto_modulos ADD COLUMN public_id VARCHAR(12) UNIQUE"); } catch (Throwable $e) {}
            
            // Obter próximo número de módulo
            $stmt = $pdo->prepare("SELECT COALESCE(MAX(numero), 0) + 1 as next_num FROM produto_modulos WHERE produto_id = ?");
            $stmt->execute([$produto_id]);
            $next_num = $stmt->fetch(PDO::FETCH_ASSOC)['next_num'];
            
            // Inserir novo módulo
            $publicId = generatePublicId();
            $stmt = $pdo->prepare("
                INSERT INTO produto_modulos (public_id, produto_id, nome, tipo, status, numero) 
                VALUES (?, ?, ?, ?, 'draft', ?)
            ");
            $stmt->execute([$publicId, $produto_id, $module_name, $module_type, $next_num]);
            
            $_SESSION['success_message'] = "Seção '{$module_name}' criada com sucesso!";
        } catch (PDOException $e) {
            error_log("Erro ao criar módulo: " . $e->getMessage());
            $_SESSION['error_message'] = "Erro ao criar seção: " . $e->getMessage();
        }
    } else {
        $_SESSION['error_message'] = "Tipo da seção é obrigatório!";
    }
    
    header('Location: ' . $_SERVER['PHP_SELF'] . '?id=' . $produto_id);
    exit;
}

// Processar criação de nova aula
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'create_lesson') {
    $lesson_name = trim($_POST['lesson_name'] ?? '');
    $lesson_type = trim($_POST['lesson_type'] ?? '');
    $lesson_status = trim($_POST['lesson_status'] ?? 'draft');
    $modulo_id = (int)($_POST['modulo_id'] ?? 0);
    
    if ($lesson_name && $lesson_type && $modulo_id) {
        try {
            // Criar tabela produto_aulas se não existir (usando exec, não prepare)
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS produto_aulas (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    public_id VARCHAR(12) UNIQUE,
                    produto_id INT NOT NULL,
                    modulo_id INT NOT NULL,
                    nome VARCHAR(255) NOT NULL,
                    tipo VARCHAR(50) NOT NULL,
                    status VARCHAR(50) DEFAULT 'draft',
                    numero INT DEFAULT 0,
                    visualizacoes INT DEFAULT 0,
                    likes INT DEFAULT 0,
                    dislikes INT DEFAULT 0,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            ");
            // Garantir coluna public_id exista
            try { $pdo->exec("ALTER TABLE produto_aulas ADD COLUMN public_id VARCHAR(12) UNIQUE"); } catch (Throwable $e) {}
            
            // Obter próximo número de aula no módulo
            $stmt = $pdo->prepare("SELECT COALESCE(MAX(numero), 0) + 1 as next_num FROM produto_aulas WHERE modulo_id = ?");
            $stmt->execute([$modulo_id]);
            $next_num = $stmt->fetch(PDO::FETCH_ASSOC)['next_num'];
            
            // Inserir nova aula
            $publicId = generatePublicId();
            $stmt = $pdo->prepare("
                INSERT INTO produto_aulas (public_id, produto_id, modulo_id, nome, tipo, status, numero) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$publicId, $produto_id, $modulo_id, $lesson_name, $lesson_type, $lesson_status, $next_num]);
            
            $_SESSION['success_message'] = "Aula '{$lesson_name}' criada com sucesso!";
            // Atualizar cache da área do aluno (se a função existir)
            if (function_exists('clearStudentAreaCache')) {
                clearStudentAreaCache();
            }
        } catch (PDOException $e) {
            error_log("Erro ao criar aula: " . $e->getMessage());
            $_SESSION['error_message'] = "Erro ao criar aula: " . $e->getMessage();
        }
    } else {
        $_SESSION['error_message'] = "Nome da aula, tipo e módulo são obrigatórios!";
    }
    
    header('Location: ' . $_SERVER['PHP_SELF'] . '?id=' . $produto_id);
    exit;
}

// Buscar dados do produto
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

if (!$produto) {
    header('Location: vitrines.php');
    exit;
}

// Buscar estatísticas do produto (simplificadas para evitar erros)
$stats = [
    'alunos_progresso' => 0,
    'acessos_aulas' => 0,
    'progresso_medio' => 0,
    'aulas_completadas' => 0,
    'rating' => 0,
    'likes' => 0,
    'dislikes' => 0
];

// Buscar módulos do produto no banco de dados
try {
    $stmt = $pdo->prepare("
        SELECT * FROM produto_modulos 
        WHERE produto_id = ? 
        ORDER BY numero ASC, created_at ASC
    ");
    $stmt->execute([$produto_id]);
    $modulos_db = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro ao buscar módulos: " . $e->getMessage());
    $modulos_db = [];
}

// Buscar aulas do produto no banco de dados
try {
    $stmt = $pdo->prepare("
        SELECT pa.*, pm.nome as modulo_nome 
        FROM produto_aulas pa 
        JOIN produto_modulos pm ON pa.modulo_id = pm.id 
        WHERE pa.produto_id = ? 
        ORDER BY pm.numero ASC, pa.ordem ASC
    ");
    $stmt->execute([$produto_id]);
    $aulas_db = $stmt->fetchAll(PDO::FETCH_ASSOC);
    error_log("Aulas encontradas para produto $produto_id: " . count($aulas_db));
} catch (PDOException $e) {
    error_log("Erro ao buscar aulas: " . $e->getMessage());
    $aulas_db = [];
}

// Sempre usar dados reais do banco de dados
$modulos = [];

// Adicionar módulos do banco
foreach ($modulos_db as $modulo) {
    $modulos[] = [
        'id' => $modulo['id'],
        'nome' => $modulo['nome'],
        'tipo' => $modulo['tipo'],
        'numero' => $modulo['numero'],
        'status' => $modulo['status'],
        'thumbnail' => 'MÓDULO',
        'visualizacoes' => $modulo['visualizacoes'],
        'likes' => $modulo['likes'],
        'dislikes' => $modulo['dislikes']
    ];
}

// Adicionar aulas aos módulos
foreach ($aulas_db as $aula) {
    $modulos[] = [
        'id' => $aula['id'],
        'nome' => $aula['titulo'], // Usar 'titulo' ao invés de 'nome'
        'tipo' => 'aula',
        'numero' => $aula['ordem'], // Usar 'ordem' ao invés de 'numero'
        'status' => $aula['status'],
        'thumbnail' => 'AULA',
        'miniatura_url' => $aula['miniatura_url'] ?? null,
        'visualizacoes' => 0, // Valor padrão
        'likes' => 0, // Valor padrão
        'dislikes' => 0, // Valor padrão
        'modulo_id' => $aula['modulo_id'],
        'modulo_nome' => $aula['modulo_nome']
    ];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($produto['titulo']) ?> - Saber ON</title>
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
            overflow-x: visible;
        }

        /* Header */
        .header {
            background-color: #000000;
            padding: 1rem 2rem;
            border-bottom: 1px solid #333;
            position: sticky;
            top: 0;
            z-index: 2000; /* fixo e acima de cards/menus */
            height: 64px;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1080px; /* largura unificada */
            margin: 0 auto;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo {
            font-size: 1.75rem;
            font-weight: 800;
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
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.9375rem;
            text-transform: capitalize;
        }

        .nav-item:hover {
            color: white;
            background: rgba(55, 65, 81, 0.3);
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
            background-color: #3bbcf2;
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
            overflow: visible;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background-color: #1a1a1a;
            border-radius: 1rem;
            padding: 1.75rem;
            border: 1px solid #374151;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            z-index: 1; /* atrás do header sticky */
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            border-color: #4b5563;
        }

        .stat-number {
            font-size: 2.25rem;
            font-weight: 800;
            color: white;
            margin-bottom: 0.625rem;
        }

        .stat-label {
            color: #9ca3af;
            font-size: 0.9375rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .progress-bar {
            width: 100%;
            height: 0.5rem;
            background-color: #374151;
            border-radius: 0.25rem;
            margin: 0.5rem 0;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background-color: #10b981;
            border-radius: 0.25rem;
            transition: width 0.3s ease;
        }

        .rating-bar {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin: 0.5rem 0;
        }

        .rating-fill {
            height: 0.5rem;
            background-color: #10b981;
            border-radius: 0.25rem;
            flex: 1;
        }

        .rating-empty {
            height: 0.5rem;
            background-color: #6b7280;
            border-radius: 0.25rem;
            flex: 0.1;
        }

        /* Product Header */
        .product-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
        }

        .product-info {
            flex: 1;
        }

        .back-link {
            color: #9ca3af;
            text-decoration: none;
            font-size: 0.875rem;
            margin-bottom: 1rem;
            display: inline-block;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: white;
        }

        .product-title {
            font-size: 2rem; /* reduzido para melhorar hierarquia */
            font-weight: 800;
            color: white;
            margin-bottom: 0.75rem;
        }

        .product-subtitle {
            color: #9ca3af;
            font-size: 1rem;
            font-weight: 500;
        }

        .product-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .status-btn {
            border: none;
            border-radius: 0.75rem;
            padding: 0.625rem 1rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            position: relative;
            font-size: 0.8125rem;
            text-transform: capitalize;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            z-index: 10051;
        }

        .status-btn.published {
            background-color: #10b981;
            color: white;
        }

        .status-btn.published:hover {
            background-color: #059669;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .status-btn.draft {
            background-color: #6b7280;
            color: white;
        }

        .status-btn.draft:hover {
            background-color: #4b5563;
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .status-btn.unlisted {
            background-color: #ea580c;
            color: white;
        }

        .status-btn.unlisted:hover {
            background-color: #c2410c;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .status-btn::after {
            content: '';
            width: 0;
            height: 0;
            border-left: 4px solid transparent;
            border-right: 4px solid transparent;
            border-top: 5px solid currentColor;
            margin-left: 0.5rem;
            opacity: 0.85;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.1));
        }

        .status-btn:hover::after {
            opacity: 1;
            transform: translateY(1px) scale(1.15);
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.15));
        }

        .action-btn {
            background: none;
            border: 1px solid #374151;
            color: #9ca3af;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
        }

        .action-btn:hover {
            background-color: #374151;
            color: white;
        }

        .action-btn.delete {
            border-color: #ef4444;
            color: #ef4444;
        }

        .action-btn.delete:hover {
            background-color: #ef4444;
            color: white;
        }

        .upload-thumbnail-btn {
            background: #3b82f6;
            color: white;
            border: 1px solid #3b82f6;
        }

        .upload-thumbnail-btn:hover {
            background: #2563eb;
            border-color: #2563eb;
        }

        .new-module-btn {
            background: #3bbcf2;
            border: none;
            border-radius: 0.75rem;
            padding: 0.875rem 1.75rem;
            color: white;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.625rem;
            transition: all 0.3s ease;
            font-size: 1rem;
            box-shadow: 0 4px 12px rgba(255, 107, 157, 0.3);
        }

        .new-module-btn:hover {
            background: #1ea6e0;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 157, 0.4);
        }

        .new-module-btn:active {
            transform: translateY(0);
            box-shadow: 0 4px 12px rgba(255, 107, 157, 0.3);
        }

        /* Tabs */
        .tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
            background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
            border-radius: 0.75rem;
            padding: 0.5rem;
            border: 1px solid #374151;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .tab {
            background: none;
            border: none;
            color: #9ca3af;
            font-weight: 600;
            padding: 0.875rem 1.5rem;
            cursor: pointer;
            position: relative;
            transition: all 0.3s ease;
            border-radius: 0.5rem;
            font-size: 0.9375rem;
            text-transform: capitalize;
        }

        .tab:hover {
            color: white;
            background: rgba(55, 65, 81, 0.3);
        }

        .tab.active {
            color: #3bbcf2;
        }

        .tab.active::after {
            display: none;
        }

        /* Content List */
        .content-list {
            background-color: #1a1a1a;
            border-radius: 1rem;
            border: 1px solid #374151;
            overflow: visible;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .content-item {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(55, 65, 81, 0.5);
            transition: all 0.3s ease;
            position: relative;
            overflow: visible;
        }

        .content-item:last-child {
            border-bottom: none;
        }

        .content-item:hover {
            background-color: #111827;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .content-item.module-header {
            background-color: #1e40af;
            border-left: 4px solid #ff6b9d;
            padding: 1rem 1.5rem;
            margin-bottom: 0.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 2px 8px rgba(30, 64, 175, 0.2);
        }

        .content-item.module-header:hover {
            background-color: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(30, 64, 175, 0.3);
        }

        .content-item.lesson-item {
            background-color: rgba(31, 41, 55, 0.6);
            margin-left: 2rem;
            border-radius: 0.75rem;
            border: 1px solid rgba(55, 65, 81, 0.3);
            margin-bottom: 0.75rem;
        }

        .content-item.lesson-item:hover {
            background-color: rgba(55, 65, 81, 0.8);
            border-color: rgba(255, 107, 157, 0.3);
            box-shadow: 0 4px 16px rgba(255, 107, 157, 0.1);
        }

        .drag-handle {
            color: #9ca3af;
            cursor: grab;
            font-size: 1.125rem;
            transition: color 0.2s;
        }

        .drag-handle:hover {
            color: #ff6b9d;
        }

        .item-number {
            background-color: #374151;
            color: white;
            width: 2.25rem;
            height: 2.25rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.875rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .item-thumbnail {
            width: 3.5rem;
            height: 3.5rem;
            background-color: #ef4444;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 1.375rem;
            box-shadow: 0 4px 8px rgba(220, 38, 38, 0.3);
            transition: all 0.3s ease;
        }

        .item-thumbnail:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 12px rgba(220, 38, 38, 0.4);
        }

        .content-item.lesson-item .item-thumbnail {
            background-color: #10b981;
            box-shadow: 0 4px 8px rgba(5, 150, 105, 0.3);
            width: 3rem;
            height: 3rem;
            font-size: 1.25rem;
        }

        .content-item.lesson-item .item-thumbnail:hover {
            box-shadow: 0 6px 12px rgba(5, 150, 105, 0.4);
        }

        .item-thumbnail.grey {
            background-color: #6b7280;
        }

        .item-thumbnail i {
            font-size: 1.25rem;
        }

        .item-info {
            flex: 1;
        }

        .item-title {
            font-weight: 700;
            color: white;
            margin-bottom: 0.375rem;
            font-size: 1.125rem;
        }

        .content-item.module-header .item-title {
            font-size: 1.25rem;
            font-weight: 800;
        }

        .item-subtitle {
            font-size: 0.875rem;
            color: #9ca3af;
            font-weight: 500;
            text-transform: capitalize;
        }

        .content-item.module-header .item-subtitle {
            color: #cbd5e1;
            font-size: 0.9375rem;
        }

        .item-stats {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 0.375rem;
            margin-right: 1rem;
        }

        .stat-text {
            font-size: 0.8125rem;
            color: #9ca3af;
            font-weight: 500;
        }

        .content-item.module-header .stat-text {
            color: #cbd5e1;
            font-size: 0.875rem;
        }

        .item-actions {
            display: flex;
            align-items: center;
            gap: 0.875rem;
        }

        .edit-btn {
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            padding: 0.75rem;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
            width: 2.75rem;
            height: 2.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .edit-btn:hover {
            background-color: #374151;
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        /* Status Dropdown */
        .status-dropdown {
            position: relative;
            display: inline-block;
            z-index: 10050;
        }

        .status-dropdown-menu {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            z-index: 10060;
            background: #1f2937;
            border: 1px solid #374151;
            border-radius: 0.5rem;
            padding: 0.5rem 0;
            min-width: 220px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            display: none;
        }

        .status-dropdown:hover .status-dropdown-menu {
            display: block;
        }

        .status-dropdown-menu a {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #d1d5db;
            text-decoration: none;
            padding: 0.6rem 1rem;
        }

        .status-dropdown-menu a:hover {
            background: #111827;
            color: #fff;
        }

        /* Forçar dropdown a aparecer acima de tudo */
        .status-dropdown-menu {
            position: fixed !important;
            top: auto !important;
            right: auto !important;
            z-index: 9999999 !important;
            display: none;
            max-height: 200px;
            overflow-y: auto;
        }

        .status-dropdown-menu.show {
            display: block !important;
        }

        /* Ajustar posicionamento quando próximo ao final da tela */
        .status-dropdown-menu.show {
            transform: translateY(0);
        }

        /* Se o dropdown estiver muito próximo ao final da tela, mostrar para cima */
        .status-dropdown-menu.show.upward {
            top: auto !important;
            bottom: calc(100% + 5px) !important;
            transform: translateY(0);
        }

        /* Garantir que nenhum elemento tenha z-index maior */
        * {
            z-index: auto !important;
        }

        .status-dropdown-menu {
            z-index: 9999999 !important;
        }

        /* Tab Content Styles */
        .provas-container,
        .certificado-container,
        .exibicao-container,
        .gamificacao-container,
        .definicoes-container {
            background-color: #1f2937;
            border-radius: 0.75rem;
            padding: 2rem;
            border: 1px solid #374151;
        }

        /* Certificado Settings */
        .certificado-settings {
            padding: 0;
        }

        .certificado-setting-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 0;
            border-bottom: 1px solid #374151;
        }

        .certificado-setting-item:last-child {
            border-bottom: none;
        }

        .setting-content {
            flex: 1;
        }

        .setting-title {
            color: #d1d5db;
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .setting-description {
            color: #9ca3af;
            font-size: 0.875rem;
            line-height: 1.5;
        }

        .setting-toggle {
            margin-left: 1rem;
        }

        .toggle-switch-cert {
            position: relative;
            display: inline-block;
            width: 3rem;
            height: 1.5rem;
        }

        .toggle-switch-cert input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider-cert {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #4b5563;
            transition: 0.2s;
            border-radius: 1.5rem;
        }

        .toggle-slider-cert:before {
            position: absolute;
            content: "";
            height: 1.125rem;
            width: 1.125rem;
            left: 0.1875rem;
            bottom: 0.1875rem;
            background-color: white;
            transition: 0.2s;
            border-radius: 50%;
        }

        .toggle-switch-cert input:checked + .toggle-slider-cert {
            background-color: #ff6b9d;
        }

        .toggle-switch-cert input:checked + .toggle-slider-cert:before {
            transform: translateX(1.5rem);
        }

        /* Controles de certificado */
        .setting-control {
            margin-left: 1rem;
        }

        .certificate-dropdown {
            background-color: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            color: white;
            font-size: 0.875rem;
            min-width: 200px;
            cursor: pointer;
        }

        .certificate-dropdown:focus {
            outline: none;
            border-color: #3bbcf2;
        }

        .certificate-dropdown option {
            background-color: #374151;
            color: white;
        }

        /* Botões de certificado */
        .download-btn, .upload-btn, .remove-btn, .issue-certificate-btn {
            background: #3bbcf2;
            border: none;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            color: white;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
            font-size: 0.875rem;
        }

        .download-btn:hover, .upload-btn:hover, .issue-certificate-btn:hover {
            background: #1ea6e0;
            transform: translateY(-1px);
        }

        .remove-btn {
            background: #6b7280;
            margin-left: 0.5rem;
        }

        .remove-btn:hover {
            background: #4b5563;
        }

        /* Preview do certificado */
        .certificate-preview {
            width: 100%;
            max-width: 400px;
        }

        .preview-image {
            background: white;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1rem;
            border: 2px solid #e5e7eb;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .certificate-template {
            text-align: center;
            font-family: 'Times New Roman', serif;
        }

        .cert-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 0.5rem;
        }

        .cert-subtitle {
            font-size: 1rem;
            color: #374151;
            margin-bottom: 1rem;
        }

        .cert-content {
            font-size: 0.875rem;
            color: #6b7280;
        }

        .upload-controls {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .upload-info {
            color: #9ca3af;
            font-size: 0.75rem;
            text-align: center;
        }

        /* Configurações de texto */
        .text-settings {
            margin-top: 1rem;
            padding-left: 1rem;
        }

        .text-setting-item {
            margin-bottom: 1.5rem;
        }

        .text-label {
            color: #d1d5db;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .text-controls {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .color-input {
            background-color: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.375rem;
            padding: 0.5rem 0.75rem;
            color: white;
            font-size: 0.875rem;
            width: 80px;
            font-family: monospace;
        }

        .color-input:focus {
            outline: none;
            border-color: #3bbcf2;
        }

        .color-picker {
            width: 2rem;
            height: 2rem;
            border-radius: 0.375rem;
            background-color: #000000;
            border: 1px solid #4b5563;
            cursor: pointer;
            transition: all 0.2s;
        }

        .color-picker:hover {
            border-color: #3bbcf2;
            transform: scale(1.05);
        }

        .font-select {
            background-color: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.375rem;
            padding: 0.5rem 0.75rem;
            color: white;
            font-size: 0.875rem;
            min-width: 180px;
            cursor: pointer;
        }

        .font-select:focus {
            outline: none;
            border-color: #3bbcf2;
        }

        .font-select option {
            background-color: #374151;
            color: white;
        }

        .sequence-dropdown {
            margin-top: 0.5rem;
        }

        .sequence-dropdown .font-select {
            min-width: 150px;
        }

        /* Exibição Settings */
        .exibicao-settings {
            padding: 0;
        }

        .settings-title {
            color: #d1d5db;
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 2rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #374151;
        }

        .exibicao-setting-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 1.5rem 0;
            border-bottom: 1px solid #374151;
        }

        .exibicao-setting-item:last-child {
            border-bottom: none;
        }

        .setting-info {
            color: #6b7280;
            font-size: 0.75rem;
            margin-top: 0.25rem;
            font-style: italic;
        }

        /* Thumbnail Upload Area */
        .thumbnail-upload-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .thumbnail-preview {
            background-color: #374151;
            border: 2px dashed #6b7280;
            border-radius: 0.5rem;
            padding: 2rem;
            text-align: center;
            color: #9ca3af;
            min-width: 200px;
            min-height: 120px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .thumbnail-preview i {
            font-size: 2rem;
            color: #6b7280;
        }

        .thumbnail-preview span {
            font-size: 0.875rem;
        }

        .upload-buttons {
            display: flex;
            gap: 0.5rem;
        }

        /* Color Control */
        .color-control {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        /* Time Input */
        .time-input {
            background-color: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.375rem;
            padding: 0.5rem 0.75rem;
            color: white;
            font-size: 0.875rem;
            width: 80px;
            text-align: center;
        }

        .time-input:focus {
            outline: none;
            border-color: #ff6b9d;
        }

        .time-unit {
            color: #9ca3af;
            font-size: 0.875rem;
            margin-left: 0.5rem;
        }

        /* Text Input */
        .text-input {
            background-color: #374151;
            border: 1px solid #4b5563;
            border-radius: 0.375rem;
            padding: 0.5rem 0.75rem;
            color: white;
            font-size: 0.875rem;
            min-width: 200px;
        }

        .text-input:focus {
            outline: none;
            border-color: #ff6b9d;
        }

        .text-input::placeholder {
            color: #6b7280;
        }

        /* Botão Salvar Configurações */
        .save-settings-btn {
            background: #3bbcf2;
            border: none;
            border-radius: 0.75rem;
            padding: 1rem 2rem;
            color: white;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
            font-size: 1rem;
            box-shadow: 0 4px 12px rgba(255, 107, 157, 0.3);
            margin-top: 2rem;
        }

        .save-settings-btn:hover {
            background: #1ea6e0;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 157, 0.4);
        }

        .save-settings-btn:active {
            transform: translateY(0);
            box-shadow: 0 4px 12px rgba(255, 107, 157, 0.3);
        }

        /* Estilos específicos para Definições */
        .definicoes-settings {
            padding: 2rem;
        }

        .definicoes-setting-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 1.5rem 0;
            border-bottom: 1px solid rgba(55, 65, 81, 0.3);
        }

        .definicoes-setting-item:last-child {
            border-bottom: none;
        }

        .definicoes-setting-item .setting-content {
            flex: 1;
            margin-right: 2rem;
        }

        .definicoes-setting-item .setting-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: white;
            margin-bottom: 0.5rem;
        }

        .definicoes-setting-item .setting-description {
            font-size: 0.875rem;
            color: #9ca3af;
            line-height: 1.5;
            margin-bottom: 0.75rem;
        }

        .definicoes-setting-item .setting-control {
            min-width: 200px;
        }

        .definicoes-setting-item .setting-toggle {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-width: 200px;
        }

        .toggle-label {
            font-size: 0.875rem;
            color: white;
            font-weight: 500;
        }

        /* Botão Termo de Aceite */
        .termo-aceite-btn {
            background: #3bbcf2;
            border: none;
            border-radius: 0.75rem;
            padding: 1rem 1.5rem;
            color: white;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s ease;
            font-size: 1rem;
            box-shadow: 0 4px 12px rgba(255, 107, 157, 0.3);
            min-width: 200px;
        }

        .termo-aceite-btn:hover {
            background: #1ea6e0;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 157, 0.4);
        }

        .termo-aceite-btn:active {
            transform: translateY(0);
            box-shadow: 0 4px 12px rgba(255, 107, 157, 0.3);
        }

        .termo-aceite-btn i {
            font-size: 1.125rem;
        }

        .provas-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .provas-title span {
            color: #9ca3af;
            font-size: 1rem;
            font-weight: 500;
        }

        .provas-filter {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #9ca3af;
            font-size: 0.875rem;
            cursor: pointer;
            transition: color 0.2s;
        }

        .provas-filter:hover {
            color: white;
        }

        .provas-empty,
        .certificado-empty,
        .exibicao-empty,
        .gamificacao-empty,
        .definicoes-empty {
            text-align: center;
            padding: 3rem 0;
        }

        .provas-empty-text,
        .certificado-empty-text,
        .exibicao-empty-text,
        .gamificacao-empty-text,
        .definicoes-empty-text {
            color: #9ca3af;
            font-size: 1.125rem;
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .nova-prova-btn,
        .config-certificado-btn,
        .config-exibicao-btn,
        .config-gamificacao-btn,
        .config-definicoes-btn {
            background: #3bbcf2;
            border: none;
            border-radius: 1.5rem;
            padding: 0.75rem 1.5rem;
            color: white;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
        }

        .nova-prova-btn:hover,
        .config-certificado-btn:hover,
        .config-exibicao-btn:hover,
        .config-gamificacao-btn:hover,
        .config-definicoes-btn:hover {
            background: #1ea6e0;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(255, 107, 157, 0.3);
        }

        /* Botão Nova Aula */
        .new-lesson-container {
            display: flex;
            justify-content: flex-end;
            padding: 1rem 1.5rem;
            border-top: 1px solid #374151;
        }

        .new-lesson-btn {
            background: #3bbcf2;
            border: none;
            border-radius: 2rem;
            padding: 0.75rem 1.5rem;
            color: white;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
            font-size: 0.875rem;
        }

        .new-lesson-btn:hover {
            background: #1ea6e0;
            transform: translateY(-1px);
        }

        .new-lesson-btn i {
            font-size: 1rem;
        }

        /* Módulos e Aulas */
        .content-item.module-header {
            background-color: #1f2937;
            border-left: 3px solid #3bbcf2;
            font-weight: 600;
        }

        .content-item.lesson-item {
            background-color: #0f172a;
            margin-left: 2rem;
            border-left: 2px solid #374151;
        }

        .content-item.lesson-item .item-thumbnail {
            background-color: #ef4444;
        }

        /* Botão Nova Aula dentro do Módulo */
        .new-lesson-in-module {
            display: flex;
            justify-content: flex-end;
            padding: 0.75rem 1rem;
            margin-left: 2rem;
            border-top: 1px solid #374151;
        }

        .new-lesson-btn-small {
            background: #3bbcf2;
            border: none;
            border-radius: 1.5rem;
            padding: 0.625rem 1.25rem;
            color: white;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            font-size: 0.8125rem;
            box-shadow: 0 2px 8px rgba(255, 107, 157, 0.3);
        }

        .new-lesson-btn-small:hover {
            background: #1ea6e0;
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(255, 107, 157, 0.4);
        }

        .new-lesson-btn-small:active {
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(255, 107, 157, 0.3);
        }

        .new-lesson-btn-small i {
            font-size: 0.75rem;
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
        }

        .modal {
            background-color: #1a1a1a;
            border-radius: 1rem;
            padding: 2rem 2rem 1.5rem;
            width: 90%;
            max-width: 500px;
            border: 1px solid #374151;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .modal-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: #fff;
            margin: 0 0 1.25rem;
            text-align: center;
        }

        .modal-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-row {
            display: flex;
            gap: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            flex: 1;
        }

        .form-label {
            color: #9ca3af;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .form-input,
        .form-select {
            background-color: #111827;
            border: 1px solid #374151;
            border-radius: 0.5rem;
            padding: 0.75rem;
            color: white;
            font-size: 1rem;
            transition: border-color 0.2s;
        }

        .form-input:focus,
        .form-select:focus {
            outline: none;
            border-color: #60a5fa;
        }

        .form-input::placeholder {
            color: #6b7280;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .modal-btn {
            padding: 0.75rem 1.5rem;
            border-radius: 2rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
        }

        .modal-btn.cancel {
            background-color: #374151;
            color: #e5e7eb;
            border: 1px solid #4b5563;
        }

        .modal-btn.cancel:hover {
            background-color: #4b5563;
            color: white;
        }

        .modal-btn.save {
            background-color: #3bbcf2;
            color: #fff;
            border: 1px solid #3bbcf2;
        }

        .modal-btn.save:hover {
            background-color: #1ea6e0;
            transform: translateY(-1px);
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

        /* No Content State */
        .no-content {
            text-align: center;
            padding: 4rem 2rem;
            color: #9ca3af;
        }

        .no-content-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            color: #4b5563;
        }

        .no-content h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: #d1d5db;
        }

        .no-content p {
            margin-bottom: 2rem;
            font-size: 1rem;
        }

        /* Responsive */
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

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .product-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .product-actions {
                flex-wrap: wrap;
            }

            .tabs {
                flex-wrap: wrap;
                gap: 1rem;
            }

            .content-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .item-stats {
                align-items: flex-start;
            }

            .form-row {
                flex-direction: column;
                gap: 1rem;
            }

            .modal {
                width: 95%;
                padding: 1.5rem;
            }
        }

        .primary-btn{background:#3bbcf2;color:#fff;border:none;border-radius:.5rem;padding:.6rem 1rem;font-weight:600;cursor:pointer}
        .primary-btn:hover{background:#1ea6e0}

        .more-options,.more-options-menu{position:relative;z-index:10070}
        .content-list,.content-item{position:relative;z-index:1}
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo-section">
                <?php $logoRelPath = 'public/LOGO SABER ON - AZUL.png'; $logoExists = file_exists($logoRelPath) || file_exists(__DIR__ . '/' . $logoRelPath); ?>
                <?php if ($logoExists): ?>
                    <img src="<?= $logoRelPath ?>" alt="Saber ON" style="height:28px;width:auto;display:block;" />
                <?php else: ?>
                    <div class="logo">Saber ON</div>
                <?php endif; ?>
                <div class="toggle-switch">
                    <input type="checkbox" id="theme-toggle" checked>
                    <label for="theme-toggle" class="toggle-slider"></label>
                    <span class="toggle-label">ON</span>
                </div>
            </div>
            
            <nav class="nav">
                <a href="dashboard.php" class="nav-item">Dashboard</a>
                <a href="vitrines.php" class="nav-item active">Vitrines</a>
                <a href="usuarios.php" class="nav-item">Usuários</a>
                <!-- Links ocultos por solicitação: Vendas e Atendimento -->
            </nav>
            
            <div class="header-actions">
                <button class="icon-btn" title="Modo claro/escuro">
                    <i class="fas fa-sun"></i>
                </button>
                <div class="user-dropdown">
                    <div class="user-avatar">
                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                    </div>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <button class="icon-btn" title="Notificações">
                    <i class="fas fa-bell"></i>
                </button>
                <button class="icon-btn" title="Ajuda">
                    <i class="fas fa-question"></i>
                </button>
                <button class="icon-btn" title="Mais opções">
                    <i class="fas fa-chevron-down"></i>
                </button>
            </div>
        </div>
    </header>

    <main class="main-content">
        <!-- Mensagens de Sucesso/Erro -->
        <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <?= htmlspecialchars($_SESSION['success_message']) ?>
        </div>
        <?php unset($_SESSION['success_message']); endif; ?>
        
        <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?= htmlspecialchars($_SESSION['error_message']) ?>
        </div>
        <?php unset($_SESSION['error_message']); endif; ?>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= $stats['alunos_progresso'] ?></div>
                <div class="stat-label">alunos com progresso</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= number_format($stats['acessos_aulas']) ?></div>
                <div class="stat-label">acessos em aulas deste produto</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $stats['progresso_medio'] ?>%</div>
                <div class="stat-label">progresso médio</div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?= $stats['progresso_medio'] ?>%"></div>
                </div>
                <div class="stat-text"><?= number_format($stats['aulas_completadas']) ?> aulas completadas</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $stats['rating'] ?>%</div>
                <div class="stat-label">avaliação geral</div>
                <div class="rating-bar">
                    <div class="rating-fill" style="flex: <?= $stats['rating'] / 100 ?>"></div>
                    <div class="rating-empty"></div>
                </div>
                <div class="stat-text"><?= $stats['likes'] ?> likes • <?= $stats['dislikes'] ?> dislikes</div>
            </div>
        </div>

        <!-- Product Header -->
        <div class="product-header">
            <div class="product-info">
                <a href="vitrines.php" class="back-link">
                    <i class="fas fa-arrow-left"></i> Voltar para Produto
                </a>
                <h1 class="product-title"><?= htmlspecialchars($produto['titulo']) ?></h1>
                <div class="product-subtitle"><?= htmlspecialchars($produto['descricao']) ?> | Grátis</div>
            </div>
            <div class="product-actions">
                <form method="post" action="update-produto-status.php" style="display:inline;">
                    <input type="hidden" name="produto_id" value="<?= $produto_id ?>">
                    <input type="hidden" name="status" value="<?= $produto['status'] ?? 'published' ?>">
                    <button type="button" class="status-btn <?= ($produto['status'] ?? 'published') ?>" onclick="toggleProdutoStatus(this)">
                        <i class="fas fa-globe"></i>
                        <span class="status-text"><?= ucfirst($produto['status'] ?? 'published') ?></span>
                    </button>
                </form>
                <button class="action-btn" onclick="openLiberacao()">
                    <i class="fas fa-clock"></i>
                    Liberação
                </button>
                <form method="post" action="delete-produto.php" onsubmit="return confirm('Deletar este produto e todo o conteúdo?');" style="display:inline;">
                    <input type="hidden" name="produto_id" value="<?= $produto_id ?>">
                    <button type="submit" class="action-btn delete">
                        <i class="fas fa-trash"></i>
                        Deletar Produto
                    </button>
                </form>
                <button class="new-module-btn">
                    <i class="fas fa-plus"></i>
                    Novo Módulo
                </button>
            </div>
        </div>

        <!-- Tabs -->
        <div class="tabs">
            <button class="tab active">Conteúdo</button>
            <button class="tab">Provas</button>
            <button class="tab">Certificado</button>
            <button class="tab">Exibição</button>
            <button class="tab">Gamificação</button>
            <button class="tab">Definições</button>
        </div>

        <!-- Content List -->
        <div class="content-list" id="content-tab">
            <?php 
            // Agrupar módulos e suas aulas
            $modulos_com_aulas = [];
            error_log("Debug: Total de módulos encontrados: " . count($modulos_db));
            foreach ($modulos_db as $modulo) {
                error_log("Debug: Processando módulo ID={$modulo['id']}, nome={$modulo['nome']}");
                $modulos_com_aulas[$modulo['id']] = [
                    'modulo' => $modulo,
                    'aulas' => []
                ];
            }
            
            // Adicionar aulas aos módulos
            error_log("Debug: Total de aulas encontradas: " . count($aulas_db));
            foreach ($aulas_db as $aula) {
                error_log("Debug: Processando aula ID={$aula['id']}, titulo={$aula['titulo']}, modulo_id={$aula['modulo_id']}");
                if (isset($modulos_com_aulas[$aula['modulo_id']])) {
                    $modulos_com_aulas[$aula['modulo_id']]['aulas'][] = $aula;
                    error_log("Debug: Aula adicionada ao módulo {$aula['modulo_id']}");
                } else {
                    error_log("Debug: ERRO - Módulo {$aula['modulo_id']} não encontrado para a aula {$aula['id']}");
                }
            }
            
            // Sempre usar dados reais do banco de dados
            
            if (empty($modulos_com_aulas)): ?>
                <div class="no-content">
                    <div class="no-content-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Nenhum conteúdo disponível</h3>
                    <p>Este produto ainda não possui módulos ou aulas criadas.</p>
                    <button class="new-module-btn" onclick="openModuleModal()">
                        <i class="fas fa-plus"></i>
                        Criar Primeiro Módulo
                    </button>
                </div>
            <?php else:
                foreach ($modulos_com_aulas as $modulo_data): 
                $modulo = $modulo_data['modulo'];
                $aulas = $modulo_data['aulas'];
            ?>
                <!-- Módulo -->
                <div class="content-item module-header">
                    <i class="fas fa-grip-vertical drag-handle"></i>
                    <i class="fas fa-chevron-down"></i>
                    
                    <div class="item-thumbnail">
                        <?= strtoupper(substr($modulo['nome'], 0, 1)) ?>
                    </div>
                    
                    <div class="item-info">
                        <div class="item-title"><?= htmlspecialchars($modulo['nome']) ?></div>
                    </div>
                    
                    <div class="item-actions">
                        <div class="status-dropdown">
                            <button class="status-btn <?= $modulo['status'] ?>" onclick="toggleStatusDropdown(<?= $modulo['id'] ?>)">
                                <i class="fas <?= $modulo['status'] === 'published' ? 'fa-globe' : 'fa-file-alt' ?>"></i>
                                <?= ucfirst($modulo['status']) ?>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="status-dropdown-menu" id="status-dropdown-<?= $modulo['id'] ?>">
                                <a href="#" onclick="changeModuleStatus(<?= $modulo['id'] ?>, 'published')">
                                    <i class="fas fa-globe"></i> Publicado
                                </a>
                                <a href="#" onclick="changeModuleStatus(<?= $modulo['id'] ?>, 'draft')">
                                    <i class="fas fa-file-alt"></i> Rascunho
                                </a>
                            </div>
                        </div>
                        <!-- Botão de três pontos removido por solicitação -->
                    </div>
                </div>
                
                <!-- Aulas do Módulo -->
                <?php foreach ($aulas as $aula): ?>
                <div class="content-item lesson-item">
                    <i class="fas fa-grip-vertical drag-handle"></i>
                    <div class="item-number"><?= $aula['numero'] ?? $aula['ordem'] ?? 1 ?></div>
                    
                    <div class="item-thumbnail">
                        <?php 
                        // Debug: mostrar informações da miniatura
                        $miniatura_url = $aula['miniatura_url'] ?? null;
                        $tem_miniatura = !empty($miniatura_url) && file_exists($miniatura_url);
                        
                        if ($tem_miniatura): ?>
                            <img src="<?= htmlspecialchars($miniatura_url) ?>" alt="<?= htmlspecialchars($aula['nome'] ?? $aula['titulo'] ?? 'Aula') ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 0.75rem;">
                        <?php else: ?>
                            <?= strtoupper(substr($aula['nome'] ?? $aula['titulo'] ?? 'A', 0, 1)) ?>
                            <?php if (!empty($miniatura_url)): ?>
                                <!-- Debug: miniatura existe mas arquivo não encontrado -->
                                <div style="position: absolute; top: -20px; left: 0; background: red; color: white; font-size: 10px; padding: 2px;">
                                    Arquivo não encontrado: <?= htmlspecialchars($miniatura_url) ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    
                    <div class="item-info">
                        <div class="item-title"><?= htmlspecialchars($aula['nome'] ?? $aula['titulo'] ?? 'Aula sem título') ?></div>
                        <div class="item-subtitle"><?= ucfirst($aula['formato'] ?? 'Padrão') ?></div>
                    </div>
                    
                    <div class="item-stats">
                        <div class="stat-text"><?= $aula['visualizacoes'] ?? 0 ?> visualizações</div>
                        <div class="stat-text"><?= $aula['likes'] ?? 0 ?> likes • <?= $aula['dislikes'] ?? 0 ?> dislikes</div>
                    </div>
                    
                    <div class="item-actions">
                        <!-- Botão Editar Aula -->
                        <a class="edit-btn" href="nova-aula.php?produto_id=<?= $produto_id ?>&modulo_id=<?= $aula['modulo_id'] ?>&aula_id=<?= $aula['id'] ?>" title="Editar Aula">
                            <i class="fas fa-edit"></i>
                        </a>
                        <!-- Botão para upload de miniatura -->
                        <button class="action-btn upload-thumbnail-btn" onclick="uploadLessonThumbnail(<?= $aula['id'] ?>)" title="Upload Miniatura">
                            <i class="fas fa-image"></i>
                        </button>
                        
                        <div class="status-dropdown">
                            <button class="status-btn <?= $aula['status'] ?? 'draft' ?>" onclick="toggleStatusDropdown(<?= $aula['id'] ?>)">
                                <i class="fas <?= ($aula['status'] ?? 'draft') === 'published' ? 'fa-globe' : 'fa-file-alt' ?>"></i>
                                <?= ucfirst($aula['status'] ?? 'draft') ?>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="status-dropdown-menu" id="status-dropdown-<?= $aula['id'] ?>">
                                <a href="#" onclick="changeLessonStatus(<?= $aula['id'] ?>, 'published')">
                                    <i class="fas fa-globe"></i> Publicado
                                </a>
                                <a href="#" onclick="changeLessonStatus(<?= $aula['id'] ?>, 'draft')">
                                    <i class="fas fa-file-alt"></i> Rascunho
                                </a>
                                <a href="#" onclick="changeLessonStatus(<?= $aula['id'] ?>, 'unlisted')">
                                    <i class="fas fa-eye-slash"></i> Não listado
                                </a>
                            </div>
                        </div>
                        <!-- Botão de três pontos já não é utilizado; manter apenas editar/visualizar -->
                    </div>
                </div>
                <?php endforeach; ?>
                
                <!-- Botão Nova Aula dentro do Módulo -->
                <div class="new-lesson-in-module">
                    <button class="new-lesson-btn-small" onclick="openLessonModal(<?= $modulo['id'] ?>)">
                        <i class="fas fa-plus"></i>
                        Nova Aula
                    </button>
                </div>
                
            <?php endforeach; 
            endif; ?>
        </div>

        <!-- Provas Tab Content -->
        <div class="content-list" id="provas-tab" style="display: none;">
            <div class="provas-container">
                <div class="provas-header">
                    <div class="provas-title">
                        <span>Sem provas</span>
                    </div>
                    <div class="provas-filter">
                        <span>Mostrar todas</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
                
                <div class="provas-content">
                    <div class="provas-empty">
                        <div class="provas-empty-text">
                            Crie sua primeira prova para avaliar seus alunos! 🎉
                        </div>
                        <button class="nova-prova-btn" onclick="createNewTest()">
                            <i class="fas fa-plus"></i>
                            Nova Prova
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Certificado Tab Content -->
        <div class="content-list" id="certificado-tab" style="display: none;">
            <div class="certificado-container">
                <div class="certificado-settings">
                    <!-- Ativar certificado -->
                    <div class="certificado-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Ativar certificado</div>
                            <div class="setting-description">Ativar a emissão de certificados para esse produto?</div>
                        </div>
                        <div class="setting-toggle">
                            <label class="toggle-switch-cert">
                                <input type="checkbox" id="activate-certificate">
                                <span class="toggle-slider-cert"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Configurações avançadas (aparecem quando ativado) -->
                    <div id="certificate-advanced-settings" style="display: none;">
                        
                        <!-- Disponível em -->
                        <div class="certificado-setting-item">
                            <div class="setting-content">
                                <div class="setting-title">Disponível em</div>
                                <div class="setting-description">Forma pela qual o certificado será disponibilizado para o aluno</div>
                            </div>
                            <div class="setting-control">
                                <select class="certificate-dropdown">
                                    <option value="">Selecione uma opção</option>
                                    <option value="conclusao">Conclusão do curso</option>
                                    <option value="aprovacao">Aprovação na prova</option>
                                    <option value="manual">Emissão manual</option>
                                </select>
                            </div>
                        </div>

                        <!-- Emissão Única -->
                        <div class="certificado-setting-item">
                            <div class="setting-content">
                                <div class="setting-title">Emissão Única</div>
                                <div class="setting-description">Cada aluno só pode emitir o certificado uma única vez. Após a emissão o mesmo certificado sempre será exibido em futuras solicitações.</div>
                            </div>
                            <div class="setting-toggle">
                                <label class="toggle-switch-cert">
                                    <input type="checkbox" id="unique-emission">
                                    <span class="toggle-slider-cert"></span>
                                </label>
                            </div>
                        </div>

                        <!-- Imprimir verso -->
                        <div class="certificado-setting-item">
                            <div class="setting-content">
                                <div class="setting-title">Imprimir verso</div>
                                <div class="setting-description">Imprime verso do certificado com mais informações sobre curso e com a listagem de conteúdos.</div>
                            </div>
                            <div class="setting-toggle">
                                <label class="toggle-switch-cert">
                                    <input type="checkbox" id="print-back">
                                    <span class="toggle-slider-cert"></span>
                                </label>
                            </div>
                        </div>

                        <!-- Imagem -->
                        <div class="certificado-setting-item">
                            <div class="setting-content">
                                <div class="setting-title">Imagem</div>
                                <div class="setting-description">Imagem de fundo do certificado, não é possível adicionar mais informações, apenas Nome e Data.</div>
                            </div>
                            <div class="setting-control">
                                <button class="download-btn">
                                    <i class="fas fa-download"></i>
                                    Baixar JPEG de referência
                                </button>
                            </div>
                        </div>

                        <!-- Upload de imagem -->
                        <div class="certificado-setting-item">
                            <div class="setting-content">
                                <div class="certificate-preview">
                                    <div class="preview-image">
                                        <div class="certificate-template">
                                            <div class="cert-title">Certificado</div>
                                            <div class="cert-subtitle">DE CONCLUSÃO</div>
                                            <div class="cert-content">Concluído com sucesso</div>
                                        </div>
                                    </div>
                                    <div class="upload-controls">
                                        <button class="upload-btn">
                                            <i class="fas fa-arrow-up"></i>
                                            Enviar
                                        </button>
                                        <button class="remove-btn">
                                            <i class="fas fa-trash"></i>
                                            Remover
                                        </button>
                                    </div>
                                    <div class="upload-info">JPEG - 3508 x 2480px até 2mb</div>
                                </div>
                            </div>
                        </div>

                        <!-- Botão Emitir certificado -->
                        <div class="certificado-setting-item">
                            <div class="setting-content">
                                <button class="issue-certificate-btn">
                                    <i class="fas fa-check"></i>
                                    Emitir um certificado
                                </button>
                            </div>
                        </div>

                        <!-- Textos -->
                        <div class="certificado-setting-item">
                            <div class="setting-content">
                                <div class="setting-title">Textos</div>
                                <div class="setting-description">
                                    Textos e fontes que serão impressos no certificado<br>
                                    • Não é possível alterar o posicionamento dos textos.<br>
                                    • Caso eles aparentem ser maiores do que o normal verifique a dimensão do seu template enviado, o tamanho correto é: 3508 x 2480px
                                </div>
                            </div>
                        </div>

                        <!-- Configurações de texto -->
                        <div class="text-settings">
                            <!-- Nome -->
                            <div class="text-setting-item">
                                <div class="text-label">Nome</div>
                                <div class="text-controls">
                                    <input type="text" class="color-input" value="#000000">
                                    <div class="color-picker"></div>
                                    <select class="font-select">
                                        <option value="open-sans-bold-italic">Open Sans Bold Italic</option>
                                        <option value="open-sans-italic">Open Sans Italic</option>
                                        <option value="open-sans-bold">Open Sans Bold</option>
                                        <option value="open-sans">Open Sans</option>
                                        <option value="roboto-bold">Roboto Bold</option>
                                        <option value="roboto">Roboto</option>
                                        <option value="arial-bold">Arial Bold</option>
                                        <option value="arial">Arial</option>
                                        <option value="times-bold">Times Bold</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Documento -->
                            <div class="text-setting-item">
                                <div class="text-label">Documento</div>
                                <div class="text-controls">
                                    <input type="text" class="color-input" value="#000000">
                                    <div class="color-picker"></div>
                                    <select class="font-select">
                                        <option value="open-sans-bold-italic">Open Sans Bold Italic</option>
                                        <option value="open-sans-italic" selected>Open Sans Italic</option>
                                        <option value="open-sans-bold">Open Sans Bold</option>
                                        <option value="open-sans">Open Sans</option>
                                        <option value="roboto-bold">Roboto Bold</option>
                                        <option value="roboto">Roboto</option>
                                        <option value="arial-bold">Arial Bold</option>
                                        <option value="arial">Arial</option>
                                        <option value="times-bold">Times Bold</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Data -->
                            <div class="text-setting-item">
                                <div class="text-label">Data</div>
                                <div class="text-controls">
                                    <input type="text" class="color-input" value="#000000">
                                    <div class="color-picker"></div>
                                    <select class="font-select">
                                        <option value="open-sans-bold-italic">Open Sans Bold Italic</option>
                                        <option value="open-sans-italic" selected>Open Sans Italic</option>
                                        <option value="open-sans-bold">Open Sans Bold</option>
                                        <option value="open-sans">Open Sans</option>
                                        <option value="roboto-bold">Roboto Bold</option>
                                        <option value="roboto">Roboto</option>
                                        <option value="arial-bold">Arial Bold</option>
                                        <option value="arial">Arial</option>
                                        <option value="times-bold">Times Bold</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Sequência -->
                            <div class="text-setting-item">
                                <div class="text-label">Sequência</div>
                                <div class="text-controls">
                                    <input type="text" class="color-input" value="#000000">
                                    <div class="color-picker"></div>
                                    <select class="font-select">
                                        <option value="open-sans-bold-italic">Open Sans Bold Italic</option>
                                        <option value="open-sans-italic" selected>Open Sans Italic</option>
                                        <option value="open-sans-bold">Open Sans Bold</option>
                                        <option value="open-sans">Open Sans</option>
                                        <option value="roboto-bold">Roboto Bold</option>
                                        <option value="roboto">Roboto</option>
                                        <option value="arial-bold">Arial Bold</option>
                                        <option value="arial">Arial</option>
                                        <option value="times-bold">Times Bold</option>
                                    </select>
                                </div>
                                <div class="sequence-dropdown">
                                    <select class="font-select">
                                        <option value="deste-certificado" selected>deste certificado</option>
                                        <option value="da-plataforma">da plataforma</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- QRCode -->
                        <div class="certificado-setting-item">
                            <div class="setting-content">
                                <div class="setting-title">QRCode</div>
                                <div class="setting-description">Posição e cores do QRCode</div>
                            </div>
                            <div class="setting-toggle">
                                <label class="toggle-switch-cert">
                                    <input type="checkbox" id="show-qrcode">
                                    <span class="toggle-slider-cert"></span>
                                </label>
                            </div>
                        </div>

                        <!-- Configurações QRCode -->
                        <div id="qrcode-settings" style="display: none;">
                            <div class="certificado-setting-item">
                                <div class="setting-content">
                                    <div class="setting-title">Posição</div>
                                </div>
                                <div class="setting-control">
                                    <select class="certificate-dropdown">
                                        <option value="canto-inferior-direito" selected>certificados.canto_inferior_direito</option>
                                        <option value="canto-inferior-esquerdo">certificados.canto_inferior_esquerdo</option>
                                        <option value="canto-superior-direito">certificados.canto_superior_direito</option>
                                        <option value="canto-superior-esquerdo">certificados.canto_superior_esquerdo</option>
                                    </select>
                                </div>
                            </div>

                            <div class="certificado-setting-item">
                                <div class="setting-content">
                                    <div class="setting-title">Cor</div>
                                </div>
                                <div class="setting-control">
                                    <input type="text" class="color-input" value="#000000">
                                    <div class="color-picker"></div>
                                </div>
                            </div>

                            <div class="certificado-setting-item">
                                <div class="setting-content">
                                    <div class="setting-title">Cor de fundo</div>
                                </div>
                                <div class="setting-control">
                                    <input type="text" class="color-input" value="#ffffff">
                                    <div class="color-picker"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Exibição Tab Content -->
        <div class="content-list" id="exibicao-tab" style="display: none;">
            <div class="exibicao-container">
                <div class="exibicao-settings">
                    <div class="settings-title">Configurações</div>
                    
                    <!-- Miniatura da Vitrine -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Miniatura da Vitrine</div>
                            <div class="setting-description">Essa é a imagem do produto que será exibido nas vitrines.</div>
                            <div class="setting-info">JPG ou PNG até 5mb</div>
                        </div>
                        <div class="setting-control">
                            <div class="thumbnail-upload-area">
                                <div class="thumbnail-preview">
                                    <i class="fas fa-file-image"></i>
                                    <span>Imagem não selecionada</span>
                                </div>
                                <div class="upload-buttons">
                                    <button class="upload-btn">
                                        <i class="fas fa-arrow-up"></i>
                                        Enviar
                                    </button>
                                    <button class="remove-btn">
                                        <i class="fas fa-trash"></i>
                                        Remover
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cor de Destaque -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Cor de Destaque</div>
                            <div class="setting-description">Sobreescreve a cor de destaque do produto apenas para este produto.</div>
                        </div>
                        <div class="setting-control">
                            <div class="color-control">
                                <input type="text" class="color-input" value="#ff6b9d" placeholder="#ff6b9d">
                                <div class="color-picker" style="background-color: #ff6b9d;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Configuração de Conteúdo -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Configuração de Conteúdo</div>
                        </div>
                    </div>

                    <!-- Ocultar Barra de Seções -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Ocultar Barra de Seções</div>
                        </div>
                        <div class="setting-toggle">
                            <label class="toggle-switch-cert">
                                <input type="checkbox" id="hide-sections-bar">
                                <span class="toggle-slider-cert"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Exibir Progresso -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Exibir Progresso</div>
                            <div class="setting-description">Exibe o totalizador de progresso na barra de seções.</div>
                        </div>
                        <div class="setting-toggle">
                            <label class="toggle-switch-cert">
                                <input type="checkbox" id="show-progress" checked>
                                <span class="toggle-slider-cert"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Exibir Índices -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Exibir Índices</div>
                            <div class="setting-description">Exibe o índice das aulas na barra de seções 1. 2. 3...</div>
                        </div>
                        <div class="setting-toggle">
                            <label class="toggle-switch-cert">
                                <input type="checkbox" id="show-indexes" checked>
                                <span class="toggle-slider-cert"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Exibir Lista de Módulos Reduzida -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Exibir Lista de Módulos Reduzida</div>
                            <div class="setting-description">Exibe na barra lateral apenas o módulo da aula que estiver aberta, ideal para cursos muito extensos.</div>
                        </div>
                        <div class="setting-toggle">
                            <label class="toggle-switch-cert">
                                <input type="checkbox" id="show-reduced-modules">
                                <span class="toggle-slider-cert"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Marcar como Visto -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Marcar como Visto</div>
                            <div class="setting-description">Botão que marca a aula como vista antes do tempo pré-definido abaixo</div>
                        </div>
                        <div class="setting-toggle">
                            <label class="toggle-switch-cert">
                                <input type="checkbox" id="mark-as-viewed">
                                <span class="toggle-slider-cert"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Ativar -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Ativar</div>
                        </div>
                        <div class="setting-toggle">
                            <label class="toggle-switch-cert">
                                <input type="checkbox" id="activate-viewed">
                                <span class="toggle-slider-cert"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Ocultar após Progresso -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Ocultar após Progresso</div>
                        </div>
                        <div class="setting-toggle">
                            <label class="toggle-switch-cert">
                                <input type="checkbox" id="hide-after-progress">
                                <span class="toggle-slider-cert"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Tempo para Progresso -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Tempo para Progresso</div>
                            <div class="setting-description">Em quanto tempo o conteúdo deve ser marcado como visto? Caso não definido, o progresso será em 30 segundos após o acesso.</div>
                        </div>
                        <div class="setting-control">
                            <input type="number" class="time-input" value="30" min="1" max="3600">
                            <span class="time-unit">segundos</span>
                        </div>
                    </div>

                    <!-- Navegação -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Navegação</div>
                            <div class="setting-description">Navegação (anterior e próximo) localizada abaixo de cada Aula.</div>
                        </div>
                        <div class="setting-control">
                            <select class="certificate-dropdown">
                                <option value="tipo">Tipo</option>
                                <option value="miniatura">Miniatura</option>
                                <option value="formato">Formato</option>
                                <option value="automatico">Automático</option>
                            </select>
                        </div>
                    </div>

                    <!-- Exibir Título -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Exibir Título</div>
                        </div>
                        <div class="setting-toggle">
                            <label class="toggle-switch-cert">
                                <input type="checkbox" id="show-title" checked>
                                <span class="toggle-slider-cert"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Próximo Produto -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Próximo Produto</div>
                            <div class="setting-description">Produto sugerido ao final do conteúdo</div>
                        </div>
                    </div>

                    <!-- Texto -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Texto</div>
                            <div class="setting-description">Texto exibido no link (Nome do Produto)</div>
                        </div>
                        <div class="setting-control">
                            <input type="text" class="text-input" placeholder="Nome do Produto">
                        </div>
                    </div>

                    <!-- Produto -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Produto</div>
                        </div>
                        <div class="setting-control">
                            <select class="certificate-dropdown">
                                <option value="">Selecione um produto</option>
                                <option value="produto1">Produto 1</option>
                                <option value="produto2">Produto 2</option>
                            </select>
                        </div>
                    </div>

                    <!-- Alias dos Conteúdos -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Alias dos Conteúdos</div>
                            <div class="setting-description">Nomear conteúdos como por ex.: aulas, vídeos, artigos..</div>
                        </div>
                    </div>

                    <!-- Plural -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Plural</div>
                        </div>
                        <div class="setting-control">
                            <input type="text" class="text-input" value="aulas">
                        </div>
                    </div>

                    <!-- Singular -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Singular</div>
                        </div>
                        <div class="setting-control">
                            <input type="text" class="text-input" value="aula">
                        </div>
                    </div>

                    <!-- Modo Teatro Padrão -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Modo Teatro Padrão</div>
                            <div class="setting-description">Ativar o modo teatro dos vídeos como padrão de exibição.</div>
                        </div>
                        <div class="setting-toggle">
                            <label class="toggle-switch-cert">
                                <input type="checkbox" id="theater-mode">
                                <span class="toggle-slider-cert"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Vídeo em destaque -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Vídeo em destaque</div>
                            <div class="setting-description">Reordena o conteúdo para que o vídeo apareça antes dos módulos.</div>
                        </div>
                        <div class="setting-toggle">
                            <label class="toggle-switch-cert">
                                <input type="checkbox" id="featured-video">
                                <span class="toggle-slider-cert"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Configuração de Listagem -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Configuração de Listagem</div>
                        </div>
                    </div>

                    <!-- Layout -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Layout</div>
                            <div class="setting-description">Selecionar uma opção para habilitar a listagem de conteúdos desse produto.</div>
                        </div>
                        <div class="setting-control">
                            <select class="certificate-dropdown">
                                <option value="">Selecione um layout</option>
                                <option value="estilo-cademi">Estilo Cademí</option>
                                <option value="banner">Banner</option>
                            </select>
                        </div>
                    </div>

                    <!-- Formato -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Formato</div>
                        </div>
                        <div class="setting-control">
                            <select class="certificate-dropdown">
                                <option value="">Selecione um formato</option>
                                <option value="automatico">Automático</option>
                                <option value="banner">Banner</option>
                            </select>
                        </div>
                    </div>

                    <!-- Estilo Cademí -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Estilo Cademí</div>
                        </div>
                    </div>

                    <!-- Opções -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Opções</div>
                        </div>
                    </div>

                    <!-- Exibir Módulos como Carrossel? -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Exibir Módulos como Carrossel?</div>
                        </div>
                        <div class="setting-toggle">
                            <label class="toggle-switch-cert">
                                <input type="checkbox" id="carousel-modules">
                                <span class="toggle-slider-cert"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Exibir Títulos? -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Exibir Títulos?</div>
                        </div>
                        <div class="setting-toggle">
                            <label class="toggle-switch-cert">
                                <input type="checkbox" id="show-titles" checked>
                                <span class="toggle-slider-cert"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Formato das Miniaturas -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Formato das Miniaturas:</div>
                        </div>
                        <div class="setting-control">
                            <select class="certificate-dropdown">
                                <option value="automatico" selected>Automático</option>
                                <option value="banner">Banner</option>
                            </select>
                        </div>
                    </div>

                    <!-- Banner -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Banner</div>
                            <div class="setting-description">A listagem de conteúdo do produto possui apenas um banner.</div>
                        </div>
                    </div>

                    <!-- Ativar banner? -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Ativar banner?</div>
                        </div>
                        <div class="setting-toggle">
                            <label class="toggle-switch-cert">
                                <input type="checkbox" id="activate-banner">
                                <span class="toggle-slider-cert"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Botão Salvar -->
                    <div class="exibicao-setting-item">
                        <div class="setting-content">
                            <button class="save-settings-btn" onclick="saveDisplaySettings()">
                                <i class="fas fa-save"></i>
                                Salvar Configurações de Exibição
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gamificação Tab Content -->
        <div class="content-list" id="gamificacao-tab" style="display: none;">
            <div class="gamificacao-container">
                <div class="gamificacao-empty">
                    <div class="gamificacao-empty-text">
                        Adicione elementos de gamificação! 🎮
                    </div>
                    <button class="config-gamificacao-btn" onclick="configureGamification()">
                        <i class="fas fa-gamepad"></i>
                        Configurar Gamificação
                    </button>
                </div>
            </div>
        </div>

        <!-- Definições Tab Content -->
        <div class="content-list" id="definicoes-tab" style="display: none;">
            <div class="definicoes-container">
                <div class="definicoes-settings">
                    <div class="settings-title">Definições</div>
                    
                    <!-- Nome -->
                    <div class="definicoes-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Nome</div>
                            <div class="setting-description">Título do produto</div>
                        </div>
                        <div class="setting-control">
                            <input type="text" class="text-input" value="<?= htmlspecialchars($produto['nome'] ?? 'Pílulas de Conhecimento') ?>" placeholder="Nome do produto">
                        </div>
                    </div>

                    <!-- Formato -->
                    <div class="definicoes-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Formato</div>
                            <div class="setting-description">Os formatos são templates de configurações de Exibição, que podem ser alteradas individualmente por produto na aba Exibição.</div>
                        </div>
                        <div class="setting-control">
                            <select class="certificate-dropdown">
                                <option value="cursos">Cursos</option>
                                <option value="series" selected>Séries</option>
                                <option value="blog">Blog</option>
                                <option value="url-incorporada">URL incorporada</option>
                                <option value="produto-atalho">Produto atalho</option>
                            </select>
                        </div>
                    </div>

                    <!-- Produto grátis -->
                    <div class="definicoes-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Produto grátis</div>
                            <div class="setting-description">Produto grátis são acessíveis por todos os usuários.</div>
                        </div>
                        <div class="setting-toggle">
                            <label class="toggle-switch-cert">
                                <input type="checkbox" id="produto-gratuito" checked>
                                <span class="toggle-slider-cert"></span>
                            </label>
                            <span class="toggle-label">Gratuito</span>
                        </div>
                    </div>

                    <!-- Regra de Liberação -->
                    <div class="definicoes-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Regra de Liberação</div>
                        </div>
                        <div class="setting-control">
                            <select class="certificate-dropdown">
                                <option value="turma-padrao" selected>Turma Padrão</option>
                                <option value="turma-premium">Turma Premium</option>
                                <option value="turma-vip">Turma VIP</option>
                            </select>
                        </div>
                    </div>

                    <!-- Tempo de Acesso -->
                    <div class="definicoes-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Tempo de Acesso</div>
                        </div>
                        <div class="setting-control">
                            <select class="certificate-dropdown">
                                <option value="vitalicio" selected>Acesso vitalício</option>
                                <option value="30-dias">30 dias</option>
                                <option value="90-dias">90 dias</option>
                                <option value="1-ano">1 ano</option>
                            </select>
                        </div>
                    </div>

                    <!-- Publicar tudo -->
                    <div class="definicoes-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Publicar tudo</div>
                            <div class="setting-description">Publicar Produto, Seções e Conteúdos de uma só vez</div>
                        </div>
                        <div class="setting-toggle">
                            <label class="toggle-switch-cert">
                                <input type="checkbox" id="publicar-tudo">
                                <span class="toggle-slider-cert"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Oferta -->
                    <div class="definicoes-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Oferta</div>
                            <div class="setting-description">Caso um usuário não tenha acesso a esse produto, ele será redirecionado para essa URL.</div>
                        </div>
                        <div class="setting-control">
                            <input type="url" class="text-input" placeholder="URL de Oferta">
                        </div>
                    </div>

                    <!-- Entrega esperada -->
                    <div class="definicoes-setting-item">
                        <div class="setting-content">
                            <div class="setting-description">Caso o aluno venha a comprar a oferta, qual entrega ele receberá?</div>
                        </div>
                        <div class="setting-control">
                            <select class="certificate-dropdown">
                                <option value="">Entrega esperada</option>
                                <option value="produto-atual">Produto atual</option>
                                <option value="produto-premium">Produto premium</option>
                                <option value="produto-completo">Produto completo</option>
                            </select>
                        </div>
                    </div>

                    <!-- Legal -->
                    <div class="definicoes-setting-item">
                        <div class="setting-content">
                            <div class="setting-title">Legal</div>
                            <div class="setting-description">Você também pode inserir um termo para seus usuários aceitarem ao acessar esse produto pela primeira vez:</div>
                        </div>
                        <div class="setting-control">
                            <button class="termo-aceite-btn" onclick="configureTerms()">
                                <i class="fas fa-file-contract"></i>
                                Termo de Aceite Inicial
                            </button>
                        </div>
                    </div>

                    <!-- Botão Salvar -->
                    <div class="definicoes-setting-item">
                        <div class="setting-content">
                            <button class="save-settings-btn" onclick="saveDefinicoesSettings()">
                                <i class="fas fa-save"></i>
                                Salvar Definições
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Novo Módulo -->
    <div id="newModuleModal" class="modal-overlay" style="display: none;">
        <div class="modal">
            <h2 class="modal-title">Adicionar Seção</h2>
            <form class="modal-form" id="newModuleForm" method="POST">
                <input type="hidden" name="action" value="create_module">
                <input type="hidden" name="produto_id" value="<?= $produto_id ?>">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="moduleName" class="form-label">Nome</label>
                        <input type="text" id="moduleName" name="module_name" class="form-input" placeholder="Opcional">
                    </div>
                    
                    <div class="form-group">
                        <label for="moduleType" class="form-label">Tipo</label>
                        <select id="moduleType" name="module_type" class="form-select" required>
                            <option value="modulo">Módulo</option>
                            <option value="bonus">Bônus</option>
                        </select>
                    </div>
                </div>
                
                <div class="modal-actions">
                    <button type="button" class="modal-btn cancel" onclick="closeModuleModal()">Cancelar</button>
                    <button type="submit" class="modal-btn save">Salvar & Continuar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Nova Aula -->
    <div id="newLessonModal" class="modal-overlay" style="display: none;">
        <div class="modal">
            <h2 class="modal-title">Nova Aula</h2>
            <form class="modal-form" id="newLessonForm" method="POST">
                <input type="hidden" name="action" value="create_lesson">
                <input type="hidden" name="produto_id" value="<?= $produto_id ?>">
                <input type="hidden" name="modulo_id" id="lessonModuloId">
                
                <div class="form-group">
                    <label for="lessonName" class="form-label">Nome da Aula</label>
                    <input type="text" id="lessonName" name="lesson_name" class="form-input" placeholder="Digite o nome da aula" required>
                </div>
                
                <div class="form-group">
                    <label for="lessonType" class="form-label">Tipo de Conteúdo</label>
                    <select id="lessonType" name="lesson_type" class="form-select" required>
                        <option value="">Selecione o tipo</option>
                        <option value="video">Vídeo</option>
                        <option value="texto">Texto</option>
                        <option value="audio">Áudio</option>
                        <option value="quiz">Quiz</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="lessonStatus" class="form-label">Status</label>
                    <select id="lessonStatus" name="lesson_status" class="form-select" required>
                        <option value="draft">Rascunho</option>
                        <option value="published">Publicado</option>
                        <option value="unlisted">Não listado</option>
                    </select>
                </div>
                
                <div class="modal-actions">
                    <button type="button" class="modal-btn cancel" onclick="closeLessonModal()">Cancelar</button>
                    <button type="submit" class="modal-btn save">Criar Aula</button>
                </div>
            </form>
        </div>
    </div>

    <a href="https://wa.me/5511999999999" target="_blank" class="whatsapp-float">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script>
        // Funcionalidade do toggle de tema
        document.getElementById('theme-toggle').addEventListener('change', function() {
            console.log(`Tema alterado para: ${this.checked ? 'Escuro' : 'Claro'}`);
        });

        // Funcionalidade das abas
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', function() {
                // Remove active de todas as abas
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                // Adiciona active na aba clicada
                this.classList.add('active');
                
                // Esconder todos os conteúdos das abas
                document.querySelectorAll('[id$="-tab"]').forEach(content => {
                    content.style.display = 'none';
                });
                
                // Mostrar conteúdo da aba clicada
                const tabText = this.textContent.trim().toLowerCase();
                let tabId = '';
                
                switch(tabText) {
                    case 'conteúdo':
                        tabId = 'content-tab';
                        break;
                    case 'provas':
                        tabId = 'provas-tab';
                        break;
                    case 'certificado':
                        tabId = 'certificado-tab';
                        break;
                    case 'exibição':
                        tabId = 'exibicao-tab';
                        break;
                    case 'gamificação':
                        tabId = 'gamificacao-tab';
                        break;
                    case 'definições':
                        tabId = 'definicoes-tab';
                        break;
                }
                
                if (tabId) {
                    document.getElementById(tabId).style.display = 'block';
                }
            });
        });

        // Funcionalidade dos handles de arrastar
        document.querySelectorAll('.drag-handle').forEach(handle => {
            handle.addEventListener('click', function() {
                console.log('Arrastar item');
            });
        });

        // Funcionalidade dos botões de ação (exceto upload de miniatura)
        document.querySelectorAll('.action-btn:not(.upload-thumbnail-btn)').forEach(btn => {
            btn.addEventListener('click', function() {
                const text = this.textContent.trim();
                alert(`Ação "${text}" em desenvolvimento!`);
            });
        });

        // Função para upload de miniatura da aula
        function uploadLessonThumbnail(aulaId) {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = 'image/jpeg,image/png,image/gif';
            
            input.onchange = function(e) {
                const file = e.target.files[0];
                if (!file) return;
                
                const formData = new FormData();
                formData.append('thumbnail', file);
                formData.append('aula_id', aulaId);
                
                // Mostrar loading
                const btn = document.querySelector(`[onclick="uploadLessonThumbnail(${aulaId})"]`);
                const originalContent = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                btn.disabled = true;
                
                fetch('upload-lesson-thumbnail.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Miniatura da aula salva com sucesso!');
                        // Recarregar a página para mostrar a nova miniatura
                        location.reload();
                    } else {
                        alert('Erro ao salvar miniatura: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Erro no upload:', error);
                    alert('Erro ao fazer upload da miniatura');
                })
                .finally(() => {
                    btn.innerHTML = originalContent;
                    btn.disabled = false;
                });
            };
            
            input.click();
        }

        // Função para alternar dropdown de status
        function toggleStatusDropdown(lessonId) {
            const dropdown = document.getElementById(`status-dropdown-${lessonId}`);
            const isVisible = dropdown.classList.contains('show');
            
            // Fechar todos os outros dropdowns
            document.querySelectorAll('.status-dropdown-menu').forEach(menu => {
                menu.classList.remove('show', 'upward');
            });
            
            // Mostrar/esconder o dropdown atual
            if (!isVisible) {
                // Encontrar o botão que acionou o dropdown
                const button = dropdown.previousElementSibling;
                const buttonRect = button.getBoundingClientRect();
                
                // Calcular posição do dropdown
                const dropdownTop = buttonRect.bottom + window.scrollY + 5;
                const dropdownLeft = buttonRect.right - 150; // 150px é a largura do dropdown
                
                // Posicionar o dropdown
                dropdown.style.top = dropdownTop + 'px';
                dropdown.style.left = dropdownLeft + 'px';
                
                dropdown.classList.add('show');
                
                // Verificar se deve aparecer para cima
                setTimeout(() => {
                    const rect = dropdown.getBoundingClientRect();
                    const viewportHeight = window.innerHeight;
                    
                    // Se o dropdown vai sair da tela para baixo, mostrar para cima
                    if (rect.bottom > viewportHeight - 20) {
                        dropdown.classList.add('upward');
                        dropdown.style.top = (buttonRect.top + window.scrollY - 5) + 'px';
                    }
                }, 10);
            }
        }

        // Função para alterar status da aula
        function changeLessonStatus(lessonId, newStatus) {
            const label = newStatus==='published'?'Publicado':(newStatus==='draft'?'Rascunho':(newStatus==='unlisted'?'Não listado':'Oculto'));
            if (confirm(`Tem certeza que deseja alterar o status da aula para "${label}"?`)) {
                // Aqui você pode fazer uma requisição AJAX para atualizar o status
                fetch('update-lesson-status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        lesson_id: lessonId,
                        status: newStatus
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`Status alterado para "${newStatus}" com sucesso!`);
                        location.reload(); // Recarregar a página para mostrar as mudanças
                    } else {
                        alert('Erro ao alterar status: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    alert('Erro ao alterar status da aula');
                });
            }
        }

        // Função para alterar status do módulo
        function changeModuleStatus(moduleId, newStatus) {
            const label = newStatus==='published'?'Publicado':(newStatus==='draft'?'Rascunho':(newStatus==='unlisted'?'Não listado':'Oculto'));
            if (confirm(`Tem certeza que deseja alterar o status do módulo para "${label}"?`)) {
                // Aqui você pode fazer uma requisição AJAX para atualizar o status
                fetch('update-module-status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        module_id: moduleId,
                        status: newStatus
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`Status do módulo alterado para "${newStatus}" com sucesso!`);
                        location.reload(); // Recarregar a página para mostrar as mudanças
                    } else {
                        alert('Erro ao alterar status do módulo: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    alert('Erro ao alterar status do módulo');
                });
            }
        }

        // Função para editar aula
        function editLesson(lessonId) {
            // Redirecionar para página de edição da aula
            window.location.href = `editar-aula.php?id=${lessonId}`;
        }

        // Fechar dropdowns ao clicar fora
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.status-dropdown')) {
                document.querySelectorAll('.status-dropdown-menu').forEach(menu => {
                    menu.classList.remove('show', 'upward');
                });
            }
        });

        // Funcionalidade do toggle de certificado
        document.addEventListener('DOMContentLoaded', function() {
            const certificateToggle = document.getElementById('activate-certificate');
            const advancedSettings = document.getElementById('certificate-advanced-settings');
            const qrcodeToggle = document.getElementById('show-qrcode');
            const qrcodeSettings = document.getElementById('qrcode-settings');
            
            if (certificateToggle) {
                certificateToggle.addEventListener('change', function() {
                    const isActive = this.checked;
                    console.log('Certificado ativado:', isActive);
                    
                    // Mostrar/ocultar configurações avançadas
                    if (advancedSettings) {
                        advancedSettings.style.display = isActive ? 'block' : 'none';
                    }
                    
                    if (isActive) {
                        console.log('Certificado ativado para o produto');
                    } else {
                        console.log('Certificado desativado para o produto');
                    }
                });
            }
            
            // Funcionalidade do toggle QRCode
            if (qrcodeToggle) {
                qrcodeToggle.addEventListener('change', function() {
                    const isActive = this.checked;
                    
                    if (qrcodeSettings) {
                        qrcodeSettings.style.display = isActive ? 'block' : 'none';
                    }
                    
                    console.log('QRCode ativado:', isActive);
                });
            }
            
            // Funcionalidade dos color pickers
            document.querySelectorAll('.color-picker').forEach(picker => {
                picker.addEventListener('click', function() {
                    const colorInput = this.previousElementSibling;
                    if (colorInput && colorInput.classList.contains('color-input')) {
                        // Simular abertura de color picker
                        colorInput.focus();
                        colorInput.select();
                    }
                });
            });
            
            // Atualizar cor do color picker quando input muda
            document.querySelectorAll('.color-input').forEach(input => {
                input.addEventListener('input', function() {
                    const picker = this.nextElementSibling;
                    if (picker && picker.classList.contains('color-picker')) {
                        picker.style.backgroundColor = this.value;
                    }
                });
            });
            
            // Funcionalidade dos botões
            document.querySelectorAll('.download-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    alert('Download do JPEG de referência iniciado!');
                });
            });
            
            document.querySelectorAll('.upload-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    alert('Funcionalidade de upload em desenvolvimento!');
                });
            });
            
            document.querySelectorAll('.remove-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    if (confirm('Tem certeza que deseja remover a imagem do certificado?')) {
                        alert('Imagem removida!');
                    }
                });
            });
            
            document.querySelectorAll('.issue-certificate-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    alert('Certificado emitido com sucesso!');
                });
            });
            
            // Funcionalidades da aba Exibição
            initializeDisplaySettings();
        });
        
        // Funções específicas para configurações de exibição
        function initializeDisplaySettings() {
            // Upload de miniatura
            document.querySelectorAll('.upload-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const input = document.createElement('input');
                    input.type = 'file';
                    input.accept = 'image/jpeg,image/png';
                    input.onchange = function(e) {
                        const file = e.target.files[0];
                        if (file) {
                            if (file.size > 5 * 1024 * 1024) {
                                alert('Arquivo deve ter no máximo 5MB!');
                                return;
                            }
                            if (!file.type.match(/^image\/(jpeg|png)$/)) {
                                alert('Apenas arquivos JPG ou PNG são permitidos!');
                                return;
                            }
                            
                            // Mostrar preview imediatamente
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const preview = document.querySelector('.thumbnail-preview');
                                const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
                                preview.innerHTML = `
                                    <img src="${e.target.result}" style="max-width: 100%; max-height: 100px; border-radius: 0.25rem;">
                                    <div style="font-size: 0.75rem; margin-top: 0.5rem; color: #9ca3af;">
                                        ${file.name} (${fileSizeMB}MB)
                                    </div>
                                `;
                            };
                            reader.readAsDataURL(file);
                            
                            // Fazer upload real do arquivo
                            uploadThumbnail(file);
                        }
                    };
                    input.click();
                });
            });
            
            // Função para fazer upload real da miniatura
            function uploadThumbnail(file) {
                const formData = new FormData();
                formData.append('thumbnail', file);
                formData.append('produto_id', <?= $produto_id ?>);
                
                // Mostrar loading
                const preview = document.querySelector('.thumbnail-preview');
                const originalContent = preview.innerHTML;
                preview.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';
                
                fetch('upload-thumbnail.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        console.log('Miniatura salva:', data.filename);
                        // Manter o preview que já foi mostrado
                    } else {
                        preview.innerHTML = originalContent;
                        alert('Erro ao salvar miniatura: ' + data.message);
                    }
                })
                .catch(error => {
                    preview.innerHTML = originalContent;
                    console.error('Erro no upload:', error);
                    alert('Erro ao fazer upload da miniatura');
                });
            }
            
            // Remover miniatura
            document.querySelectorAll('.remove-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    if (confirm('Tem certeza que deseja remover a miniatura?')) {
                        const preview = document.querySelector('.thumbnail-preview');
                        preview.innerHTML = `
                            <i class="fas fa-file-image"></i>
                            <span>Imagem não selecionada</span>
                        `;
                        console.log('Miniatura removida');
                        alert('Miniatura removida com sucesso!');
                    }
                });
            });
            
            // Color picker para cor de destaque
            const colorInput = document.querySelector('.color-control .color-input');
            const colorPicker = document.querySelector('.color-control .color-picker');
            
            if (colorInput && colorPicker) {
                colorInput.addEventListener('input', function() {
                    const color = this.value;
                    if (/^#[0-9A-F]{6}$/i.test(color)) {
                        colorPicker.style.backgroundColor = color;
                        console.log('Cor de destaque alterada para:', color);
                    }
                });
            }
            
            // Toggles funcionais
            document.querySelectorAll('#exibicao-tab input[type="checkbox"]').forEach(toggle => {
                toggle.addEventListener('change', function() {
                    const settingName = this.id.replace(/-/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                    console.log(`${settingName}: ${this.checked ? 'Ativado' : 'Desativado'}`);
                });
            });
            
            // Input de tempo
            const timeInput = document.querySelector('.time-input');
            if (timeInput) {
                timeInput.addEventListener('change', function() {
                    const time = parseInt(this.value);
                    if (time < 1) this.value = 1;
                    if (time > 3600) this.value = 3600;
                    console.log('Tempo para progresso:', this.value, 'segundos');
                });
            }
            
            // Dropdowns
            document.querySelectorAll('#exibicao-tab select').forEach(dropdown => {
                dropdown.addEventListener('change', function() {
                    console.log('Configuração alterada:', this.value);
                });
            });
            
            // Inputs de texto
            document.querySelectorAll('#exibicao-tab .text-input').forEach(input => {
                input.addEventListener('input', function() {
                    console.log('Texto alterado:', this.value);
                });
            });
        }
        
        // Função para salvar configurações de exibição
        function saveDisplaySettings() {
            const settings = {
                highlightColor: document.querySelector('.color-control .color-input')?.value || '#ff6b9d',
                hideSectionsBar: document.getElementById('hide-sections-bar')?.checked || false,
                showProgress: document.getElementById('show-progress')?.checked || true,
                showIndexes: document.getElementById('show-indexes')?.checked || true,
                showReducedModules: document.getElementById('show-reduced-modules')?.checked || false,
                markAsViewed: document.getElementById('mark-as-viewed')?.checked || false,
                activateViewed: document.getElementById('activate-viewed')?.checked || false,
                hideAfterProgress: document.getElementById('hide-after-progress')?.checked || false,
                progressTime: parseInt(document.querySelector('.time-input')?.value) || 30,
                navigation: document.querySelectorAll('#exibicao-tab select')[0]?.value || 'tipo',
                showTitle: document.getElementById('show-title')?.checked || true,
                nextProductText: document.querySelectorAll('#exibicao-tab .text-input')[0]?.value || '',
                nextProduct: document.querySelectorAll('#exibicao-tab select')[1]?.value || '',
                pluralAlias: document.querySelectorAll('#exibicao-tab .text-input')[1]?.value || 'aulas',
                singularAlias: document.querySelectorAll('#exibicao-tab .text-input')[2]?.value || 'aula',
                theaterMode: document.getElementById('theater-mode')?.checked || false,
                featuredVideo: document.getElementById('featured-video')?.checked || false,
                layout: document.querySelectorAll('#exibicao-tab select')[2]?.value || '',
                format: document.querySelectorAll('#exibicao-tab select')[3]?.value || '',
                carouselModules: document.getElementById('carousel-modules')?.checked || false,
                showTitles: document.getElementById('show-titles')?.checked || true,
                thumbnailFormat: document.querySelectorAll('#exibicao-tab select')[4]?.value || 'automatico',
                activateBanner: document.getElementById('activate-banner')?.checked || false
            };
            
            console.log('Configurações de exibição coletadas:', settings);
            
            // Simular salvamento
            const btn = document.querySelector('.save-settings-btn');
            const originalText = btn.innerHTML;
            
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Salvando...';
            btn.disabled = true;
            
            // Fazer requisição AJAX para salvar no banco
            fetch('save-display-settings.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({...settings, produto_id: <?= $produto_id ?>})
            })
            .then(response => response.json())
            .then(data => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                
                if (data.success) {
                    alert('Configurações de exibição salvas com sucesso!');
                    console.log('Configurações salvas:', data);
                } else {
                    alert('Erro ao salvar: ' + data.message);
                    console.error('Erro:', data);
                }
            })
            .catch(error => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                console.error('Erro na requisição:', error);
                alert('Erro ao salvar configurações. Tente novamente.');
            });
        }

        // Funções para os botões das abas
        function createNewTest() {
            window.location.href = `configuracoes-prova.php?produto_id=<?= $produto_id ?>`;
        }

        function configureCertificate() {
            // Função para configurar certificado - já implementada na aba
            console.log('Configuração de certificado acessada');
        }

        function configureDisplay() {
            // Função para configurar exibição - já implementada na aba
            console.log('Configuração de exibição acessada');
        }

        function configureGamification() {
            alert('Funcionalidade "Configurar Gamificação" em desenvolvimento!');
        }

        function configureSettings() {
            alert('Funcionalidade "Configurar Definições" em desenvolvimento!');
        }
        
        // Função para configurar termos de aceite
        function configureTerms() {
            alert('Funcionalidade "Termo de Aceite Inicial" em desenvolvimento!');
        }
        
        // Função para salvar configurações de definições
        function saveDefinicoesSettings() {
            const settings = {
                nome: document.querySelector('#definicoes-tab .text-input')?.value || '',
                formato: document.querySelectorAll('#definicoes-tab .certificate-dropdown')[0]?.value || 'series',
                produto_gratuito: document.getElementById('produto-gratuito')?.checked || false,
                regra_liberacao: document.querySelectorAll('#definicoes-tab .certificate-dropdown')[1]?.value || 'turma-padrao',
                tempo_acesso: document.querySelectorAll('#definicoes-tab .certificate-dropdown')[2]?.value || 'vitalicio',
                publicar_tudo: document.getElementById('publicar-tudo')?.checked || false,
                url_oferta: document.querySelectorAll('#definicoes-tab .text-input')[1]?.value || '',
                entrega_esperada: document.querySelectorAll('#definicoes-tab .certificate-dropdown')[3]?.value || ''
            };
            
            console.log('Configurações de definições coletadas:', settings);
            
            // Simular salvamento
            const btn = document.querySelector('#definicoes-tab .save-settings-btn');
            const originalText = btn.innerHTML;
            
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Salvando...';
            btn.disabled = true;
            
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                alert('Definições salvas com sucesso!');
                
                // Aqui você pode fazer uma requisição AJAX para salvar no banco
                // fetch('save-definicoes-settings.php', {
                //     method: 'POST',
                //     headers: { 'Content-Type': 'application/json' },
                //     body: JSON.stringify({...settings, produto_id: <?= $produto_id ?>})
                // });
            }, 1500);
        }

        // Funcionalidade do botão novo módulo
        document.querySelector('.new-module-btn').addEventListener('click', function() {
            openModuleModal();
        });

        // Funções do modal
        function openModuleModal() {
            document.getElementById('newModuleModal').style.display = 'flex';
        }

        function closeModuleModal() {
            document.getElementById('newModuleModal').style.display = 'none';
            document.getElementById('newModuleForm').reset();
        }

        function openLessonModal(moduloId = null) {
            // Se um módulo específico foi passado, redirecionar para nova página
            if (moduloId) {
                window.location.href = `nova-aula.php?produto_id=<?= $produto_id ?>&modulo_id=${moduloId}`;
                return;
            }
            
            // Verificar se há módulos disponíveis
            const modulos = <?= json_encode($modulos_db) ?>;
            
            if (modulos.length === 0) {
                alert('Você precisa criar pelo menos um módulo antes de adicionar aulas!');
                return;
            }
            
            // Se há apenas um módulo, usar ele automaticamente
            if (modulos.length === 1) {
                window.location.href = `nova-aula.php?produto_id=<?= $produto_id ?>&modulo_id=${modulos[0].id}`;
            } else {
                // Se há múltiplos módulos, mostrar seleção
                showModuleSelection();
            }
        }

        function showModuleSelection() {
            const modulos = <?= json_encode($modulos_db) ?>;
            let options = 'Selecione o módulo para a nova aula:\n\n';
            
            modulos.forEach((modulo, index) => {
                options += `${index + 1}. ${modulo.nome}\n`;
            });
            
            const selection = prompt(options + '\nDigite o número do módulo:');
            
            if (selection && selection >= 1 && selection <= modulos.length) {
                const moduloSelecionado = modulos[selection - 1];
                window.location.href = `nova-aula.php?produto_id=<?= $produto_id ?>&modulo_id=${moduloSelecionado.id}`;
            }
        }

        function closeLessonModal() {
            document.getElementById('newLessonModal').style.display = 'none';
            document.getElementById('newLessonForm').reset();
        }

        function toggleModuleMenu(moduleId) {
            console.log('Toggle module menu for ID:', moduleId);
            alert('Menu do módulo em desenvolvimento!');
        }

        // Fechar modal ao clicar fora
        document.getElementById('newModuleModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModuleModal();
            }
        });

        document.getElementById('newLessonModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeLessonModal();
            }
        });

        // Funcionalidade dos botões de editar
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                alert('Funcionalidade "Editar" em desenvolvimento!');
            });
        });

        function toggleProdutoStatus(btn){
            const form = btn.closest('form');
            const current = form.querySelector('input[name="status"]').value;
            const next = current === 'published' ? 'draft' : 'published';
            form.querySelector('input[name="status"]').value = current; // enviado como atual para o script decidir
            // feedback rápido
            btn.querySelector('.status-text').textContent = next.charAt(0).toUpperCase()+next.slice(1);
            form.submit();
        }
        function openLiberacao(){
            alert('Configurações de liberação (turmas/períodos) em desenvolvimento.');
        }
    </script>
</body>
</html>
