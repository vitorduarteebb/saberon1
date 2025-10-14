<?php
// Verificar se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$userId = $_SESSION['user_id'];
// Papel do usuário
$role = $_SESSION['user_role'] ?? 'aluno';

// Buscar notificações do usuário
$notificacoes = [];
try {
    // Simular notificações (você pode criar uma tabela de notificações real)
    $notificacoes = [
        [
            'id' => 1,
            'titulo' => 'Novo curso disponível',
            'mensagem' => 'O curso "Técnicas de Vendas" está agora disponível para você.',
            'data' => '2025-01-15 10:30:00',
            'tipo' => 'curso',
            'lida' => false
        ],
        [
            'id' => 2,
            'titulo' => 'Certificado emitido',
            'mensagem' => 'Seu certificado do curso "Marketing Digital" foi emitido com sucesso.',
            'data' => '2025-01-14 15:45:00',
            'tipo' => 'certificado',
            'lida' => true
        ]
    ];
} catch (PDOException $e) {
    error_log("Erro ao buscar notificações: " . $e->getMessage());
}
?>

<header class="header">
    <div class="header-content">
        <?php $pageName = basename($_SERVER['PHP_SELF']); $alunoPagesSet = ['area-aluno.php','suporte.php','perguntas-frequentes.php','tour-plataforma.php','login-vitrine.php']; $adminPages = ['dashboard.php','vitrines.php','usuarios.php','usuario-detalhes.php','produto-detalhes.php','entregas.php','tags.php','banners.php','exportacoes.php','configuracoes.php','nova-aula.php','editar-aula.php','editar-prova.php','editar-certificado.php','relatorios-home.php','relatorios-certificados.php','relatorios-bounces.php','relatorios-ranking.php']; $revendaPages = ['area-revenda.php','alunos-revenda.php']; $currentArea = (in_array($pageName,$revendaPages) ? 'revenda' : (in_array($pageName,$alunoPagesSet) ? 'aluno' : 'admin')); $homeHref = ($currentArea==='revenda' ? 'area-revenda.php' : ($currentArea==='aluno' ? 'area-aluno.php' : 'dashboard.php')); $isRevendaContext = ($currentArea==='revenda'); ?>
        <div class="logo-section">
            <?php $logoRelPath = 'public/LOGO SABER ON - AZUL.png'; $logoExists = file_exists(__DIR__ . '/../' . $logoRelPath) || file_exists($logoRelPath); ?>
            <a href="<?= $homeHref ?>" class="logo-link" style="display:flex;align-items:center;gap:.5rem;text-decoration:none;">
                <?php if ($logoExists): ?>
                    <img src="<?= $logoRelPath ?>" alt="Saber ON" class="logo-img">
                <?php else: ?>
                    <span class="logo">Saber</span>
                    <span class="logo-badge">ON</span>
                <?php endif; ?>
            </a>
        </div>
        
        <nav class="nav">
            <?php if ($currentArea === 'aluno'): ?>
                <a href="area-aluno.php" class="nav-item <?= $pageName === 'area-aluno.php' ? 'active' : '' ?>">Início</a>
                <a href="tour-plataforma.php" class="nav-item <?= $pageName === 'tour-plataforma.php' ? 'active' : '' ?>">Tour pela Plataforma</a>
                <a href="perguntas-frequentes.php" class="nav-item <?= $pageName === 'perguntas-frequentes.php' ? 'active' : '' ?>">Perguntas Frequentes</a>
                <a href="suporte.php" class="nav-item <?= $pageName === 'suporte.php' ? 'active' : '' ?>">Suporte</a>
            <?php elseif ($currentArea === 'revenda'): ?>
                <a href="area-revenda.php" class="nav-item <?= $pageName === 'area-revenda.php' ? 'active' : '' ?>">Dashboard</a>
                <a href="alunos-revenda.php" class="nav-item <?= $pageName === 'alunos-revenda.php' ? 'active' : '' ?>">Alunos</a>
            <?php else: ?>
                <a href="dashboard.php" class="nav-item <?= $pageName === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
                <a href="vitrines.php" class="nav-item <?= $pageName === 'vitrines.php' ? 'active' : '' ?>">Vitrines</a>
                <a href="usuarios.php" class="nav-item <?= $pageName === 'usuarios.php' ? 'active' : '' ?>">Usuários</a>
                <a href="vendas.php" class="nav-item <?= $pageName === 'vendas.php' ? 'active' : '' ?>">Vendas</a>
                <a href="atendimento.php" class="nav-item <?= $pageName === 'atendimento.php' ? 'active' : '' ?>">Atendimento</a>
            <?php endif; ?>
        </nav>
        
        <div class="header-actions">
            <button class="icon-btn" onclick="openSearchModal()" title="Buscar">
                <i class="fas fa-search"></i>
            </button>
            <button class="icon-btn" onclick="openNotificationsModal()" title="Notificações">
                <i class="fas fa-bell"></i>
            </button>
            <?php if (($role === 'admin') && !$isRevendaContext && $currentArea !== 'aluno'): ?>
            <button class="icon-btn" onclick="openSettingsModal()" title="Configurações">
                <i class="fas fa-cog"></i>
            </button>
            <?php endif; ?>
            <div class="user-dropdown" style="position: relative;">
                <button id="userBtn" class="user-btn">
                    <i class="fas fa-user"></i>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <?php
                    $role = $_SESSION['user_role'] ?? 'aluno';
                    $page  = basename($_SERVER['PHP_SELF']);
                ?>
                <div id="userMenu" class="user-menu">
                    <?php if ($role === 'admin' && !$isRevendaContext && $currentArea !== 'aluno'): ?>
                        <a href="dashboard.php">Área Administrativa</a>
                        <a href="area-aluno.php">Área do aluno</a>
                        <a href="area-revenda.php">Área de revenda</a>
                        <a href="usuario-detalhes.php?id=<?= (int)($_SESSION['user_id'] ?? 0) ?>">Meu Perfil</a>
                        <a href="configuracoes.php">Configurações</a>
                        <a href="logout.php">Sair</a>
                    <?php else: /* revendedor ou qualquer usuário no contexto de revenda (exceto admin) */ ?>
                        <a href="area-aluno.php">Área do aluno</a>
                        <a href="usuario-detalhes.php?id=<?= (int)($_SESSION['user_id'] ?? 0) ?>">Meu Perfil</a>
                        <a href="logout.php">Sair</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Search Modal -->
<div id="searchModal" class="search-modal">
    <div class="search-overlay" onclick="closeSearchModal()"></div>
    <div class="search-container">
        <button class="search-close" onclick="closeSearchModal()">
            <i class="fas fa-times"></i>
        </button>
        <div class="search-bar-container">
            <input type="text" id="searchInput" class="search-input" placeholder="Buscar" autofocus>
            <button class="search-btn" onclick="performSearch()">
                <i class="fas fa-search"></i>
            </button>
        </div>
        <div class="search-results" id="searchResults">
            <!-- Resultados da busca aparecerão aqui -->
        </div>
    </div>
</div>

<!-- Notifications Modal -->
<div id="notificationsModal" class="notifications-modal">
    <div class="notifications-overlay" onclick="closeNotificationsModal()"></div>
    <div class="notifications-container">
        <button class="notifications-close" onclick="closeNotificationsModal()">
            <i class="fas fa-times"></i>
        </button>
        <div class="notifications-header">
            <h2 class="notifications-title">Notificações</h2>
        </div>
        <div class="notifications-content">
            <?php if (empty($notificacoes)): ?>
                <div class="no-notifications">
                    <div class="no-notifications-icon">
                        <i class="fas fa-bell-slash"></i>
                    </div>
                    <div class="no-notifications-text">Sem notificações</div>
                </div>
            <?php else: ?>
                <div class="notifications-list">
                    <?php foreach ($notificacoes as $notificacao): ?>
                        <div class="notification-item <?= $notificacao['lida'] ? 'read' : 'unread' ?>" onclick="markAsRead(<?= $notificacao['id'] ?>)">
                            <div class="notification-icon">
                                <?php if ($notificacao['tipo'] === 'curso'): ?>
                                    <i class="fas fa-graduation-cap"></i>
                                <?php elseif ($notificacao['tipo'] === 'certificado'): ?>
                                    <i class="fas fa-certificate"></i>
                                <?php else: ?>
                                    <i class="fas fa-bell"></i>
                                <?php endif; ?>
                            </div>
                            <div class="notification-content">
                                <div class="notification-title"><?= htmlspecialchars($notificacao['titulo']) ?></div>
                                <div class="notification-message"><?= htmlspecialchars($notificacao['mensagem']) ?></div>
                                <div class="notification-date"><?= date('d/m/Y H:i', strtotime($notificacao['data'])) ?></div>
                            </div>
                            <?php if (!$notificacao['lida']): ?>
                                <div class="notification-dot"></div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Settings Modal -->
<div id="settingsModal" class="settings-modal">
    <div class="settings-overlay" onclick="closeSettingsModal()"></div>
    <div class="settings-container">
        <button class="settings-close" onclick="closeSettingsModal()">
            <i class="fas fa-times"></i>
        </button>
        <div class="settings-header">
            <h2 class="settings-title">Configurações Rápidas</h2>
        </div>
        <div class="settings-content">
            <div class="settings-section">
                <div class="settings-section-title">
                    <i class="fas fa-user-cog"></i>
                    Conta
                </div>
                <div class="settings-actions">
                    <a href="usuario-detalhes.php?id=<?= (int)($_SESSION['user_id'] ?? 0) ?>" class="settings-action">
                        <i class="fas fa-user"></i>
                        <span>Meu Perfil</span>
                    </a>
                    <a href="configuracoes.php" class="settings-action">
                        <i class="fas fa-cog"></i>
                        <span>Configurações do Sistema</span>
                    </a>
                </div>
            </div>
            
            <div class="settings-section">
                <div class="settings-section-title">
                    <i class="fas fa-chart-bar"></i>
                    Relatórios
                </div>
                <div class="settings-actions">
                    <a href="relatorios.php" class="settings-action">
                        <i class="fas fa-chart-line"></i>
                        <span>Ver Relatórios</span>
                    </a>
                    <a href="usuarios.php" class="settings-action">
                        <i class="fas fa-users"></i>
                        <span>Gerenciar Usuários</span>
                    </a>
                </div>
            </div>
            
            <div class="settings-section">
                <div class="settings-section-title">
                    <i class="fas fa-store"></i>
                    Conteúdo
                </div>
                <div class="settings-actions">
                    <a href="vitrines.php" class="settings-action">
                        <i class="fas fa-store"></i>
                        <span>Gerenciar Vitrines</span>
                    </a>
                    <a href="tags.php" class="settings-action">
                        <i class="fas fa-tags"></i>
                        <span>Gerenciar Tags</span>
                    </a>
                </div>
            </div>
            
            <div class="settings-section">
                <div class="settings-section-title">
                    <i class="fas fa-sign-out-alt"></i>
                    Sessão
                </div>
                <div class="settings-actions">
                    <a href="logout.php" class="settings-action settings-logout">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Sair do Sistema</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Header Styles */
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

.logo-img {
    height: 35px;
    width: auto;
    display: block;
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
    transition: all 0.2s;
}

.user-btn:hover {
    background: #374151;
}

.user-menu {
    position: absolute;
    top: 100%;
    right: 0;
    background: #1a1a1a;
    border: 1px solid #374151;
    border-radius: 0.5rem;
    padding: 0.5rem 0;
    min-width: 200px;
    display: none;
    z-index: 1000;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
    margin-top: 0.5rem;
}

.user-menu.active {
    display: block;
}

.user-menu a {
    display: block;
    padding: 0.75rem 1rem;
    color: #e5e7eb;
    text-decoration: none;
    transition: background-color 0.2s;
    font-size: 0.875rem;
}

.user-menu a:hover {
    background: #374151;
    color: white;
}

.toggle-switch {
    background: #374151;
    border: 1px solid #4b5563;
    border-radius: 999px;
    width: 44px;
    height: 24px;
    position: relative;
    cursor: pointer;
    transition: background-color 0.2s;
}

.toggle-switch.active {
    background: #3b82f6;
}

.toggle-handle {
    position: absolute;
    top: 2px;
    left: 2px;
    width: 20px;
    height: 20px;
    background: white;
    border-radius: 50%;
    transition: transform 0.2s;
}

.toggle-switch.active .toggle-handle {
    transform: translateX(20px);
}

/* Search Modal */
.search-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 10000;
    display: none;
}

.search-modal.active {
    display: flex;
    align-items: center;
    justify-content: center;
}

.search-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(5px);
}

.search-container {
    position: relative;
    width: 90%;
    max-width: 600px;
    background: #1a1a1a;
    border-radius: 1rem;
    padding: 2rem;
    border: 1px solid #374151;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
}

.search-close {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: #374151;
    border: none;
    color: #60a5fa;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.125rem;
    transition: all 0.2s;
}

.search-close:hover {
    background: #4b5563;
    color: white;
}

.search-bar-container {
    display: flex;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
}

.search-input {
    flex: 1;
    background: #374151;
    border: 1px solid #4b5563;
    border-radius: 0.75rem;
    padding: 1rem 1.25rem;
    color: white;
    font-size: 1rem;
    transition: border-color 0.2s;
}

.search-input:focus {
    outline: none;
    border-color: #60a5fa;
}

.search-input::placeholder {
    color: #9ca3af;
}

.search-btn {
    background: #60a5fa;
    border: none;
    color: white;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.125rem;
    transition: background-color 0.2s;
}

.search-btn:hover {
    background: #3b82f6;
}

.search-results {
    max-height: 400px;
    overflow-y: auto;
}

.search-result-item {
    padding: 1rem;
    border-bottom: 1px solid #374151;
    cursor: pointer;
    transition: background-color 0.2s;
}

.search-result-item:hover {
    background: #374151;
}

.search-result-item:last-child {
    border-bottom: none;
}

.search-result-title {
    font-size: 1rem;
    font-weight: 600;
    color: #e5e7eb;
    margin-bottom: 0.25rem;
}

.search-result-description {
    font-size: 0.875rem;
    color: #9ca3af;
}

.search-no-results {
    text-align: center;
    padding: 2rem;
    color: #9ca3af;
}

/* Notifications Modal */
.notifications-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 10000;
    display: none;
}

.notifications-modal.active {
    display: flex;
    align-items: center;
    justify-content: center;
}

.notifications-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(5px);
}

.notifications-container {
    position: relative;
    width: 90%;
    max-width: 500px;
    background: #1a1a1a;
    border-radius: 1rem;
    padding: 0;
    border: 1px solid #374151;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
    max-height: 80vh;
    overflow: hidden;
}

.notifications-close {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: #374151;
    border: none;
    color: #60a5fa;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.125rem;
    transition: all 0.2s;
    z-index: 10;
}

.notifications-close:hover {
    background: #4b5563;
    color: white;
}

.notifications-header {
    padding: 2rem 2rem 1rem 2rem;
    border-bottom: 1px solid #374151;
}

.notifications-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: #e5e7eb;
    margin: 0;
}

.notifications-content {
    max-height: 400px;
    overflow-y: auto;
}

.no-notifications {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 3rem 2rem;
    text-align: center;
}

.no-notifications-icon {
    font-size: 3rem;
    color: #9ca3af;
    margin-bottom: 1rem;
}

.no-notifications-text {
    font-size: 1.125rem;
    color: #9ca3af;
}

.notifications-list {
    padding: 0;
}

.notification-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1rem 2rem;
    border-bottom: 1px solid #374151;
    cursor: pointer;
    transition: background-color 0.2s;
    position: relative;
}

.notification-item:hover {
    background: #374151;
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-item.unread {
    background: rgba(59, 130, 246, 0.05);
}

.notification-icon {
    width: 40px;
    height: 40px;
    background: #374151;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #60a5fa;
    font-size: 1rem;
    flex-shrink: 0;
}

.notification-content {
    flex: 1;
}

.notification-title {
    font-size: 1rem;
    font-weight: 600;
    color: #e5e7eb;
    margin-bottom: 0.25rem;
}

.notification-message {
    font-size: 0.875rem;
    color: #9ca3af;
    margin-bottom: 0.5rem;
    line-height: 1.4;
}

.notification-date {
    font-size: 0.75rem;
    color: #6b7280;
}

.notification-dot {
    position: absolute;
    top: 1rem;
    right: 1rem;
    width: 8px;
    height: 8px;
    background: #60a5fa;
    border-radius: 50%;
}

/* Responsive */
@media (max-width: 768px) {
    .header { padding: 0.75rem 1rem; }
    .header-content { flex-direction: column; gap: .75rem; align-items: stretch; }

    .logo-img { height: 28px; }

    .nav { gap: 1rem; overflow-x: auto; -webkit-overflow-scrolling: touch; scrollbar-width: none; }
    .nav::-webkit-scrollbar { display: none; }

    .header-actions { justify-content: flex-end; }
    .icon-btn { padding: .4rem; font-size: 1rem; }
    .user-btn { padding: .4rem .6rem; }

    /* Padroniza espaçamentos do conteúdo nas páginas */
    main, .main, .main-content { padding: 1rem !important; max-width: 100% !important; }
}
</style>

<!-- Script do menu do usuário -->
<script>
// Funcionalidade do menu do usuário - Versão inline para garantir funcionamento
document.addEventListener('DOMContentLoaded', function() {
    console.log('Iniciando script do menu do usuário...');
    
    const userBtn = document.getElementById('userBtn');
    const userMenu = document.getElementById('userMenu');
    
    console.log('Elementos encontrados:', {
        userBtn: !!userBtn,
        userMenu: !!userMenu
    });
    
    if (userBtn && userMenu) {
        console.log('Configurando event listeners...');
        
        // Event listener para o botão do usuário
        userBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Botão do usuário clicado!');
            
            // Toggle da classe active
            if (userMenu.classList.contains('active')) {
                userMenu.classList.remove('active');
                console.log('Menu fechado');
            } else {
                userMenu.classList.add('active');
                console.log('Menu aberto');
            }
        });
        
        // Event listener para fechar ao clicar fora
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.user-dropdown')) {
                if (userMenu.classList.contains('active')) {
                    userMenu.classList.remove('active');
                    console.log('Menu fechado (clique fora)');
                }
            }
        });
        
        console.log('Menu do usuário configurado com sucesso!');
    } else {
        console.error('Erro: Elementos do menu não encontrados');
        console.log('userBtn:', userBtn);
        console.log('userMenu:', userMenu);
    }
});

// Funcionalidade do toggle switch
function toggleSwitch(element) {
    element.classList.toggle('active');
    console.log('Toggle switch:', element.classList.contains('active') ? 'ON' : 'OFF');
}

// Funcionalidade do modal de busca
function openSearchModal() {
    const modal = document.getElementById('searchModal');
    const input = document.getElementById('searchInput');
    
    modal.classList.add('active');
    input.focus();
    
    // Prevenir scroll do body
    document.body.style.overflow = 'hidden';
}

function closeSearchModal() {
    const modal = document.getElementById('searchModal');
    const input = document.getElementById('searchInput');
    const results = document.getElementById('searchResults');
    
    modal.classList.remove('active');
    input.value = '';
    results.innerHTML = '';
    
    // Restaurar scroll do body
    document.body.style.overflow = 'auto';
}

function performSearch() {
    const input = document.getElementById('searchInput');
    const query = input.value.trim();
    const results = document.getElementById('searchResults');
    
    if (!query) {
        results.innerHTML = '<div class="search-no-results">Digite algo para buscar</div>';
        return;
    }
    
    // Simular busca (você pode implementar busca real aqui)
    const mockResults = [
        {
            title: 'Curso de Vendas',
            description: 'Aprenda técnicas avançadas de vendas e negociação',
            type: 'Curso'
        },
        {
            title: 'Certificado de Conclusão',
            description: 'Certificado emitido para curso de vendas',
            type: 'Certificado'
        },
        {
            title: 'Suporte Técnico',
            description: 'Central de ajuda e suporte ao usuário',
            type: 'Suporte'
        }
    ];
    
    // Filtrar resultados baseado na query
    const filteredResults = mockResults.filter(item => 
        item.title.toLowerCase().includes(query.toLowerCase()) ||
        item.description.toLowerCase().includes(query.toLowerCase())
    );
    
    if (filteredResults.length === 0) {
        results.innerHTML = '<div class="search-no-results">Nenhum resultado encontrado</div>';
    } else {
        results.innerHTML = filteredResults.map(item => `
            <div class="search-result-item" onclick="selectSearchResult('${item.title}')">
                <div class="search-result-title">${item.title}</div>
                <div class="search-result-description">${item.description}</div>
            </div>
        `).join('');
    }
}

function selectSearchResult(title) {
    console.log('Resultado selecionado:', title);
    // Aqui você pode implementar a navegação para o resultado
    alert(`Navegando para: ${title}`);
    closeSearchModal();
}

// Funcionalidade do modal de notificações
function openNotificationsModal() {
    const modal = document.getElementById('notificationsModal');
    
    modal.classList.add('active');
    
    // Prevenir scroll do body
    document.body.style.overflow = 'hidden';
}

function closeNotificationsModal() {
    const modal = document.getElementById('notificationsModal');
    
    modal.classList.remove('active');
    
    // Restaurar scroll do body
    document.body.style.overflow = 'auto';
}

function markAsRead(notificationId) {
    console.log('Marcando notificação como lida:', notificationId);
    // Aqui você pode implementar a lógica para marcar como lida
    // Por exemplo, fazer uma requisição AJAX para o servidor
    
    // Simular marcação como lida (remover visualmente)
    const notificationItem = document.querySelector(`[onclick="markAsRead(${notificationId})"]`);
    if (notificationItem) {
        notificationItem.classList.remove('unread');
        notificationItem.classList.add('read');
        
        // Remover o dot de não lida
        const dot = notificationItem.querySelector('.notification-dot');
        if (dot) {
            dot.remove();
        }
    }
}

// Event listeners para os modais
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeSearchModal();
        closeNotificationsModal();
    }
});

try {
    var _si = document.getElementById('searchInput');
    if (_si) {
        _si.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') { performSearch(); }
        });
        _si.addEventListener('input', function(e) {
            const query = e.target.value.trim();
            if (query.length >= 2) { performSearch(); }
            else if (query.length === 0) { var r = document.getElementById('searchResults'); if (r) r.innerHTML = ''; }
        });
    }
} catch (e) { console && console.warn && console.warn('searchInput bind error', e); }

// Busca em tempo real (opcional)
// (moved into guarded block above)

// Funcionalidade do modal de configurações
function openSettingsModal() {
    const modal = document.getElementById('settingsModal');
    
    modal.classList.add('active');
    
    // Prevenir scroll do body
    document.body.style.overflow = 'hidden';
}

function closeSettingsModal() {
    const modal = document.getElementById('settingsModal');
    
    modal.classList.remove('active');
    
    // Restaurar scroll do body
    document.body.style.overflow = 'auto';
}

// Atualizar event listener para incluir o modal de configurações
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeSearchModal();
        closeNotificationsModal();
        closeSettingsModal();
    }
});
</script>

<style>
/* Settings Modal */
.settings-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 10000;
    display: none;
}

.settings-modal.active {
    display: flex;
    align-items: center;
    justify-content: center;
}

.settings-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(5px);
}

.settings-container {
    position: relative;
    width: 90%;
    max-width: 500px;
    background: #1a1a1a;
    border-radius: 1rem;
    padding: 0;
    border: 1px solid #374151;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
    max-height: 80vh;
    overflow: hidden;
}

.settings-close {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: #374151;
    border: none;
    color: #60a5fa;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.125rem;
    transition: all 0.2s;
    z-index: 10;
}

.settings-close:hover {
    background: #4b5563;
    color: white;
}

.settings-header {
    padding: 2rem 2rem 1rem 2rem;
    border-bottom: 1px solid #374151;
}

.settings-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: #e5e7eb;
    margin: 0;
}

.settings-content {
    max-height: 400px;
    overflow-y: auto;
    padding: 1rem 0;
}

.settings-section {
    margin-bottom: 1.5rem;
}

.settings-section:last-child {
    margin-bottom: 0;
}

.settings-section-title {
    font-size: 1rem;
    font-weight: 600;
    color: #e5e7eb;
    margin-bottom: 0.75rem;
    padding: 0 2rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.settings-actions {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.settings-action {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 2rem;
    color: #d1d5db;
    text-decoration: none;
    transition: all 0.2s;
    font-size: 0.875rem;
}

.settings-action:hover {
    background: #374151;
    color: white;
}

.settings-action i {
    width: 1rem;
    text-align: center;
    color: #60a5fa;
}

.settings-logout {
    color: #ef4444;
}

.settings-logout:hover {
    background: #dc2626;
    color: white;
}

.settings-logout i {
    color: #ef4444;
}

.settings-logout:hover i {
    color: white;
}
</style>

</script>
