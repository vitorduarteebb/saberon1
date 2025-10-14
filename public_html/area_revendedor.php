<?php
// Área do Revendedor
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    require_once 'config/init.php';
} catch (Exception $e) {
    die("Erro ao carregar init.php: " . $e->getMessage());
}

// Verificar se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Verificar se é revendedor
if ($_SESSION['user_role'] !== 'revendedor') {
    header('Location: dashboard.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'Revendedor';

// Buscar dados do revendedor
try {
    $stmt = $pdo->prepare("
        SELECT r.*, COUNT(u.id) as usuarios_cadastrados
        FROM resellers r
        LEFT JOIN users u ON u.reseller_id = r.id
        WHERE r.id = (SELECT reseller_id FROM users WHERE id = ?)
        GROUP BY r.id
    ");
    $stmt->execute([$user_id]);
    $revendedor = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro ao buscar dados do revendedor: " . $e->getMessage());
    $revendedor = null;
}

// Buscar usuários do revendedor
try {
    $stmt = $pdo->prepare("
        SELECT u.*, COUNT(c.id) as compras_count
        FROM users u
        LEFT JOIN compras c ON c.user_id = u.id
        WHERE u.reseller_id = (SELECT reseller_id FROM users WHERE id = ?)
        GROUP BY u.id
        ORDER BY u.created_at DESC
    ");
    $stmt->execute([$user_id]);
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro ao buscar usuários do revendedor: " . $e->getMessage());
    $usuarios = [];
}

// Processar criação de usuário
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'create_user') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');
    
    if ($nome && $email) {
        // Verificar se não excedeu a cota
        if ($revendedor && count($usuarios) >= $revendedor['cota_maxima']) {
            $_SESSION['error_message'] = "Cota máxima de usuários atingida ({$revendedor['cota_maxima']})";
        } else {
            try {
                $senha_hash = $senha ? password_hash($senha, PASSWORD_DEFAULT) : password_hash(bin2hex(random_bytes(8)), PASSWORD_DEFAULT);
                
                $stmt = $pdo->prepare("
                    INSERT INTO users (name, email, password, role, reseller_id, created_at) 
                    VALUES (?, ?, ?, 'aluno', ?, NOW())
                ");
                $stmt->execute([$nome, $email, $senha_hash, $revendedor['id']]);
                
                $_SESSION['success_message'] = "Usuário '{$nome}' criado com sucesso!";
                header('Location: ' . $_SERVER['PHP_SELF']);
                exit;
            } catch (PDOException $e) {
                $_SESSION['error_message'] = "Erro ao criar usuário: " . $e->getMessage();
            }
        }
    } else {
        $_SESSION['error_message'] = "Nome e email são obrigatórios!";
    }
}

$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['success_message'], $_SESSION['error_message']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área do Revendedor - Saber ON</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: #0f0f0f; 
            color: #fff; 
            margin: 0; 
        }
        .container { 
            max-width: 1080px; 
            margin: 2rem auto; 
            padding: 0 2rem; 
        }
        .welcome {
            background: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .welcome h1 {
            font-size: 2rem;
            margin: 0 0 0.5rem 0;
            color: #fff;
        }
        .welcome p {
            color: #9ca3af;
            margin: 0;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 12px;
            padding: 1.5rem;
        }
        .stat-card h3 {
            color: #9ca3af;
            font-size: 0.875rem;
            font-weight: 600;
            margin: 0 0 0.5rem 0;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .stat-card .value {
            font-size: 2rem;
            font-weight: 800;
            color: #fff;
            margin: 0;
        }
        .progress-bar {
            width: 100%;
            height: 8px;
            background: #374151;
            border-radius: 4px;
            margin-top: 0.5rem;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: #3b82f6;
            transition: width 0.3s;
        }
        .users-section {
            background: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
            margin: 0;
        }
        .btn {
            background: #3b82f6;
            color: #fff;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: background 0.2s;
        }
        .btn:hover {
            background: #2563eb;
        }
        .btn:disabled {
            background: #6b7280;
            cursor: not-allowed;
        }
        .users-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .user-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: #111;
            border: 1px solid #374151;
            border-radius: 8px;
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            background: #374151;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #60a5fa;
        }
        .user-info {
            flex: 1;
        }
        .user-name {
            font-weight: 600;
            color: #fff;
            margin: 0 0 0.25rem 0;
        }
        .user-email {
            color: #9ca3af;
            font-size: 0.875rem;
            margin: 0;
        }
        .user-stats {
            color: #9ca3af;
            font-size: 0.875rem;
        }
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        .modal-overlay.active {
            display: flex;
        }
        .modal {
            background: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 12px;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .modal-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
            margin: 0;
        }
        .close-btn {
            background: #374151;
            border: 1px solid #4b5563;
            color: #9ca3af;
            border-radius: 8px;
            padding: 0.5rem;
            cursor: pointer;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-label {
            display: block;
            color: #9ca3af;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .form-input {
            width: 100%;
            background: #111;
            border: 1px solid #374151;
            border-radius: 8px;
            color: #fff;
            padding: 0.75rem;
            font-size: 0.875rem;
        }
        .form-input:focus {
            outline: none;
            border-color: #60a5fa;
        }
        .modal-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 1.5rem;
        }
        .btn-secondary {
            background: #374151;
            color: #fff;
        }
        .btn-secondary:hover {
            background: #4b5563;
        }
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #22c55e;
        }
        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="welcome">
            <h1>Área do Revendedor</h1>
            <p>Bem-vindo, <?= htmlspecialchars($user_name) ?>! Gerencie seus usuários e acompanhe suas vendas.</p>
        </div>

        <?php if ($success_message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?= htmlspecialchars($success_message) ?>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?= htmlspecialchars($error_message) ?>
            </div>
        <?php endif; ?>

        <?php if ($revendedor): ?>
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Usuários Cadastrados</h3>
                    <p class="value"><?= count($usuarios) ?></p>
                </div>
                <div class="stat-card">
                    <h3>Cota Máxima</h3>
                    <p class="value"><?= $revendedor['cota_maxima'] ?></p>
                </div>
                <div class="stat-card">
                    <h3>Utilização</h3>
                    <p class="value"><?= round((count($usuarios) / $revendedor['cota_maxima']) * 100, 1) ?>%</p>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?= (count($usuarios) / $revendedor['cota_maxima']) * 100 ?>%"></div>
                    </div>
                </div>
                <div class="stat-card">
                    <h3>Status</h3>
                    <p class="value" style="color: <?= $revendedor['status'] === 'ativo' ? '#22c55e' : '#ef4444' ?>">
                        <?= $revendedor['status'] === 'ativo' ? 'Ativo' : 'Inativo' ?>
                    </p>
                </div>
            </div>
        <?php endif; ?>

        <div class="users-section">
            <div class="section-header">
                <h3 class="section-title">Meus Usuários</h3>
                <button class="btn" onclick="openCreateUserModal()" <?= $revendedor && count($usuarios) >= $revendedor['cota_maxima'] ? 'disabled' : '' ?>>
                    <i class="fas fa-plus"></i>
                    Novo Usuário
                </button>
            </div>

            <?php if (empty($usuarios)): ?>
                <div style="text-align: center; padding: 3rem 2rem; color: #9ca3af;">
                    <i class="fas fa-users" style="font-size: 3rem; margin-bottom: 1rem; display: block;"></i>
                    <h4 style="color: #fff; margin: 0 0 0.5rem 0;">Nenhum usuário cadastrado</h4>
                    <p style="margin: 0 0 1.5rem 0;">Comece criando seu primeiro usuário.</p>
                    <button class="btn" onclick="openCreateUserModal()">
                        <i class="fas fa-plus"></i>
                        Criar Primeiro Usuário
                    </button>
                </div>
            <?php else: ?>
                <div class="users-list">
                    <?php foreach ($usuarios as $usuario): ?>
                        <div class="user-item">
                            <div class="user-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="user-info">
                                <h4 class="user-name"><?= htmlspecialchars($usuario['name']) ?></h4>
                                <p class="user-email"><?= htmlspecialchars($usuario['email']) ?></p>
                            </div>
                            <div class="user-stats">
                                <?= $usuario['compras_count'] ?> compra(s)
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal Criar Usuário -->
    <div id="createUserModal" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">Novo Usuário</h3>
                <button class="close-btn" onclick="closeCreateUserModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="create_user">
                <div class="form-group">
                    <label class="form-label">Nome</label>
                    <input type="text" name="nome" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Senha (opcional)</label>
                    <input type="password" name="senha" class="form-input" placeholder="Deixe em branco para gerar automaticamente">
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeCreateUserModal()">Cancelar</button>
                    <button type="submit" class="btn">Criar Usuário</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openCreateUserModal() {
            document.getElementById('createUserModal').classList.add('active');
        }

        function closeCreateUserModal() {
            document.getElementById('createUserModal').classList.remove('active');
        }

        // Fechar modal ao clicar fora
        document.getElementById('createUserModal').addEventListener('click', function(e) {
            if (e.target.id === 'createUserModal') {
                closeCreateUserModal();
            }
        });
    </script>
</body>
</html>
