<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard - Saber ON'); ?></title>
    
    <!-- Styles -->
    <link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* Aparência dinâmica */
        :root {
            --color-primary: #60a5fa;
            --color-secondary: #3b82f6;
            --color-accent: #ec4899;
            --header-bg: rgba(10,10,10,0.75);
            --header-border: rgba(255,255,255,0.06);
            --header-height: 60px;
        }
        .bg-primary { background: var(--color-primary); }
        .text-primary { color: var(--color-primary); }
        .border-primary { border-color: var(--color-primary); }

        /* Header sticky refinado */
        .header {
            position: sticky; top: 0; z-index: 100000; 
            background: var(--header-bg); 
            backdrop-filter: saturate(130%) blur(8px);
            border-bottom: 1px solid var(--header-border);
        }
        .header .header-content { max-width: 1080px; margin: 0 auto; height: var(--header-height); display:flex; align-items:center; justify-content:space-between; padding: 0 16px; }
        .header .logo-section .logo { font-weight:700; letter-spacing:.5px }
        .header .nav { display:flex; align-items:center; gap:24px; }
        .header .nav-item { color:#cbd5e1; text-decoration:none; font-weight:500; padding: 6px 0; position:relative; border-bottom:2px solid transparent; }
        .header .nav-item.active { color:#fff; border-bottom-color: var(--color-accent); }
        .header .header-actions { display:flex; align-items:center; gap:10px; }
        .header .icon-btn { width:36px; height:36px; display:flex; align-items:center; justify-content:center; border-radius:999px; color:#cbd5e1; background:#111; border:1px solid var(--header-border); transition:all .15s ease }
        .header .icon-btn:hover { background:#171717; color:#fff }
        .user-btn { display:flex; align-items:center; gap:6px; width:auto; height:36px; padding:0 10px; border-radius:999px; color:#cbd5e1; background:#111; border:1px solid var(--header-border); }
        .user-menu { position:absolute; right:0; top:46px; min-width:220px; background:#0f0f10; border:1px solid var(--header-border); border-radius:10px; padding:8px; display:none }
        .user-menu.active { display:block }
        /* Configurações Dropdown */
        .settings-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1rem;
            color: #e5e7eb;
            text-decoration: none;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            border-bottom: 1px solid #374151;
        }
        
        .settings-item:hover {
            background-color: #374151;
            color: white;
            transform: translateX(2px);
        }
        
        .settings-item:last-child {
            border-bottom: none;
        }
        
        .settings-item i {
            width: 1.25rem;
            text-align: center;
            font-size: 1rem;
            color: #9ca3af;
        }
        
        .settings-item:hover i {
            color: #60a5fa;
        }
        
        .settings-item span {
            font-weight: 500;
            font-size: 0.875rem;
        }
    </style>
    
    <?php echo $__env->yieldPushContent('styles'); ?>
    <script>
    // Injetar cores salvas (se houver)
    (function(){
        fetch('/api/config/aparencia')
            .then(r=>r.json())
            .then(j=>{
                if(j.success && j.data){
                    const d=j.data;
                    const root = document.documentElement;
                    if(d.cor_primaria) root.style.setProperty('--color-primary', d.cor_primaria);
                    if(d.cor_secundaria) root.style.setProperty('--color-secondary', d.cor_secundaria);
                    if(d.cor_destaque) root.style.setProperty('--color-accent', d.cor_destaque);
                    if(d.tema==='claro') document.body.classList.remove('bg-gray-900');
                }
            })
            .catch(()=>{});
    })();
    </script>
    
</head>
<body class="bg-gray-900 text-white">
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <!-- Logo -->
            <div class="logo-section">
                <a href="<?php echo e(route('dashboard')); ?>" class="logo-link">
                    <span class="logo">Saber</span>
                    <span class="logo-badge">ON</span>
                </a>
            </div>
            
            <!-- Navigation -->
            <nav class="nav">
                <a href="<?php echo e(route('dashboard')); ?>" class="nav-item <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">Dashboard</a>
                <a href="<?php echo e(route('vitrines')); ?>" class="nav-item <?php echo e(request()->routeIs('vitrines*') ? 'active' : ''); ?>">Vitrines</a>
                <a href="<?php echo e(route('usuarios.index')); ?>" class="nav-item <?php echo e(request()->routeIs('usuarios*') ? 'active' : ''); ?>">Usuários</a>
                <a href="<?php echo e(route('revendedores')); ?>" class="nav-item <?php echo e(request()->routeIs('revendedores*') ? 'active' : ''); ?>">Revendedores</a>
                <a href="<?php echo e(route('vendas')); ?>" class="nav-item <?php echo e(request()->routeIs('vendas*') ? 'active' : ''); ?>">Vendas</a>
                <a href="<?php echo e(route('atendimento')); ?>" class="nav-item <?php echo e(request()->routeIs('atendimento*') ? 'active' : ''); ?>">Atendimento</a>
            </nav>
            
            <!-- Header Actions -->
            <div class="header-actions">
                <button class="icon-btn" onclick="openSearchModal()" title="Buscar" aria-label="Abrir busca">
                    <i class="fas fa-search"></i>
                </button>
                <button class="icon-btn" onclick="openNotificationsModal()" title="Notificações" aria-label="Abrir notificações">
                    <i class="fas fa-bell"></i>
                </button>
                <button class="icon-btn" onclick="openSettingsModal()" title="Configurações" aria-label="Abrir configurações">
                    <i class="fas fa-cog"></i>
                </button>
                <div class="user-dropdown" style="position: relative;">
                    <button id="userBtn" class="user-btn" aria-haspopup="true" aria-expanded="false" aria-label="Abrir menu do usuário">
                        <i class="fas fa-user"></i>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div id="userMenu" class="user-menu">
                        <a href="<?php echo e(route('dashboard')); ?>">Área Administrativa</a>
                        <a href="<?php echo e(route('area.aluno')); ?>">Área do aluno</a>
                        <a href="#">Meu Perfil</a>
                        <a href="#">Configurações</a>
                        <a href="<?php echo e(route('logout')); ?>" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">Sair</a>
                        <form id="logoutForm" action="<?php echo e(route('logout')); ?>" method="POST" style="display:none;">
                            <?php echo csrf_field(); ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="px-4 sm:px-6 lg:px-8 py-8" style="max-width:1080px;margin-left:auto;margin-right:auto;">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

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
                <div class="no-notifications">
                    <div class="no-notifications-icon">
                        <i class="fas fa-bell-slash"></i>
                    </div>
                    <div class="no-notifications-text">Sem notificações</div>
                </div>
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
                <h2 class="settings-title">Configurações</h2>
            </div>
            <div class="settings-content">
                <a href="<?php echo e(route('config.administradores')); ?>" class="settings-item">
                    <i class="fas fa-users-cog"></i>
                    <span>Administradores</span>
                </a>
                <a href="<?php echo e(route('config.emails')); ?>" class="settings-item">
                    <i class="fas fa-envelope"></i>
                    <span>E-mails</span>
                </a>
                <a href="<?php echo e(route('config.aparencia')); ?>" class="settings-item">
                    <i class="fas fa-palette"></i>
                    <span>Aparência</span>
                </a>
                <a href="<?php echo e(route('config.css-js')); ?>" class="settings-item">
                    <i class="fas fa-code"></i>
                    <span>CSS e Javascript</span>
                </a>
                <a href="<?php echo e(route('config.settings')); ?>" class="settings-item">
                    <i class="fas fa-cog"></i>
                    <span>Configurações</span>
                </a>
                <a href="<?php echo e(route('config.gamificacao')); ?>" class="settings-item">
                    <i class="fas fa-trophy"></i>
                    <span>Gamificação</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="<?php echo e(asset('js/app.js')); ?>"></script>
    
    <!-- Header JavaScript -->
    <script>
    // Funcionalidade do menu do usuário
    document.addEventListener('DOMContentLoaded', function() {
        const userBtn = document.getElementById('userBtn');
        const userMenu = document.getElementById('userMenu');
        
        if (userBtn && userMenu) {
            userBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                userMenu.classList.toggle('active');
                const expanded = userMenu.classList.contains('active');
                userBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            });
            
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.user-dropdown')) {
                    userMenu.classList.remove('active');
                    userBtn.setAttribute('aria-expanded', 'false');
                }
            });
        }
    });

    // Funcionalidade do modal de busca
    function openSearchModal() {
        const modal = document.getElementById('searchModal');
        const input = document.getElementById('searchInput');
        modal.classList.add('active');
        input.focus();
        document.body.style.overflow = 'hidden';
    }

    function closeSearchModal() {
        const modal = document.getElementById('searchModal');
        const input = document.getElementById('searchInput');
        const results = document.getElementById('searchResults');
        modal.classList.remove('active');
        input.value = '';
        results.innerHTML = '';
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
        
        results.innerHTML = '<div class="search-no-results">Funcionalidade de busca em desenvolvimento</div>';
    }

    // Funcionalidade do modal de notificações
    function openNotificationsModal() {
        const modal = document.getElementById('notificationsModal');
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeNotificationsModal() {
        const modal = document.getElementById('notificationsModal');
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    // Funcionalidade do modal de configurações
    function openSettingsModal() {
        const modal = document.getElementById('settingsModal');
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeSettingsModal() {
        const modal = document.getElementById('settingsModal');
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    // Fechar modais com ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSearchModal();
            closeNotificationsModal();
            closeSettingsModal();
        }
    });
    </script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\Users\oem\OneDrive\Área de Trabalho\saberon2\resources\views\layouts\admin.blade.php ENDPATH**/ ?>