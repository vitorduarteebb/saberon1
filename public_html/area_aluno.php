<?php
// Área do Aluno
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

// Verificar se é aluno
if ($_SESSION['user_role'] !== 'aluno') {
    header('Location: dashboard.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'Aluno';

// Buscar cursos disponíveis (produtos publicados)
try {
    $stmt = $pdo->prepare("
        SELECT vp.*, v.titulo as vitrine_nome
        FROM vitrine_produtos vp
        JOIN vitrines v ON vp.vitrine_id = v.id
        WHERE vp.status = 'published'
        ORDER BY vp.created_at DESC
    ");
    $stmt->execute();
    $cursos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Erro ao buscar cursos: " . $e->getMessage());
    $cursos = [];
}

// Buscar módulos e aulas dos cursos
$cursos_com_conteudo = [];
foreach ($cursos as $curso) {
    try {
        // Buscar módulos
        $stmt = $pdo->prepare("
            SELECT * FROM produto_modulos 
            WHERE produto_id = ? 
            ORDER BY ordem ASC, id ASC
        ");
        $stmt->execute([$curso['id']]);
        $modulos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Para cada módulo, buscar aulas
        foreach ($modulos as &$modulo) {
            $stmt = $pdo->prepare("
                SELECT * FROM produto_aulas 
                WHERE modulo_id = ? 
                ORDER BY ordem ASC, id ASC
            ");
            $stmt->execute([$modulo['id']]);
            $modulo['aulas'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        
        $curso['modulos'] = $modulos;
        $cursos_com_conteudo[] = $curso;
    } catch (PDOException $e) {
        error_log("Erro ao buscar conteúdo do curso {$curso['id']}: " . $e->getMessage());
        $curso['modulos'] = [];
        $cursos_com_conteudo[] = $curso;
    }
}

// Buscar progresso do usuário (simulado por enquanto)
$progresso = [];
foreach ($cursos_com_conteudo as $curso) {
    $total_aulas = 0;
    $aulas_assistidas = 0;
    
    foreach ($curso['modulos'] as $modulo) {
        $total_aulas += count($modulo['aulas']);
        // Simular progresso aleatório
        $aulas_assistidas += rand(0, count($modulo['aulas']));
    }
    
    $progresso[$curso['id']] = [
        'total' => $total_aulas,
        'assistidas' => $aulas_assistidas,
        'percentual' => $total_aulas > 0 ? round(($aulas_assistidas / $total_aulas) * 100, 1) : 0
    ];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área do Aluno - Saber ON</title>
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
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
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
        .courses-section {
            background: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
            margin: 0 0 1.5rem 0;
        }
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        .course-card {
            background: #111;
            border: 1px solid #374151;
            border-radius: 12px;
            padding: 1.5rem;
            transition: border-color 0.2s;
        }
        .course-card:hover {
            border-color: #60a5fa;
        }
        .course-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .course-icon {
            width: 50px;
            height: 50px;
            background: #374151;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #60a5fa;
            font-size: 1.25rem;
        }
        .course-info h4 {
            font-size: 1.125rem;
            font-weight: 600;
            color: #fff;
            margin: 0 0 0.25rem 0;
        }
        .course-meta {
            color: #9ca3af;
            font-size: 0.875rem;
        }
        .course-description {
            color: #9ca3af;
            font-size: 0.875rem;
            margin-bottom: 1rem;
            line-height: 1.5;
        }
        .course-progress {
            margin-bottom: 1rem;
        }
        .progress-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        .progress-text {
            color: #9ca3af;
            font-size: 0.875rem;
        }
        .progress-percent {
            color: #60a5fa;
            font-weight: 600;
            font-size: 0.875rem;
        }
        .progress-bar {
            width: 100%;
            height: 8px;
            background: #374151;
            border-radius: 4px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: #60a5fa;
            transition: width 0.3s;
        }
        .course-actions {
            display: flex;
            gap: 0.75rem;
        }
        .btn {
            background: #3b82f6;
            color: #fff;
            border: none;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: background 0.2s;
            font-size: 0.875rem;
        }
        .btn:hover {
            background: #2563eb;
        }
        .btn-secondary {
            background: #374151;
            color: #fff;
        }
        .btn-secondary:hover {
            background: #4b5563;
        }
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: #9ca3af;
        }
        .empty-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }
        .empty-state h4 {
            color: #fff;
            margin: 0 0 0.5rem 0;
        }
        .empty-state p {
            margin: 0;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container">
        <div class="welcome">
            <h1>Área do Aluno</h1>
            <p>Bem-vindo, <?= htmlspecialchars($user_name) ?>! Continue seus estudos e acompanhe seu progresso.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Cursos Inscritos</h3>
                <p class="value"><?= count($cursos_com_conteudo) ?></p>
            </div>
            <div class="stat-card">
                <h3>Aulas Assistidas</h3>
                <p class="value"><?= array_sum(array_column($progresso, 'assistidas')) ?></p>
            </div>
            <div class="stat-card">
                <h3>Progresso Médio</h3>
                <p class="value"><?= count($progresso) > 0 ? round(array_sum(array_column($progresso, 'percentual')) / count($progresso), 1) : 0 ?>%</p>
            </div>
            <div class="stat-card">
                <h3>Certificados</h3>
                <p class="value">0</p>
            </div>
        </div>

        <div class="courses-section">
            <h3 class="section-title">Meus Cursos</h3>
            
            <?php if (empty($cursos_com_conteudo)): ?>
                <div class="empty-state">
                    <i class="fas fa-graduation-cap" class="empty-icon"></i>
                    <h4>Nenhum curso disponível</h4>
                    <p>Entre em contato com seu revendedor para ter acesso aos cursos.</p>
                </div>
            <?php else: ?>
                <div class="courses-grid">
                    <?php foreach ($cursos_com_conteudo as $curso): ?>
                        <?php $curso_progresso = $progresso[$curso['id']] ?? ['total' => 0, 'assistidas' => 0, 'percentual' => 0]; ?>
                        <div class="course-card">
                            <div class="course-header">
                                <div class="course-icon">
                                    <i class="fas fa-play-circle"></i>
                                </div>
                                <div class="course-info">
                                    <h4><?= htmlspecialchars($curso['titulo']) ?></h4>
                                    <div class="course-meta">
                                        <?= count($curso['modulos']) ?> módulo(s) • 
                                        <?= $curso_progresso['total'] ?> aula(s)
                                    </div>
                                </div>
                            </div>
                            
                            <div class="course-description">
                                <?= htmlspecialchars($curso['descricao']) ?>
                            </div>
                            
                            <div class="course-progress">
                                <div class="progress-label">
                                    <span class="progress-text">Progresso</span>
                                    <span class="progress-percent"><?= $curso_progresso['percentual'] ?>%</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?= $curso_progresso['percentual'] ?>%"></div>
                                </div>
                            </div>
                            
                            <div class="course-actions">
                                <a href="curso.php?id=<?= $curso['id'] ?>" class="btn">
                                    <i class="fas fa-play"></i>
                                    Continuar
                                </a>
                                <button class="btn btn-secondary" onclick="verConteudo(<?= $curso['id'] ?>)">
                                    <i class="fas fa-list"></i>
                                    Ver Conteúdo
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function verConteudo(cursoId) {
            // Implementar modal com lista de módulos e aulas
            alert('Funcionalidade de visualizar conteúdo será implementada em breve!');
        }
    </script>
</body>
</html>
