<?php
require_once 'config/init.php';

// Verificar se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Forçar UTF-8 para evitar caracteres quebrados (P├¡lulas etc.)
header('Content-Type: text/html; charset=utf-8');
try {
    if (isset($pdo)) {
        $pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
    }
} catch (Throwable $e) {
    // se falhar, seguimos com o padrão sem interromper a página
}

$user = [
    'name' => $_SESSION['user_name'] ?? 'Aluno',
    'email' => $_SESSION['user_email'] ?? '',
    'role' => $_SESSION['user_role'] ?? 'aluno'
];

// Carregar vitrines e produtos diretamente do banco (status published)
$vitrines = [];
$produtos_por_vitrine = [];

try {
    // Vitrines publicadas
    $stmtV = $pdo->query("SELECT id,
                                   COALESCE(name, nome) AS name,
                                   status,
                                   COALESCE(position, ordem, 9999) AS position,
                                   updated_at, created_at
                           FROM vitrines
                           WHERE status = 'published'
                           ORDER BY position, COALESCE(updated_at, created_at) DESC");
    $vitrines = $stmtV->fetchAll(PDO::FETCH_ASSOC) ?: [];

    // Para cada vitrine, buscar seus produtos publicados com configurações
    $stmtP = $pdo->prepare("SELECT vp.*, COALESCE(v.name, v.nome) AS vitrine_nome, vp.miniatura_url, vp.cor_destaque, vp.configuracoes_exibicao, vp.certificado_ativo
                             FROM vitrine_produtos vp
                             LEFT JOIN vitrines v ON vp.vitrine_id = v.id
                             WHERE vp.vitrine_id = :vitrine_id AND v.status = 'published' AND vp.status = 'published'
                             ORDER BY COALESCE(vp.position, vp.ordem, 9999), COALESCE(vp.updated_at, vp.created_at) DESC");

    foreach ($vitrines as $v) {
        $stmtP->execute([':vitrine_id' => $v['id']]);
        $produtos_por_vitrine[$v['name']] = $stmtP->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
} catch (Throwable $e) {
    error_log('Erro ao carregar vitrines/produtos: ' . $e->getMessage());
}

// Função para processar configurações de exibição
function processarConfiguracoesExibicao($configuracoes_json) {
    if (empty($configuracoes_json)) {
        return [
            'ocultar_barra_secoes' => false,
            'exibir_progresso' => false,
            'exibir_indices' => false,
            'exibir_lista_modulos_reduzida' => false,
            'marcar_visto_ativar' => false,
            'marcar_visto_ocultar_progresso' => false,
            'tempo_para_progresso' => 30,
            'navegacao_tipo' => 'padrao',
            'navegacao_miniatura' => false,
            'navegacao_formato' => 'horizontal',
            'navegacao_automatico' => false,
            'navegacao_exibir_titulo' => false,
            'proximo_produto_texto' => '',
            'proximo_produto_id' => '',
            'alias_conteudos_plural' => 'aulas',
            'alias_conteudos_singular' => 'aula',
            'modo_teatro_padrao' => false,
            'video_em_destaque' => false,
        ];
    }
    
    $configuracoes = json_decode($configuracoes_json, true);
    return array_merge([
        'ocultar_barra_secoes' => false,
        'exibir_progresso' => false,
        'exibir_indices' => false,
        'exibir_lista_modulos_reduzida' => false,
        'marcar_visto_ativar' => false,
        'marcar_visto_ocultar_progresso' => false,
        'tempo_para_progresso' => 30,
        'navegacao_tipo' => 'padrao',
        'navegacao_miniatura' => false,
        'navegacao_formato' => 'horizontal',
        'navegacao_automatico' => false,
        'navegacao_exibir_titulo' => false,
        'proximo_produto_texto' => '',
        'proximo_produto_id' => '',
        'alias_conteudos_plural' => 'aulas',
        'alias_conteudos_singular' => 'aula',
        'modo_teatro_padrao' => false,
        'video_em_destaque' => false,
    ], $configuracoes ?: []);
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

        .logo-badge {
            background: #3b82f6;
            color: #fff;
            padding: 0.25rem 0.5rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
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
            padding: 0.5rem 0;
        }

        .nav-item:hover {
            color: white;
        }

        .nav-item.active {
            color: #60a5fa;
            border-bottom: 2px solid #60a5fa;
        }

        /* Header Actions */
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
            transition: color 0.2s;
            font-size: 1.125rem;
        }

        .icon-btn:hover {
            color: white;
        }

        .user-btn {
            background: #1a1a1a;
            border: 1px solid #333;
            color: #fff;
            padding: 0.5rem 0.75rem;
            border-radius: 999px;
            display: flex;
            gap: 0.5rem;
            align-items: center;
            cursor: pointer;
        }

        .user-menu {
            position: absolute;
            right: 0;
            top: 100%;
            background: #1a1a1a;
            border: 1px solid #333;
            border-radius: 0.5rem;
            min-width: 280px;
            display: none;
            box-shadow: 0 10px 25px rgba(0,0,0,.3);
            z-index: 1000;
        }

        .user-menu.active {
            display: block;
        }

        .user-menu a {
            display: block;
            padding: 1rem 1.25rem;
            color: #fff;
            text-decoration: none;
            border-bottom: 1px solid #2a2a2a;
        }

        .user-menu a:hover {
            background: #2a2a2a;
        }

        .user-menu a:last-child {
            border-bottom: none;
        }

        /* Main Content */
        .main-content {
            width: 100%;
            padding: 2rem 0;
        }

        /* Section */
        .section {
            margin-bottom: 3rem;
            padding: 0 2rem;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1.5rem;
        }

        /* Cards Container */
        .cards-container {
            display: flex;
            gap: 1rem;
            overflow-x: auto;
            padding-bottom: 1rem;
            scrollbar-width: thin;
            scrollbar-color: #374151 #1a1a1a;
            padding-left: 2rem;
            padding-right: 2rem;
        }

        .cards-container::-webkit-scrollbar {
            height: 8px;
        }

        .cards-container::-webkit-scrollbar-track {
            background: #1a1a1a;
            border-radius: 4px;
        }

        .cards-container::-webkit-scrollbar-thumb {
            background: #374151;
            border-radius: 4px;
        }

        .cards-container::-webkit-scrollbar-thumb:hover {
            background: #4b5563;
        }

        /* Course Card */
        .course-card {
            background: #1a1a1a;
            border: 1px solid #374151;
            border-radius: 0.75rem;
            overflow: hidden;
            width: 275px;
            height: 413px;
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
            flex-shrink: 0;
            position: relative;
        }

        .course-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        /* Banner de Inscrições Abertas */
        .course-card .registration-banner {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            background: #dc2626;
            color: white;
            padding: 0.25rem 0.5rem;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            text-align: center;
            z-index: 10;
        }

        .card-image {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #dc2626, #ef4444);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .card-image.purple {
            background: linear-gradient(135deg, #7c3aed, #a855f7);
        }

        .card-image.dark {
            background: linear-gradient(135deg, #374151, #4b5563);
        }

        .card-image.light {
            background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        }

        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 1;
        }

        .card-image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .card-image.light .card-image-placeholder {
            color: rgba(0, 0, 0, 0.6);
        }

        .card-badge {
            position: absolute;
            top: 0.75rem;
            left: 0.75rem;
            background: #10b981;
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.25rem;
            z-index: 5;
        }

        .card-info-icon {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            width: 24px;
            height: 24px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.75rem;
            font-weight: bold;
            z-index: 5;
        }

        .card-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 1rem;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
            z-index: 5;
        }

        .fav-btn {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            background: rgba(0,0,0,.5);
            border: 1px solid #374151;
            color: #cbd5e1;
            padding: .35rem .45rem;
            border-radius: .5rem;
            cursor: pointer;
            transition: all .2s;
        }
        .fav-btn:hover { color: #fff; border-color: #60a5fa; }
        .fav-btn.active { background: #10b981; border-color: #10b981; color: #fff; }

        .card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.5rem;
            line-height: 1.2;
            text-transform: uppercase;
        }

        .card-subtitle {
            font-size: 0.875rem;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.4;
        }

        /* Registration Badge */
        .registration-badge {
            background: #dc2626;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 1rem;
            display: inline-block;
        }

        /* Pagination Dots */
        .pagination-dots {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #374151;
            cursor: pointer;
            transition: background 0.2s;
        }

        .dot.active {
            background: #60a5fa;
        }

        /* No Content Message */
        .no-content {
            text-align: center;
            padding: 3rem;
            color: #888;
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            margin: 2rem 0;
        }
        
        .no-content p {
            margin: 0.5rem 0;
            font-size: 1.1rem;
        }

        /* Configurações de Exibição */
        .course-card.teatro-mode {
            transform: scale(1.02);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
        }
        
        .course-card.teatro-mode .card-image {
            border-radius: 0.5rem;
            overflow: hidden;
        }
        
        .progress-info {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .indices-info {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .certificado-info {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        .auto-navigation {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .nav-buttons button:hover {
            background: rgba(0,0,0,0.9) !important;
            transform: scale(1.1);
        }
        
        /* Estilo para lista reduzida */
        .course-card[style*="border-left"] {
            position: relative;
        }
        
        .course-card[style*="border-left"]::before {
            content: '';
            position: absolute;
            left: -3px;
            top: 0;
            bottom: 0;
            width: 3px;
            background: linear-gradient(to bottom, #60a5fa, #3b82f6);
            border-radius: 0 2px 2px 0;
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

            .course-card {
                width: 240px;
                height: 360px;
            }

            .card-image {
                height: 100%;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="main-content">

                <?php 
        // Exibir vitrines + seção Favoritos
        // Carregar lista de IDs favoritos do usuário
        $favList = [];
        try {
            $userId = $_SESSION['user_id'] ?? null;
            if ($userId) {
                $favIds = $pdo->prepare("SELECT produto_id FROM user_favorites WHERE user_id = :u");
                $favIds->execute([':u' => $userId]);
                $favList = array_map('intval', array_column($favIds->fetchAll(PDO::FETCH_ASSOC), 'produto_id'));
            }
        } catch (Throwable $e) {}
        // Seção Favoritos
        try {
            if (!empty($favList)) {
                    $in = implode(',', array_map('intval', $favList));
                    $favStmt = $pdo->query("SELECT vp.*, COALESCE(v.name, v.nome) AS vitrine_nome, vp.miniatura_url
                                              FROM vitrine_produtos vp LEFT JOIN vitrines v ON v.id = vp.vitrine_id
                                              WHERE vp.id IN ($in) AND vp.status='published' AND v.status='published'");
                    $favoritos = $favStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
            } else { $favoritos = []; }
        } catch (Throwable $e) { $favoritos = []; }

        if (!empty($favoritos)) {
        ?>
        <section class="section">
            <h2 class="section-title">Favoritos</h2>
            <div class="cards-container">
                <?php foreach ($favoritos as $produto): ?>
                    <div class="course-card" onclick="window.location.href='produto.php?id=<?= (int)$produto['id'] ?>'">
                        <div class="card-image">
                            <?php if (!empty($produto['miniatura_url'])): ?>
                                <img src="<?= htmlspecialchars($produto['miniatura_url']) ?>?v=<?= time() ?>" alt="<?= htmlspecialchars($produto['produto_nome']) ?>">
                <?php else: ?>
                                <div class="card-image-placeholder"><i class="fas fa-graduation-cap"></i></div>
                                <?php endif; ?>
                            </div>
                            <div class="card-content">
                                <h3 class="card-title"><?= htmlspecialchars($produto['produto_nome']) ?></h3>
                                <p class="card-subtitle"><?= htmlspecialchars($produto['vitrine_nome']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
            </div>
        </section>
        <?php }

        // Exibir todas as vitrines dinamicamente a partir do banco
        foreach ($vitrines as $vitrine): 
            $produtos_vitrine = $produtos_por_vitrine[$vitrine['name']] ?? [];
        ?>
        <section class="section">
            <h2 class="section-title"><?= htmlspecialchars($vitrine['name']) ?></h2>
            <div class="cards-container">
                <?php if (empty($produtos_vitrine)): ?>
                    <div style="color:#9ca3af">Nenhum produto publicado nesta vitrine ainda.</div>
                <?php else: ?>
                    <?php 
                    $card_colors = ['dark', 'light', 'dark', 'light', 'dark', 'light', 'dark'];
                    $card_index = 0;
                    foreach ($produtos_vitrine as $produto): 
                        $color_class = $card_colors[$card_index % count($card_colors)];
                        $card_index++;
                        
                        // Processar configurações de exibição
                        $config = processarConfiguracoesExibicao($produto['configuracoes_exibicao'] ?? '');
                        
                        // Aplicar cor de destaque se definida
                        $card_style = '';
                        if (!empty($produto['cor_destaque'])) {
                            $card_style = 'style="border-color: ' . htmlspecialchars($produto['cor_destaque']) . ';"';
                        }
                        
                        // Determinar se deve mostrar banner de inscrições
                        $show_banner = !$config['ocultar_barra_secoes']; // Usando ocultar_barra_secoes como exemplo
                    ?>
                        <div class="course-card" onclick="window.location.href='produto.php?id=<?= (int)$produto['id'] ?>'" <?= $card_style ?> data-produto-id="<?= $produto['id'] ?>" data-config='<?= htmlspecialchars(json_encode($config)) ?>' data-certificado-ativo="<?= $produto['certificado_ativo'] ? 'true' : 'false' ?>">
                            <?php if ($show_banner): ?>
                            <div class="registration-banner">INSCRIÇÕES ABERTAS</div>
                            <?php endif; ?>
                            <div class="card-image <?= $produto['miniatura_url'] ? '' : $color_class ?>">
                                <div class="card-badge">
                                    <i class="fas fa-play"></i>
                                </div>
                                <?php if ($produto['miniatura_url']): ?>
                                    <img src="<?= htmlspecialchars($produto['miniatura_url']) ?>?v=<?= time() ?>" alt="<?= htmlspecialchars($produto['produto_nome']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <div class="card-image-placeholder">
                                        <i class="fas fa-graduation-cap"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-content">
                                <h3 class="card-title"><?= htmlspecialchars($produto['produto_nome']) ?></h3>
                                <p class="card-subtitle"><?= htmlspecialchars($produto['vitrine_nome']) ?></p>
                                
                                <?php if ($config['exibir_progresso']): ?>
                                    <div class="progress-info" style="margin-top: 0.5rem; font-size: 0.75rem; color: rgba(255,255,255,0.7);">
                                        <i class="fas fa-chart-line"></i> Progresso disponível
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($config['exibir_indices']): ?>
                                    <div class="indices-info" style="margin-top: 0.25rem; font-size: 0.7rem; color: rgba(255,255,255,0.6);">
                                        <i class="fas fa-list-ol"></i> Índices numerados
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($produto['certificado_ativo']): ?>
                                    <div class="certificado-info" style="margin-top: 0.5rem; font-size: 0.75rem; color: #fbbf24; display: flex; align-items: center; gap: 0.25rem;">
                                        <i class="fas fa-certificate"></i> Certificado disponível
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($config['navegacao_automatico']): ?>
                                <div class="auto-navigation" style="position: absolute; bottom: 0.5rem; right: 0.5rem; background: rgba(0,0,0,0.7); padding: 0.25rem; border-radius: 0.25rem; font-size: 0.6rem;">
                                    <i class="fas fa-forward"></i> Auto
                            </div>
                            <?php endif; ?>

                            <?php $isFav = in_array((int)$produto['id'], $favList ?? []); ?>
                            <button class="fav-btn<?= $isFav ? ' active' : '' ?>" title="<?= $isFav ? 'Remover dos favoritos' : 'Adicionar aos favoritos' ?>" data-id="<?= (int)$produto['id'] ?>" onclick="event.stopPropagation();">
                                <i class="fas fa-heart"></i>
                            </button>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
        <?php endforeach; ?>
    </main>

    <script>
        // Funcionalidade do menu do usuário
        const userBtn = document.getElementById('userBtn');
        const userMenu = document.getElementById('userMenu');
        
        if (userBtn && userMenu) {
            userBtn.addEventListener('click', () => {
                userMenu.classList.toggle('active');
            });
            
            document.addEventListener('click', e => {
                if (!e.target.closest('.user-dropdown')) {
                    userMenu.classList.remove('active');
                }
            });
        }

        // Funcionalidade dos cards com configurações aplicadas
        document.querySelectorAll('.course-card').forEach(card => {
            const config = JSON.parse(card.dataset.config || '{}');
            const produtoId = card.dataset.produtoId;
            
            // Aplicar configurações visuais
            if (config.exibir_lista_modulos_reduzida) {
                card.style.borderLeft = '3px solid #60a5fa';
            }
            
            if (config.modo_teatro_padrao) {
                card.classList.add('teatro-mode');
            }
            
            if (config.video_em_destaque) {
                const badge = card.querySelector('.card-badge');
                if (badge) {
                    badge.innerHTML = '<i class="fas fa-video"></i>';
                    badge.style.background = '#dc2626';
                }
            }
            
            // Adicionar navegação anterior/próximo se configurado
            if (config.navegacao_tipo === 'avancado') {
                const navButtons = document.createElement('div');
                navButtons.className = 'nav-buttons';
                navButtons.style.cssText = `
                    position: absolute;
                    bottom: 0.5rem;
                    left: 0.5rem;
                    display: flex;
                    gap: 0.25rem;
                    opacity: 0;
                    transition: opacity 0.2s;
                `;
                
                const prevBtn = document.createElement('button');
                prevBtn.innerHTML = '<i class="fas fa-chevron-left"></i>';
                prevBtn.style.cssText = `
                    background: rgba(0,0,0,0.7);
                    border: none;
                    color: white;
                    padding: 0.25rem;
                    border-radius: 0.25rem;
                    cursor: pointer;
                    font-size: 0.6rem;
                `;
                
                const nextBtn = document.createElement('button');
                nextBtn.innerHTML = '<i class="fas fa-chevron-right"></i>';
                nextBtn.style.cssText = prevBtn.style.cssText;
                
                navButtons.appendChild(prevBtn);
                navButtons.appendChild(nextBtn);
                card.appendChild(navButtons);
                
                // Mostrar botões no hover
                card.addEventListener('mouseenter', () => {
                    navButtons.style.opacity = '1';
                });
                
                card.addEventListener('mouseleave', () => {
                    navButtons.style.opacity = '0';
                });
            }
            
            card.addEventListener('click', () => {
                console.log('Card clicado:', card.querySelector('.card-title').textContent);
                console.log('Configurações aplicadas:', config);
                
                // Verificar se tem certificado ativo
                const certificadoAtivo = card.dataset.certificadoAtivo === 'true';
                if (certificadoAtivo) {
                    console.log('🎓 Este produto oferece certificado!');
                }
                
                // Aplicar alias dos conteúdos se definido
                if (config.alias_conteudos_plural && config.alias_conteudos_plural !== 'aulas') {
                    console.log('Usando alias plural:', config.alias_conteudos_plural);
                }
                
                // Aqui você pode adicionar a lógica para abrir o curso
            });
        });

        // Toggle favorito direto do card
        document.querySelectorAll('.fav-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const id = btn.getAttribute('data-id');
                fetch('/favoritos/toggle', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ produto_id: parseInt(id,10) })
                })
                .then(r => r.json())
                .then(res => {
                    if (res.success) {
                        btn.classList.toggle('active', !!res.favorited);
                        btn.title = res.favorited ? 'Remover dos favoritos' : 'Adicionar aos favoritos';
                    } else {
                        alert(res.message || 'Erro ao atualizar favorito');
                    }
                })
                .catch(() => alert('Erro de rede'));
            });
        });

        // Funcionalidade dos dots de paginação
        document.querySelectorAll('.dot').forEach((dot, index) => {
            dot.addEventListener('click', () => {
                document.querySelectorAll('.dot').forEach(d => d.classList.remove('active'));
                dot.classList.add('active');
                console.log('Página selecionada:', index + 1);
            });
        });
    </script>
</body>
</html>

