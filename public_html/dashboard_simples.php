<?php
// Dashboard simples para teste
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

$user_name = $_SESSION['user_name'] ?? 'Usuário';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Saber ON</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: #0f0f0f; 
            color: #fff; 
            margin: 0; 
        }
        .header { 
            background: #000; 
            border-bottom: 1px solid #333; 
            padding: 1rem 2rem; 
            position: sticky;
            top: 0;
            z-index: 2000;
            max-width: 1080px;
            margin: 0 auto;
        }
        .header-inner { 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
        }
        .logo {
            height: 28px;
        }
        .nav { 
            display: flex; 
            gap: 1rem; 
        }
        .nav a { 
            color: #9ca3af; 
            text-decoration: none; 
            font-weight: 600; 
            padding: 0.5rem 1rem; 
            border-radius: 8px; 
            transition: color 0.2s;
        }
        .nav a:hover { 
            color: #60a5fa; 
        }
        .nav a.active { 
            color: #60a5fa; 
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
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        .action-btn {
            background: #3b82f6;
            color: #fff;
            border: none;
            padding: 1rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: background 0.2s;
        }
        .action-btn:hover {
            background: #2563eb;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-inner">
            <div style="display: flex; align-items: center; gap: 1rem;">
                <img src="public/LOGO SABER ON - AZUL.png" alt="Saber ON" class="logo" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <span style="display: none; font-weight: 800; font-size: 1.25rem;">Saber ON</span>
            </div>
            <nav class="nav">
                <a href="vitrines.php">Vitrines</a>
                <a href="entregas.php">Entregas</a>
                <a href="index.php">Sair</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="welcome">
            <h1>Bem-vindo, <?= htmlspecialchars($user_name) ?>!</h1>
            <p>Gerencie seu sistema Saber ON</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Usuários</h3>
                <p class="value"><?= isset($totalUsuarios) ? $totalUsuarios : '0' ?></p>
            </div>
            <div class="stat-card">
                <h3>Vitrines</h3>
                <p class="value"><?= isset($totalVitrines) ? $totalVitrines : '0' ?></p>
            </div>
            <div class="stat-card">
                <h3>Produtos</h3>
                <p class="value"><?= isset($totalProdutos) ? $totalProdutos : '0' ?></p>
            </div>
            <div class="stat-card">
                <h3>Acessos Hoje</h3>
                <p class="value"><?= isset($acessosHoje) ? $acessosHoje : '0' ?></p>
            </div>
        </div>

        <div class="quick-actions">
            <a href="vitrines.php" class="action-btn">
                <i class="fas fa-store"></i>
                Gerenciar Vitrines
            </a>
            <a href="entregas.php" class="action-btn">
                <i class="fas fa-truck"></i>
                Gerenciar Entregas
            </a>
            <a href="#" class="action-btn">
                <i class="fas fa-chart-bar"></i>
                Ver Relatórios
            </a>
            <a href="#" class="action-btn">
                <i class="fas fa-users"></i>
                Gerenciar Usuários
            </a>
        </div>
    </div>
</body>
</html>
