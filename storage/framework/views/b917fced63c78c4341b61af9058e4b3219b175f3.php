<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($product['name'] ?? 'Produto'); ?> - Saber ON</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #0f0f0f; color: white; min-height: 100vh; overflow-x: visible; }
        .header { background-color: #000000; padding: 1rem 2rem; border-bottom: 1px solid #333; position: sticky; top: 0; z-index: 100; }
        .header-content { display: flex; justify-content: space-between; align-items: center; max-width: 1400px; margin: 0 auto; }
        .logo-section { display: flex; align-items: center; gap: 1rem; }
        .logo { font-size: 1.75rem; font-weight: 800; color: #60a5fa; }
        .toggle-switch { display: flex; align-items: center; gap: 0.5rem; background-color: #1a1a1a; padding: 0.25rem 0.75rem; border-radius: 1rem; border: 1px solid #374151; }
        .toggle-switch input[type="checkbox"] { display: none; }
        .toggle-slider { width: 2rem; height: 1rem; background-color: #374151; border-radius: 1rem; position: relative; cursor: pointer; transition: background-color 0.3s; }
        .toggle-slider::before { content: ''; position: absolute; width: 0.75rem; height: 0.75rem; border-radius: 50%; background-color: white; top: 0.125rem; left: 0.125rem; transition: transform 0.3s; }
        .toggle-switch input[type="checkbox"]:checked + .toggle-slider { background-color: #60a5fa; }
        .toggle-switch input[type="checkbox"]:checked + .toggle-slider::before { transform: translateX(1rem); }
        .toggle-label { font-size: 0.875rem; font-weight: 500; color: white; }
        .nav { display: flex; gap: 2rem; align-items: center; }
        .nav-item { color: #9ca3af; text-decoration: none; font-weight: 600; transition: all 0.3s ease; position: relative; padding: 0.5rem 1rem; border-radius: 0.5rem; font-size: 0.9375rem; text-transform: capitalize; }
        .nav-item:hover { color: white; background: rgba(55, 65, 81, 0.3); }
        .nav-item.active { color: #3bbcf2; }
        .nav-item.active::after { content: ''; position: absolute; bottom: -0.5rem; left: 0; right: 0; height: 2px; background-color: #3bbcf2; }
        .header-actions { display: flex; align-items: center; gap: 1rem; }
        .icon-btn { background: none; border: none; color: #9ca3af; cursor: pointer; padding: 0.5rem; border-radius: 0.375rem; transition: all 0.2s; }
        .icon-btn:hover { background-color: #374151; color: white; }
        .user-dropdown { display: flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.5rem; border-radius: 0.375rem; transition: background-color 0.2s; }
        .user-dropdown:hover { background-color: #374151; }
        .user-avatar { width: 2rem; height: 2rem; background-color: #ff6b9d; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; }
        .main-content { max-width: 1400px; margin: 0 auto; padding: 2rem; overflow: visible; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background-color: #1a1a1a; border-radius: 1rem; padding: 1.75rem; border: 1px solid #374151; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); transition: all 0.3s ease; position: relative; overflow: hidden; }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15); border-color: #4b5563; }
        .stat-number { font-size: 2.25rem; font-weight: 800; color: white; margin-bottom: 0.625rem; }
        .stat-label { color: #9ca3af; font-size: 0.9375rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; }
        .progress-bar { width: 100%; height: 0.5rem; background-color: #374151; border-radius: 0.25rem; margin: 0.5rem 0; overflow: hidden; }
        .progress-fill { height: 100%; background-color: #10b981; border-radius: 0.25rem; transition: width 0.3s ease; }
        .rating-bar { display: flex; align-items: center; gap: 0.5rem; margin: 0.5rem 0; }
        .rating-fill { height: 0.5rem; background-color: #10b981; border-radius: 0.25rem; flex: 1; }
        .rating-empty { height: 0.5rem; background-color: #6b7280; border-radius: 0.25rem; flex: 0.1; }
        .stat-text { color: #9ca3af; font-size: 0.875rem; margin-top: 0.5rem; }
        .product-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; }
        .product-info { flex: 1; }
        .back-link { color: #9ca3af; text-decoration: none; font-size: 0.875rem; margin-bottom: 1rem; display: inline-block; transition: color 0.2s; }
        .back-link:hover { color: white; }
        .product-title { font-size: 2.5rem; font-weight: 800; color: white; margin-bottom: 0.75rem; }
        .product-subtitle { color: #9ca3af; font-size: 1.125rem; font-weight: 500; }
        .product-actions { display: flex; gap: 1rem; align-items: center; }
        .status-btn { border: none; border-radius: 0.75rem; padding: 0.625rem 1rem; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; transition: all 0.3s ease; position: relative; font-size: 0.8125rem; text-transform: capitalize; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }
        .status-btn.published { background-color: #10b981; color: white; }
        .status-btn.draft { background-color: #6b7280; color: white; }
        .status-btn.unlisted { background-color: #ea580c; color: white; }
        .action-btn { background: none; border: 1px solid #374151; color: #9ca3af; padding: 0.5rem 1rem; border-radius: 0.375rem; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; transition: all 0.2s; }
        .action-btn:hover { background-color: #374151; color: white; }
        .action-btn.delete { border-color: #ef4444; color: #ef4444; }
        .action-btn.delete:hover { background-color: #ef4444; color: white; }
        .new-module-btn { background: #3bbcf2; border: none; border-radius: 0.75rem; padding: 0.875rem 1.75rem; color: white; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 0.625rem; transition: all 0.3s ease; font-size: 1rem; box-shadow: 0 4px 12px rgba(255, 107, 157, 0.3); }
        .new-module-btn:hover { background: #2ba3d9; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(255, 107, 157, 0.4); }
        .tabs { display: flex; gap: 0.5rem; margin-bottom: 2rem; border-bottom: 1px solid #374151; }
        .tab { background: none; border: none; color: #9ca3af; padding: 1rem 1.5rem; cursor: pointer; font-weight: 600; transition: all 0.3s ease; position: relative; font-size: 0.9375rem; }
        .tab:hover { color: white; }
        .tab.active { color: #3bbcf2; }
        .tab.active::after { content: ''; position: absolute; bottom: -1px; left: 0; right: 0; height: 2px; background-color: #3bbcf2; }
        .content-list { background-color: #1a1a1a; border-radius: 1rem; border: 1px solid #374151; overflow: visible; }
        .content-item { display: flex; align-items: center; padding: 1.5rem; border-bottom: 1px solid #374151; transition: all 0.3s ease; position: relative; overflow: visible; }
        .content-item:hover { background-color: #2a2a2a; }
        .content-item:last-child { border-bottom: none; }
        .drag-handle { color: #6b7280; cursor: grab; margin-right: 1rem; font-size: 1.125rem; }
        .drag-handle:active { cursor: grabbing; }
        .item-number { background-color: #374151; color: white; width: 2rem; height: 2rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.875rem; margin-right: 1rem; }
        .item-thumbnail { width: 3rem; height: 3rem; background-color: #374151; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.25rem; color: white; margin-right: 1rem; position: relative; }
        .item-info { flex: 1; }
        .item-title { font-size: 1.125rem; font-weight: 600; color: white; margin-bottom: 0.25rem; }
        .item-subtitle { color: #9ca3af; font-size: 0.875rem; }
        .item-stats { display: flex; flex-direction: column; gap: 0.25rem; margin-right: 1rem; }
        .item-actions { display: flex; align-items: center; gap: 0.5rem; }
        .status-dropdown { position: relative; }
        .status-dropdown-menu { position: absolute; top: 100%; right: 0; background-color: #1a1a1a; border: 1px solid #374151; border-radius: 0.5rem; min-width: 150px; display: none; z-index: 1000; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
        .status-dropdown-menu a { display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1rem; color: #9ca3af; text-decoration: none; transition: background-color 0.2s; }
        .status-dropdown-menu a:hover { background-color: #374151; color: white; }
        .module-header { background-color: #222; font-weight: 600; padding-top: 1.25rem; padding-bottom: 1.25rem; }
        .lesson-item { padding-left: 3rem; }
        .no-content { text-align: center; padding: 4rem 2rem; color: #9ca3af; }
        .no-content-icon { font-size: 4rem; margin-bottom: 1rem; color: #6b7280; }
        .no-content h3 { font-size: 1.5rem; margin-bottom: 0.5rem; color: white; }
        .no-content p { margin-bottom: 2rem; }

        /* Estilos para a aba Definições */
        .settings-container { padding: 2rem; }
        .settings-main-title { font-size: 2rem; font-weight: 800; color: white; margin-bottom: 2rem; }
        .settings-row { display: flex; align-items: flex-start; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid #374151; }
        .settings-row:last-child { border-bottom: none; margin-bottom: 0; }
        .settings-label-group { flex: 0 0 300px; margin-right: 2rem; }
        .settings-label { display: block; font-size: 1rem; font-weight: 600; color: white; margin-bottom: 0.5rem; }
        .settings-sublabel { display: block; font-size: 0.875rem; color: #9ca3af; margin-bottom: 0.5rem; }
        .settings-description { display: block; font-size: 0.75rem; color: #9ca3af; line-height: 1.4; margin-top: 0.5rem; }
        .settings-input, .settings-select { flex: 1; padding: 0.75rem 1rem; background-color: #374151; border: 1px solid #4b5563; border-radius: 0.5rem; color: white; font-size: 0.875rem; transition: all 0.2s; }
        .settings-input:focus, .settings-select:focus { outline: none; border-color: #60a5fa; box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.1); }
        .settings-controls-group { flex: 1; display: flex; gap: 2rem; align-items: center; }
        .settings-control-item { display: flex; flex-direction: column; gap: 0.5rem; }
        .settings-control-label { font-size: 0.875rem; font-weight: 500; color: #d1d5db; }
        .settings-select-small { padding: 0.5rem 0.75rem; background-color: #374151; border: 1px solid #4b5563; border-radius: 0.375rem; color: white; font-size: 0.875rem; min-width: 150px; }
        .settings-publish-btn { padding: 0.75rem 1.5rem; background-color: #ec4899; color: white; border: none; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 0.5rem; }
        .settings-publish-btn:hover { background-color: #db2777; }
        .settings-publish-btn i { font-size: 0.75rem; }
        .settings-section { margin-bottom: 2.5rem; padding-bottom: 2rem; border-bottom: 1px solid #374151; }
        .settings-section:last-child { border-bottom: none; margin-bottom: 0; }
        .settings-input-group { display: flex; flex-direction: column; gap: 0.5rem; }
        .settings-actions { display: flex; gap: 1rem; justify-content: flex-end; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #374151; }
        .settings-btn { padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600; cursor: pointer; transition: all 0.2s; border: none; }
        .settings-btn.primary { background-color: #60a5fa; color: white; }
        .settings-btn.primary:hover { background-color: #3b82f6; }
        .settings-btn.secondary { background-color: #374151; color: #d1d5db; }
        .settings-btn.secondary:hover { background-color: #4b5563; color: white; }
        
        /* Estilos para cards das configurações */
        .settings-card { background-color: #1a1a1a; border-radius: 0.75rem; padding: 1.5rem; margin-bottom: 1.5rem; border: 1px solid #374151; }
        .settings-card-title { font-size: 1.125rem; font-weight: 700; color: white; margin-bottom: 0.75rem; }
        .settings-card-description { font-size: 0.875rem; color: #9ca3af; margin-bottom: 1rem; line-height: 1.4; }
        .settings-card-field { margin-bottom: 1.5rem; }
        .settings-card-field:last-child { margin-bottom: 0; }
        .settings-field-group { margin-top: 0.75rem; }
        .settings-field-label { display: block; font-size: 0.875rem; font-weight: 600; color: white; margin-bottom: 0.5rem; }
        .settings-field-input, .settings-field-select { width: 100%; padding: 0.75rem 1rem; background-color: #374151; border: 1px solid #4b5563; border-radius: 0.5rem; color: white; font-size: 0.875rem; transition: all 0.2s; }
        .settings-field-input:focus, .settings-field-select:focus { outline: none; border-color: #60a5fa; box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.1); }
        .settings-card-btn { padding: 0.75rem 1.5rem; background-color: #ec4899; color: white; border: none; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 0.5rem; }
        .settings-card-btn:hover { background-color: #db2777; }
        .settings-card-btn i { font-size: 0.75rem; }
        .settings-card-btn i:last-child { margin-left: auto; }
        .settings-footer { display: flex; gap: 1.5rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #374151; }
        .settings-footer-link { color: #9ca3af; text-decoration: none; font-size: 0.875rem; transition: color 0.2s; }
        .settings-footer-link:hover { color: white; }
        
        /* Estilos para aba Exibição */
        .settings-card-info { font-size: 0.75rem; color: #6b7280; margin-bottom: 1rem; }
        .settings-image-upload { display: flex; flex-direction: column; align-items: flex-end; gap: 1rem; }
        .settings-image-placeholder { width: 200px; height: 120px; background-color: #374151; border: 2px dashed #6b7280; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; }
        .settings-image-placeholder:hover { border-color: #9ca3af; background-color: #4b5563; }
        .settings-image-placeholder i { font-size: 2rem; color: #6b7280; }
        .settings-image-preview { width: 100%; height: 100%; object-fit: cover; border-radius: 0.5rem; }
        .settings-image-actions { display: flex; gap: 0.75rem; }
        .settings-upload-btn { padding: 0.5rem 1rem; background-color: transparent; color: #ec4899; border: 1px solid #ec4899; border-radius: 0.375rem; font-size: 0.875rem; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 0.5rem; }
        .settings-upload-btn:hover { background-color: #ec4899; color: white; }
        .settings-remove-btn { padding: 0.5rem 1rem; background-color: transparent; color: white; border: 1px solid white; border-radius: 0.375rem; font-size: 0.875rem; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 0.5rem; }
        .settings-remove-btn:hover { background-color: white; color: #1a1a1a; }
        .settings-color-group { display: flex; justify-content: flex-end; margin-top: 1rem; }
        .settings-color-input { width: 60px; height: 40px; background-color: #374151; border: 1px solid #4b5563; border-radius: 0.375rem; cursor: pointer; }
        .settings-color-input::-webkit-color-swatch-wrapper { padding: 0; }
        .settings-color-input::-webkit-color-swatch { border: none; border-radius: 0.25rem; }
        .alert { padding: 1rem 1.5rem; border-radius: 0.5rem; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.75rem; }
        .alert-success { background-color: #065f46; color: #10b981; border: 1px solid #10b981; }
        .alert-error { background-color: #7f1d1d; color: #ef4444; border: 1px solid #ef4444; }
        .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.6); display: none; align-items: center; justify-content: center; z-index: 9999; }
        .modal { background: #1a1a1a; border: 1px solid #2a2a2a; border-radius: 12px; max-width: 500px; width: 90%; overflow: hidden; }
        .modal-title { padding: 1.5rem; border-bottom: 1px solid #2a2a2a; font-size: 1.25rem; font-weight: bold; color: #fff; margin: 0; }
        .modal-form { padding: 1.5rem; }
        .form-group { margin-bottom: 1rem; }
        .form-label { display: block; margin-bottom: 0.5rem; color: #cbd5e1; font-weight: 500; }
        .form-input, .form-select { width: 100%; background: #0f0f0f; border: 1px solid #262626; border-radius: 8px; color: #fff; padding: 0.75rem; font-size: 1rem; }
        .form-input:focus, .form-select:focus { outline: none; border-color: #3b82f6; }
        .modal-actions { display: flex; gap: 1rem; margin-top: 1.5rem; }
        .modal-btn { flex: 1; padding: 0.75rem 1rem; border-radius: 8px; font-weight: 600; cursor: pointer; border: none; }
        .modal-btn.cancel { background: #374151; color: #9ca3af; }
        .modal-btn.cancel:hover { background: #4b5563; color: #fff; }
        .modal-btn.save { background: #3b82f6; color: #fff; }
        .modal-btn.save:hover { background: #2563eb; }

        /* Kebab (três pontos) */
        .kebab { position: relative; }
        .kebab-menu { position: absolute; top: 110%; right: 0; background:#1a1a1a; border:1px solid #374151; border-radius:10px; min-width: 220px; display:none; box-shadow:0 10px 25px rgba(0,0,0,.35); z-index: 2000; max-height: 280px; overflow-y: auto; }
        .kebab-item { width:100%; text-align:left; padding:.75rem 1rem; background:none; border:none; color:#e5e7eb; cursor:pointer; }
        .kebab-item:hover { background:#2a2a2a; }
        .kebab-item.danger { color:#ef4444; }
        .kebab-sep { height:1px; background:#2a2a2a; }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <div class="logo-section">
                <a href="<?php echo e(route('vitrines')); ?>" style="display:flex;align-items:center;gap:.5rem;text-decoration:none;">
                    <span class="logo">Saber</span>
                    <span style="background:#3b82f6;color:#fff;padding:0.25rem 0.5rem;border-radius:999px;font-size:0.75rem;font-weight:600;">ON</span>
                </a>
                <div class="toggle-switch">
                    <input type="checkbox" id="toggle-mode">
                    <label for="toggle-mode" class="toggle-slider"></label>
                    <span class="toggle-label">Modo Admin</span>
                </div>
            </div>
            
            <nav class="nav">
                <a href="<?php echo e(route('dashboard')); ?>" class="nav-item">Dashboard</a>
                <a href="<?php echo e(route('vitrines')); ?>" class="nav-item active">Vitrines</a>
                <a href="<?php echo e(route('usuarios.index')); ?>" class="nav-item">Usuários</a>
                <a href="#" class="nav-item">Vendas</a>
                <a href="#" class="nav-item">Atendimento</a>
            </nav>
            
            <div class="header-actions">
                <button class="icon-btn" title="Buscar">
                    <i class="fas fa-search"></i>
                </button>
                <button class="icon-btn" title="Notificações">
                    <i class="fas fa-bell"></i>
                </button>
                <button class="icon-btn" title="Configurações">
                    <i class="fas fa-cog"></i>
                </button>
                <div class="user-dropdown">
                    <div class="user-avatar">A</div>
                    <i class="fas fa-chevron-down"></i>
                </div>
            </div>
        </div>
    </header>

    <main class="main-content">
        <?php if(session('success')): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <?php echo e(session('success')); ?>

        </div>
        <?php endif; ?>
        
        <?php if(session('error')): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo e(session('error')); ?>

        </div>
        <?php endif; ?>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">0</div>
                <div class="stat-label">alunos com progresso</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">0</div>
                <div class="stat-label">acessos em aulas deste produto</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">0%</div>
                <div class="stat-label">progresso médio</div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 0%"></div>
                </div>
                <div class="stat-text">0 aulas completadas</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">0%</div>
                <div class="stat-label">avaliação geral</div>
                <div class="rating-bar">
                    <div class="rating-fill" style="flex: 0"></div>
                    <div class="rating-empty"></div>
                </div>
                <div class="stat-text">0 likes • 0 dislikes</div>
            </div>
        </div>

        <!-- Product Header -->
        <div class="product-header">
            <div class="product-info">
                <a href="<?php echo e(route('vitrines')); ?>" class="back-link">
                    <i class="fas fa-arrow-left"></i> Voltar para Produto
                </a>
                <h1 class="product-title"><?php echo e($product['name'] ?? 'Produto'); ?></h1>
                <div class="product-subtitle"><?php echo e($product['type'] ?? 'Produto'); ?> | <?php echo e($product['price_type'] ?? 'Grátis'); ?></div>
            </div>
            <div class="product-actions">
                <button class="status-btn <?php echo e($product['status'] ?? 'published'); ?>">
                    <i class="fas fa-globe"></i>
                    <span class="status-text"><?php echo e(ucfirst($product['status'] ?? 'published')); ?></span>
                </button>
                <button class="action-btn">
                    <i class="fas fa-clock"></i>
                    Liberação
                </button>
                <button class="action-btn delete">
                    <i class="fas fa-trash"></i>
                    Deletar Produto
                </button>
                <button class="new-module-btn" onclick="openModuleModal()">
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
            <?php if(isset($product['modules']) && count($product['modules']) > 0): ?>
                <?php $__currentLoopData = $product['modules']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <!-- Módulo -->
                <div class="content-item module-header">
                    <i class="fas fa-grip-vertical drag-handle"></i>
                    <i class="fas fa-chevron-down"></i>
                    
                    <div class="item-thumbnail">
                        <?php echo e(strtoupper(substr($module['name'] ?? 'M', 0, 1))); ?>

                    </div>
                    
                    <div class="item-info">
                        <div class="item-title"><?php echo e($module['name'] ?? 'Módulo sem nome'); ?></div>
                    </div>
                    
                    <div class="item-actions">
                        <div class="status-dropdown">
                            <button class="status-btn <?php echo e($module['status'] ?? 'draft'); ?>" onclick="toggleStatusDropdown(<?php echo e($module['id'] ?? 0); ?>)">
                                <i class="fas <?php echo e(($module['status'] ?? 'draft') === 'published' ? 'fa-globe' : 'fa-file-alt'); ?>"></i>
                                <?php echo e(ucfirst($module['status'] ?? 'draft')); ?>

                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="status-dropdown-menu" id="status-dropdown-<?php echo e($module['id'] ?? 0); ?>">
                                <a href="#" onclick="changeModuleStatus(<?php echo e($module['id'] ?? 0); ?>, 'published')">
                                    <i class="fas fa-globe"></i> Publicado
                                </a>
                                <a href="#" onclick="changeModuleStatus(<?php echo e($module['id'] ?? 0); ?>, 'draft')">
                                    <i class="fas fa-file-alt"></i> Rascunho
                                </a>
                            </div>
                        </div>
                        <div class="kebab">
                            <button class="action-btn" aria-haspopup="true" aria-expanded="false" onclick="toggleKebab(this)" title="Mais opções">
                                <i class="fas fa-ellipsis"></i>
                            </button>
                            <div class="kebab-menu">
                                <button class="kebab-item" type="button" onclick="editModule(<?php echo e($module['id'] ?? 0); ?>)">Editar</button>
                                <button class="kebab-item" type="button" onclick="duplicateModule(<?php echo e($module['id'] ?? 0); ?>)">Duplicar</button>
                                <button class="kebab-item" type="button" onclick="moveModule(<?php echo e($module['id'] ?? 0); ?>)">Mover para outro produto</button>
                                <div class="kebab-sep"></div>
                                <button class="kebab-item danger" type="button" onclick="deleteModule(<?php echo e($module['id'] ?? 0); ?>)">Deletar</button>
                            </div>
                        </div>
                        <button class="new-module-btn" style="padding:.5rem 1rem" onclick="createAndOpenLesson(<?php echo e($module['id'] ?? 0); ?>)">
                            <i class="fas fa-plus"></i>
                            Nova Aula
                        </button>
                    </div>
                </div>
                <?php if(isset($module['lessons']) && count($module['lessons']) > 0): ?>
                    <?php $__currentLoopData = $module['lessons']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a class="content-item lesson-item" href="<?php echo e(route('produto.aula.editor', [$product['id'] ?? 1, $lesson['id'] ?? 1])); ?>" style="text-decoration:none;color:inherit">
                        <i class="fas fa-grip-vertical drag-handle"></i>
                        <div class="item-number"><?php echo e($lesson['number'] ?? 1); ?></div>
                        <div class="item-thumbnail" style="cursor:pointer" onclick="openThumbUploader(event, <?php echo e($lesson['id'] ?? 0); ?>)">
                            <?php if(!empty($lesson['miniatura_url'])): ?>
                                <img src="<?php echo e($lesson['miniatura_url']); ?>?t=<?php echo e(time()); ?>" alt="thumb" style="width:100%;height:100%;object-fit:cover;border-radius:.75rem;" onerror="this.onerror=null; this.src='/uploads/lesson_thumbs/<?php echo e(basename($lesson['miniatura_url'])); ?>?t=<?php echo e(time()); ?>'">
                            <?php else: ?>
                                <?php echo e(strtoupper(substr($lesson['name'] ?? 'A',0,1))); ?>

                            <?php endif; ?>
                        </div>
                        <form id="thumb-form-<?php echo e($lesson['id'] ?? 0); ?>" method="POST" action="<?php echo e(route('produto.aula.thumbnail', [$product['id'] ?? 1, $lesson['id'] ?? 0])); ?>" enctype="multipart/form-data" style="display:none">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="modulo_id" value="<?php echo e($lesson['modulo_id'] ?? 0); ?>">
                            <input id="thumb-input-<?php echo e($lesson['id'] ?? 0); ?>" type="file" name="thumbnail" accept="image/*" onchange="document.getElementById('thumb-form-<?php echo e($lesson['id'] ?? 0); ?>').submit()">
                        </form>
                        <div class="item-info">
                            <div class="item-title"><?php echo e($lesson['name'] ?? 'Aula'); ?></div>
                            <div class="item-subtitle"><?php echo e(ucfirst($lesson['type'] ?? 'padrão')); ?></div>
                        </div>
                        <div class="item-stats">
                            <div class="stat-text"><?php echo e($lesson['views'] ?? 0); ?> visualizações</div>
                            <div class="stat-text"><?php echo e($lesson['likes'] ?? 0); ?> likes • <?php echo e($lesson['dislikes'] ?? 0); ?> dislikes</div>
                        </div>
                        <div class="item-actions">
                            <span class="status-btn <?php echo e($lesson['status'] ?? 'draft'); ?>"><?php echo e(ucfirst($lesson['status'] ?? 'draft')); ?></span>
                        </div>
                    </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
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
            <?php endif; ?>
        </div>

        <!-- Aba Provas -->
        <div class="content-list" id="provas-tab" style="display: none;">
            <div class="no-content">
                <div class="no-content-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <h3>Nenhuma prova disponível</h3>
                <p>Este produto ainda não possui provas criadas.</p>
                <button class="new-module-btn">
                    <i class="fas fa-plus"></i>
                    Criar Primeira Prova
                </button>
            </div>
        </div>

        <!-- Aba Certificado -->
        <div class="content-list" id="certificado-tab" style="display: none;">
            <div class="settings-container">
                <h2 class="settings-main-title">Configurações de Certificado</h2>
                
                <!-- Card Ativar Certificado -->
                <div class="settings-card">
                    <h3 class="settings-card-title">Ativar certificado</h3>
                    <p class="settings-card-description">Ativar a emissão de certificados para esse produto?</p>
                    
                    <div class="settings-card-field">
                        <div class="settings-field-group">
                            <label class="settings-field-label">Ativar Certificado</label>
                            <label class="toggle-switch">
                                <input type="checkbox" id="certificado-ativo" <?php echo e(($product['certificado_ativo'] ?? false) ? 'checked' : ''); ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Botões de Ação -->
                <div class="settings-actions">
                    <button class="settings-btn secondary" onclick="resetCertificadoSettings()">Cancelar</button>
                    <button class="settings-btn primary" onclick="saveCertificadoSettings()">Salvar Alterações</button>
                </div>
            </div>
        </div>

        <!-- Aba Exibição -->
        <div class="content-list" id="exibicao-tab" style="display: none;">
            <div class="settings-container">
                <h2 class="settings-main-title">Configurações</h2>
                
                <!-- Card Miniatura da Vitrine -->
                <div class="settings-card">
                    <h3 class="settings-card-title">Miniatura da Vitrine</h3>
                    <p class="settings-card-description">Essa é a imagem do produto que será exibido nas vitrines.</p>
                    <p class="settings-card-info">JPG ou PNG até 2mb</p>
                    
                    <div class="settings-image-upload">
                        <div class="settings-image-placeholder" id="image-placeholder">
                            <?php if(!empty($product['miniatura_url'])): ?>
                                <img src="<?php echo e($product['miniatura_url']); ?>" alt="Miniatura" class="settings-image-preview">
                            <?php else: ?>
                                <i class="fas fa-file-image"></i>
                            <?php endif; ?>
                        </div>
                        
                        <div class="settings-image-actions">
                            <button class="settings-upload-btn" onclick="document.getElementById('image-upload-input').click()">
                                <i class="fas fa-arrow-up"></i>
                                Enviar
                            </button>
                            <button class="settings-remove-btn" onclick="removeImage()">
                                <i class="fas fa-trash"></i>
                                Remover
                            </button>
                        </div>
                        
                        <input type="file" id="image-upload-input" accept="image/jpeg,image/png" style="display: none;" onchange="uploadImage(this)">
                    </div>
                </div>

                <!-- Card Cor de Destaque -->
                <div class="settings-card">
                    <h3 class="settings-card-title">Cor de Destaque</h3>
                    <p class="settings-card-description">Sobreescreve a cor de destaque do produto apenas para este produto.</p>
                    
                    <div class="settings-color-group">
                        <input type="color" class="settings-color-input" id="cor-destaque" value="<?php echo e($product['cor_destaque'] ?? '#ec4899'); ?>">
                    </div>
                </div>

                <?php
                    $cfg = $product['configuracoes_exibicao'] ?? [];
                ?>

                <!-- Card Configuração de Conteúdo -->
                <div class="settings-card">
                    <h3 class="settings-card-title">Configuração de Conteúdo</h3>

                    <!-- Ocultar barra de seções -->
                    <div class="settings-card-field">
                        <div class="settings-field-group">
                            <label class="settings-field-label">Ocultar Barra de Seções</label>
                            <label class="toggle-switch">
                                <input type="checkbox" id="cfg-ocultar-barra" <?php echo e(($cfg['ocultar_barra_secoes'] ?? false) ? 'checked' : ''); ?>>
                                <span class="toggle-slider"></span>
                                <span class="toggle-label">Ativar</span>
                            </label>
                        </div>
                    </div>

                    <!-- Exibir Progresso -->
                    <div class="settings-card-field">
                        <p class="settings-card-description">Exibe o totalizador de progresso na barra de seções.</p>
                        <label class="toggle-switch">
                            <input type="checkbox" id="cfg-exibir-progresso" <?php echo e(($cfg['exibir_progresso'] ?? false) ? 'checked' : ''); ?>>
                            <span class="toggle-slider"></span>
                            <span class="toggle-label">Exibir Progresso</span>
                        </label>
                    </div>

                    <!-- Exibir Índices -->
                    <div class="settings-card-field">
                        <p class="settings-card-description">Exibe o índice das aulas na barra de seções 1. 2. 3...</p>
                        <label class="toggle-switch">
                            <input type="checkbox" id="cfg-exibir-indices" <?php echo e(($cfg['exibir_indices'] ?? false) ? 'checked' : ''); ?>>
                            <span class="toggle-slider"></span>
                            <span class="toggle-label">Exibir Índices</span>
                        </label>
                    </div>

                    <!-- Lista de Módulos Reduzida -->
                    <div class="settings-card-field">
                        <p class="settings-card-description">Exibe na barra lateral apenas o módulo da aula que estiver aberta, ideal para cursos muito extensos.</p>
                        <label class="toggle-switch">
                            <input type="checkbox" id="cfg-lista-reduzida" <?php echo e(($cfg['lista_modulos_reduzida'] ?? false) ? 'checked' : ''); ?>>
                            <span class="toggle-slider"></span>
                            <span class="toggle-label">Exibir Lista de Módulos Reduzida</span>
                        </label>
                    </div>

                    <!-- Marcar como Visto -->
                    <div class="settings-card-field">
                        <label class="settings-field-label">Marcar como Visto</label>
                        <div class="settings-field-group" style="display:flex;gap:1rem;align-items:center;flex-wrap:wrap;">
                            <label class="toggle-switch">
                                <input type="checkbox" id="cfg-marcar-visto" <?php echo e(($cfg['marcar_como_visto']['ativar'] ?? false) ? 'checked' : ''); ?>>
                                <span class="toggle-slider"></span>
                                <span class="toggle-label">Ativar</span>
                            </label>
                            <label class="toggle-switch">
                                <input type="checkbox" id="cfg-ocultar-apos-progresso" <?php echo e(($cfg['marcar_como_visto']['ocultar_apos_progresso'] ?? false) ? 'checked' : ''); ?>>
                                <span class="toggle-slider"></span>
                                <span class="toggle-label">Ocultar após Progresso</span>
                            </label>
                            <div style="display:flex;align-items:center;gap:.5rem;">
                                <span class="settings-field-label" style="margin:0">Tempo para Progresso (segundos)</span>
                                <input type="number" min="1" step="1" id="cfg-tempo-progresso" class="settings-field-input" style="width:140px" value="<?php echo e($cfg['marcar_como_visto']['tempo_progresso'] ?? 30); ?>">
                            </div>
                        </div>
                        <p class="settings-card-description" style="margin-top:.5rem;">Em quanto tempo o conteúdo deve ser marcado como visto? Caso não definido, o progresso será em 30 segundos após o acesso.</p>
                    </div>

                    <!-- Navegação -->
                    <div class="settings-card-field">
                        <label class="settings-field-label">Navegação</label>
                        <p class="settings-card-description">Navegação (anterior e próximo) localizada abaixo de cada Aula.</p>
                        <div class="settings-field-group" style="display:flex;gap:1rem;align-items:center;flex-wrap:wrap;">
                            <div>
                                <label class="settings-field-label" style="margin-bottom:.25rem">Tipo</label>
                                <select id="cfg-nav-tipo" class="settings-field-select" style="min-width:180px">
                                    <option value="miniatura" <?php echo e(($cfg['navegacao']['tipo'] ?? 'miniatura')=='miniatura' ? 'selected' : ''); ?>>Miniatura</option>
                                    <option value="formato" <?php echo e(($cfg['navegacao']['tipo'] ?? '')=='formato' ? 'selected' : ''); ?>>Formato</option>
                                    <option value="automatico" <?php echo e(($cfg['navegacao']['tipo'] ?? '')=='automatico' ? 'selected' : ''); ?>>Automático</option>
                                </select>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" id="cfg-nav-exibir-titulo" <?php echo e(($cfg['navegacao']['exibir_titulo'] ?? true) ? 'checked' : ''); ?>>
                                <span class="toggle-slider"></span>
                                <span class="toggle-label">Exibir Título</span>
                            </label>
                        </div>
                    </div>

                    <!-- Próximo Produto -->
                    <div class="settings-card-field">
                        <label class="settings-field-label">Próximo Produto</label>
                        <div class="settings-field-group" style="display:flex;gap:1rem;flex-wrap:wrap;">
                            <div style="flex:1;min-width:220px;">
                                <label class="settings-field-label" style="margin-bottom:.25rem">Texto exibido no link</label>
                                <input type="text" id="cfg-proximo-texto" class="settings-field-input" placeholder="Nome do Produto" value="<?php echo e($cfg['proximo_produto']['texto'] ?? ''); ?>">
                            </div>
                            <div style="flex:1;min-width:220px;">
                                <label class="settings-field-label" style="margin-bottom:.25rem">Produto (ID ou slug)</label>
                                <input type="text" id="cfg-proximo-produto" class="settings-field-input" placeholder="Ex.: 123 ou meu-produto" value="<?php echo e($cfg['proximo_produto']['produto'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Alias dos Conteúdos -->
                    <div class="settings-card-field">
                        <label class="settings-field-label">Alias dos Conteúdos</label>
                        <div class="settings-field-group" style="display:flex;gap:1rem;flex-wrap:wrap;">
                            <div style="flex:1;min-width:220px;">
                                <label class="settings-field-label" style="margin-bottom:.25rem">Plural</label>
                                <input type="text" id="cfg-alias-plural" class="settings-field-input" placeholder="aulas, vídeos, artigos..." value="<?php echo e($cfg['alias_conteudos']['plural'] ?? 'aulas'); ?>">
                            </div>
                            <div style="flex:1;min-width:220px;">
                                <label class="settings-field-label" style="margin-bottom:.25rem">Singular</label>
                                <input type="text" id="cfg-alias-singular" class="settings-field-input" placeholder="aula, vídeo, artigo..." value="<?php echo e($cfg['alias_conteudos']['singular'] ?? 'aula'); ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Modo Teatro Padrão -->
                    <div class="settings-card-field">
                        <label class="settings-field-label">Modo Teatro Padrão</label>
                        <label class="toggle-switch">
                            <input type="checkbox" id="cfg-teatro-padrao" <?php echo e(($cfg['modo_teatro_padrao'] ?? false) ? 'checked' : ''); ?>>
                            <span class="toggle-slider"></span>
                            <span class="toggle-label">Ativar</span>
                        </label>
                    </div>

                    <!-- Vídeo em destaque -->
                    <div class="settings-card-field">
                        <label class="settings-field-label">Vídeo em destaque</label>
                        <p class="settings-card-description">Reordena o conteúdo para que o vídeo apareça antes dos módulos.</p>
                        <label class="toggle-switch">
                            <input type="checkbox" id="cfg-video-destaque" <?php echo e(($cfg['video_em_destaque'] ?? false) ? 'checked' : ''); ?>>
                            <span class="toggle-slider"></span>
                            <span class="toggle-label">Ativar</span>
                        </label>
                    </div>
                </div>

                <!-- Botões de Ação -->
                <div class="settings-actions">
                    <button class="settings-btn secondary" onclick="resetExibicaoSettings()">Cancelar</button>
                    <button class="settings-btn primary" onclick="saveExibicaoSettings()">Salvar Alterações</button>
                </div>
            </div>
        </div>

        <!-- Aba Gamificação -->
        <div class="content-list" id="gamificacao-tab" style="display: none;">
            <div class="no-content">
                <div class="no-content-icon">
                    <i class="fas fa-trophy"></i>
                </div>
                <h3>Nenhuma gamificação configurada</h3>
                <p>Este produto ainda não possui elementos de gamificação.</p>
                <button class="new-module-btn">
                    <i class="fas fa-plus"></i>
                    Configurar Gamificação
                </button>
            </div>
        </div>

        <!-- Aba Definições -->
        <div class="content-list" id="definicoes-tab" style="display: none;">
            <div class="settings-container">
                <h2 class="settings-main-title">Definições</h2>
                
                <!-- Seção Nome -->
                <div class="settings-row">
                    <div class="settings-label-group">
                        <label class="settings-label">Nome</label>
                        <span class="settings-sublabel">Título do produto</span>
                    </div>
                    <input type="text" class="settings-input" id="produto-nome" value="<?php echo e($product['produto_nome'] ?? 'Pílulas de Conhecimento'); ?>" placeholder="Nome do produto">
                </div>

                <!-- Seção Formato -->
                <div class="settings-row">
                    <div class="settings-label-group">
                        <label class="settings-label">Formato</label>
                        <span class="settings-description">Os formatos são templates de configurações de Exibição, que podem ser alteradas individualmente por produto na aba Exibição.</span>
                    </div>
                    <select class="settings-select" id="formato">
                        <option value="">Selecione o formato</option>
                        <option value="curso" <?php echo e(($product['formato'] ?? 'serie') == 'curso' ? 'selected' : ''); ?>>Cursos</option>
                        <option value="serie" <?php echo e(($product['formato'] ?? 'serie') == 'serie' ? 'selected' : ''); ?>>Séries</option>
                        <option value="blog" <?php echo e(($product['formato'] ?? 'serie') == 'blog' ? 'selected' : ''); ?>>Blog</option>
                        <option value="url-incorporada" <?php echo e(($product['formato'] ?? 'serie') == 'url-incorporada' ? 'selected' : ''); ?>>URL incorporada</option>
                        <option value="produto-atalho" <?php echo e(($product['formato'] ?? 'serie') == 'produto-atalho' ? 'selected' : ''); ?>>Produto atalho</option>
                    </select>
                </div>

                <!-- Seção Produto grátis -->
                <div class="settings-row">
                    <div class="settings-label-group">
                        <label class="settings-label">Produto grátis</label>
                        <span class="settings-description">Produto grátis são acessíveis por todos os usuários.</span>
                    </div>
                    <div class="settings-controls-group">
                        <div class="settings-control-item">
                            <label class="settings-control-label">Gratuito</label>
                            <label class="toggle-switch">
                                <input type="checkbox" id="produto-gratis" <?php echo e(($product['produto_gratis'] ?? false) ? 'checked' : ''); ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        <div class="settings-control-item">
                            <label class="settings-control-label">Regra de Liberação</label>
                            <select class="settings-select-small" id="regra-liberacao">
                                <option value="turma-padrao" <?php echo e(($product['regra_liberacao'] ?? 'turma-padrao') == 'turma-padrao' ? 'selected' : ''); ?>>Turma Padrão</option>
                                <option value="acesso-gratis" <?php echo e(($product['regra_liberacao'] ?? 'turma-padrao') == 'acesso-gratis' ? 'selected' : ''); ?>>Acesso Grátis</option>
                            </select>
                        </div>
                        <div class="settings-control-item">
                            <label class="settings-control-label">Tempo de Acesso</label>
                            <select class="settings-select-small" id="tempo-acesso">
                                <option value="vitalicio" <?php echo e(($product['tempo_acesso'] ?? 'vitalicio') == 'vitalicio' ? 'selected' : ''); ?>>Acesso vitalício</option>
                                <option value="anos" <?php echo e(($product['tempo_acesso'] ?? 'vitalicio') == 'anos' ? 'selected' : ''); ?>>Anos</option>
                                <option value="meses" <?php echo e(($product['tempo_acesso'] ?? 'vitalicio') == 'meses' ? 'selected' : ''); ?>>Meses</option>
                                <option value="semanas" <?php echo e(($product['tempo_acesso'] ?? 'vitalicio') == 'semanas' ? 'selected' : ''); ?>>Semanas</option>
                                <option value="dias" <?php echo e(($product['tempo_acesso'] ?? 'vitalicio') == 'dias' ? 'selected' : ''); ?>>Dias</option>
                                <option value="horas" <?php echo e(($product['tempo_acesso'] ?? 'vitalicio') == 'horas' ? 'selected' : ''); ?>>Horas</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Card Publicar tudo -->
                <div class="settings-card">
                    <h3 class="settings-card-title">Publicar tudo</h3>
                    <p class="settings-card-description">Publicar Produto, Seções e Conteúdos de uma só vez</p>
                    <button class="settings-card-btn" id="publicar-tudo-btn" <?php echo e(($product['publicar_tudo'] ?? false) ? 'style="background-color: #10b981;"' : ''); ?>>
                        <i class="fas fa-globe"></i>
                        Publicar tudo
                    </button>
                </div>

                <!-- Card Oferta -->
                <div class="settings-card">
                    <h3 class="settings-card-title">Oferta</h3>
                    
                    <div class="settings-card-field">
                        <p class="settings-card-description">Caso um usuário não tenha acesso a esse produto, ele será redirecionado para essa URL.</p>
                        <div class="settings-field-group">
                            <label class="settings-field-label">URL de Oferta</label>
                            <input type="url" class="settings-field-input" id="url-oferta" value="<?php echo e($product['url_oferta'] ?? ''); ?>" placeholder="https://exemplo.com/oferta">
                        </div>
                    </div>

                    <div class="settings-card-field">
                        <p class="settings-card-description">Caso o aluno venha a comprar a oferta, qual entrega ele receberá?</p>
                        <div class="settings-field-group">
                            <label class="settings-field-label">Entrega esperada</label>
                            <select class="settings-field-select" id="entrega-esperada">
                                <option value="">Selecione a entrega</option>
                                <option value="produto-atual" <?php echo e(($product['entrega_esperada'] ?? '') == 'produto-atual' ? 'selected' : ''); ?>>Produto atual</option>
                                <option value="produto-diferente" <?php echo e(($product['entrega_esperada'] ?? '') == 'produto-diferente' ? 'selected' : ''); ?>>Produto diferente</option>
                                <option value="acesso-completo" <?php echo e(($product['entrega_esperada'] ?? '') == 'acesso-completo' ? 'selected' : ''); ?>>Acesso completo</option>
                                <option value="bonus-exclusivo" <?php echo e(($product['entrega_esperada'] ?? '') == 'bonus-exclusivo' ? 'selected' : ''); ?>>Bônus exclusivo</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Card Legal -->
                <div class="settings-card">
                    <h3 class="settings-card-title">Legal</h3>
                    <p class="settings-card-description">Você também pode inserir um termo para seus usuários aceitarem ao acessar esse produto pela primeira vez:</p>
                    <button class="settings-card-btn">
                        <i class="fas fa-file-contract"></i>
                        Termo de Aceite Inicial
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>

                <!-- Footer -->
                <div class="settings-footer">
                    <a href="#" class="settings-footer-link">Termos de Uso</a>
                    <a href="#" class="settings-footer-link">Política de Privacidade</a>
                    <a href="#" class="settings-footer-link">Central</a>
                </div>

                <!-- Botões de Ação -->
                <div class="settings-actions">
                    <button class="settings-btn secondary" onclick="resetSettings()">Cancelar</button>
                    <button class="settings-btn primary" onclick="saveSettings()">Salvar Alterações</button>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Adicionar Módulo -->
    <div id="moduleModal" class="modal-overlay">
        <div class="modal">
            <h2 class="modal-title">Adicionar Módulo</h2>
            <form class="modal-form" method="POST" action="<?php echo e(route('produto.modulos.store', $product['id'] ?? 1)); ?>">
                <?php echo csrf_field(); ?>
                <div class="form-group">
                    <label for="moduleName" class="form-label">Nome do Módulo</label>
                    <input type="text" id="moduleName" name="module_name" class="form-input" placeholder="Digite o nome do módulo">
                </div>
                <div class="form-group">
                    <label for="moduleType" class="form-label">Tipo</label>
                    <select id="moduleType" name="module_type" class="form-select" required>
                        <option value="">Selecione o tipo</option>
                        <option value="aula">Aula</option>
                        <option value="prova">Prova</option>
                        <option value="certificado">Certificado</option>
                    </select>
                </div>
                <div class="modal-actions">
                    <button type="button" class="modal-btn cancel" onclick="closeModuleModal()">Cancelar</button>
                    <button type="submit" class="modal-btn save">Adicionar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Nova Aula -->
    <div id="lessonModal" class="modal-overlay">
        <div class="modal">
            <h2 class="modal-title">Adicionar Aula</h2>
            <form class="modal-form" method="POST" action="<?php echo e(route('produto.aulas.store', $product['id'] ?? 1)); ?>" onsubmit="document.getElementById('lessonModal').style.display='none'">
                <?php echo csrf_field(); ?>
                <input type="hidden" id="lessonModuleId" name="modulo_id">
                <div class="form-group">
                    <label class="form-label" for="lessonName">Nome da Aula</label>
                    <input id="lessonName" name="lesson_name" class="form-input" placeholder="Digite o nome da aula" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="lessonType">Tipo</label>
                    <select id="lessonType" name="lesson_type" class="form-select" required>
                        <option value="padrao">Padrão</option>
                        <option value="video">Vídeo</option>
                        <option value="live">Live - Youtube</option>
                    </select>
                </div>
                <div class="modal-actions">
                    <button type="button" class="modal-btn cancel" onclick="closeLessonModal()">Cancelar</button>
                    <button type="submit" class="modal-btn save">Adicionar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModuleModal() {
            document.getElementById('moduleModal').style.display = 'flex';
        }

        function closeModuleModal() {
            document.getElementById('moduleModal').style.display = 'none';
        }

        function toggleStatusDropdown(moduleId) {
            const dropdown = document.getElementById('status-dropdown-' + moduleId);
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        }

        function changeModuleStatus(moduleId, status) {
            // Fecha dropdown visual
            const dd = document.getElementById('status-dropdown-' + moduleId);
            if (dd) dd.style.display = 'none';
            // Envia para o backend para persistir
            postTo(`<?php echo e(route('produto.modulos.update', $product['id'] ?? 1)); ?>` , { module_id: moduleId, status: status });
        }

        // Fechar modal ao clicar fora
        document.getElementById('moduleModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModuleModal();
            }
        });

        // Fechar dropdowns ao clicar fora
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.status-dropdown')) {
                document.querySelectorAll('.status-dropdown-menu').forEach(menu => {
                    menu.style.display = 'none';
                });
            }
        });

        function openLessonModal(moduleId){
            document.getElementById('lessonModuleId').value = moduleId;
            document.getElementById('lessonModal').style.display = 'flex';
        }
        function closeLessonModal(){
            document.getElementById('lessonModal').style.display = 'none';
        }

        // Criar aula e ir direto ao editor (sem modal)
        function createAndOpenLesson(moduleId){
            const form=document.createElement('form');
            form.method='POST';
            form.action='<?php echo e(route('produto.aulas.store', $product['id'] ?? 1)); ?>';
            const token=document.querySelector('meta[name="csrf-token"]')?.content || document.querySelector('input[name="_token"]')?.value;
            const csrf=document.createElement('input'); csrf.type='hidden'; csrf.name='_token'; csrf.value=token; form.appendChild(csrf);
            const m=document.createElement('input'); m.type='hidden'; m.name='modulo_id'; m.value=moduleId; form.appendChild(m);
            const n=document.createElement('input'); n.type='hidden'; n.name='lesson_name'; n.value='Novo conteúdo'; form.appendChild(n);
            const t=document.createElement('input'); t.type='hidden'; t.name='lesson_type'; t.value='padrao'; form.appendChild(t);
            const s=document.createElement('input'); s.type='hidden'; s.name='lesson_status'; s.value='draft'; form.appendChild(s);
            document.body.appendChild(form); form.submit();
        }

        // Kebab menu
        function toggleKebab(button){
            const menu = button.nextElementSibling;
            const isOpen = menu.style.display === 'block';
            document.querySelectorAll('.kebab-menu').forEach(m=>m.style.display='none');
            menu.style.display = isOpen ? 'none' : 'block';
        }
        document.addEventListener('click', (e)=>{
            if(!e.target.closest('.kebab')){
                document.querySelectorAll('.kebab-menu').forEach(m=>m.style.display='none');
            }
        });

        // Placeholders de ações
        function postTo(url, data){
            const form=document.createElement('form');
            form.method='POST'; form.action=url;
            const token=document.querySelector('meta[name="csrf-token"]')?.content || document.querySelector('input[name="_token"]')?.value;
            const csrf=document.createElement('input'); csrf.type='hidden'; csrf.name='_token'; csrf.value=token; form.appendChild(csrf);
            Object.entries(data||{}).forEach(([k,v])=>{const i=document.createElement('input');i.type='hidden';i.name=k;i.value=v;form.appendChild(i);});
            document.body.appendChild(form); form.submit();
        }
        function editModule(id){
            const name=prompt('Novo nome do módulo:');
            if(name!==null){ postTo(`<?php echo e(route('produto.modulos.update', $product['id'] ?? 1)); ?>`, {module_id:id, name}); }
        }
        function duplicateModule(id){ postTo(`<?php echo e(route('produto.modulos.duplicate', $product['id'] ?? 1)); ?>`, {module_id:id}); }
        function moveModule(id){
            const target=prompt('ID do produto de destino:');
            if(target){ postTo(`<?php echo e(route('produto.modulos.move', $product['id'] ?? 1)); ?>`, {module_id:id, target_product_id:target}); }
        }
        function deleteModule(id){ if(confirm('Deletar este módulo?')) { postTo(`<?php echo e(route('produto.modulos.delete', $product['id'] ?? 1)); ?>`, {module_id:id}); } }

        // Controle das abas
        function showTab(tabName) {
            // Esconder todas as abas
            document.querySelectorAll('.content-list').forEach(tab => {
                tab.style.display = 'none';
            });
            
            // Remover classe active de todas as abas
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Mostrar a aba selecionada
            document.getElementById(tabName + '-tab').style.display = 'block';
            
            // Adicionar classe active à aba clicada
            event.target.classList.add('active');
        }

        // Adicionar event listeners às abas
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.tab');
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const tabName = this.textContent.toLowerCase();
                    const tabMap = {
                        'conteúdo': 'content',
                        'provas': 'provas',
                        'certificado': 'certificado',
                        'exibição': 'exibicao',
                        'gamificação': 'gamificacao',
                        'definições': 'definicoes'
                    };
                    
                    showTab(tabMap[tabName] || 'content');
                });
            });

            // Toggle para produto grátis
            document.getElementById('produto-gratis').addEventListener('change', function() {
                const gratuitoOptions = document.getElementById('gratuito-options');
                if (this.checked) {
                    gratuitoOptions.style.display = 'block';
                } else {
                    gratuitoOptions.style.display = 'none';
                }
            });

            // Botão Publicar tudo
            document.getElementById('publicar-tudo-btn').addEventListener('click', function() {
                publishAll();
            });
        });

        // Função para salvar configurações
        function saveSettings() {
            const produtoId = <?php echo e($product['id'] ?? 1); ?>;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '<?php echo e(csrf_token()); ?>';
            
            const data = {
                produto_id: produtoId,
                produto_nome: document.getElementById('produto-nome').value,
                produto_titulo: document.getElementById('produto-nome').value, // Usando o mesmo valor por enquanto
                formato: document.getElementById('formato').value,
                produto_gratis: document.getElementById('produto-gratis').checked,
                regra_liberacao: document.getElementById('regra-liberacao').value,
                tempo_acesso: document.getElementById('tempo-acesso').value,
                publicar_tudo: document.getElementById('publicar-tudo-btn').style.backgroundColor === 'rgb(16, 185, 129)',
                url_oferta: document.getElementById('url-oferta').value,
                entrega_esperada: document.getElementById('entrega-esperada').value,
                _token: csrfToken
            };

            fetch('/produto/settings', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    alert('Configurações salvas com sucesso!');
                } else {
                    alert('Erro ao salvar: ' + result.message);
                }
            })
            .catch(error => {
                alert('Erro na requisição: ' + error.message);
            });
        }

        // Função para resetar configurações
        function resetSettings() {
            if (confirm('Deseja descartar as alterações não salvas?')) {
                window.location.reload();
            }
        }

        // Função para publicar tudo
        function publishAll() {
            const produtoId = <?php echo e($product['id'] ?? 1); ?>;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '<?php echo e(csrf_token()); ?>';
            
            if (confirm('Deseja publicar o produto e todos os seus conteúdos?')) {
                fetch('/produto/publish-all', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        produto_id: produtoId,
                        _token: csrfToken
                    })
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        alert('Produto publicado com sucesso!');
                        document.getElementById('publicar-tudo-btn').style.backgroundColor = '#10b981';
                    } else {
                        alert('Erro ao publicar: ' + result.message);
                    }
                })
                .catch(error => {
                    alert('Erro na requisição: ' + error.message);
                });
            }
        }

        // Funções para aba Exibição
        function uploadImage(input) {
            const file = input.files[0];
            if (!file) return;

            // Validar tamanho (2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('Arquivo muito grande. Máximo 2MB.');
                return;
            }

            // Validar tipo
            if (!file.type.match('image/(jpeg|png)')) {
                alert('Formato inválido. Use JPG ou PNG.');
                return;
            }

            // Preview da imagem
            const reader = new FileReader();
            reader.onload = function(e) {
                const placeholder = document.getElementById('image-placeholder');
                placeholder.innerHTML = `<img src="${e.target.result}" alt="Preview" class="settings-image-preview">`;
            };
            reader.readAsDataURL(file);

            // Upload para servidor
            const formData = new FormData();
            formData.append('image', file);
            formData.append('produto_id', <?php echo e($product['id'] ?? 1); ?>);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '<?php echo e(csrf_token()); ?>');

            fetch('/produto/upload-thumbnail', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    alert('Imagem enviada com sucesso!');
                } else {
                    alert('Erro ao enviar imagem: ' + result.message);
                }
            })
            .catch(error => {
                alert('Erro na requisição: ' + error.message);
            });
        }

        function removeImage() {
            if (confirm('Deseja remover a imagem?')) {
                const placeholder = document.getElementById('image-placeholder');
                placeholder.innerHTML = '<i class="fas fa-file-image"></i>';
                
                // Remover do servidor
                const produtoId = <?php echo e($product['id'] ?? 1); ?>;
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '<?php echo e(csrf_token()); ?>';
                
                fetch('/produto/remove-thumbnail', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        produto_id: produtoId,
                        _token: csrfToken
                    })
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        alert('Imagem removida com sucesso!');
                    } else {
                        alert('Erro ao remover imagem: ' + result.message);
                    }
                })
                .catch(error => {
                    alert('Erro na requisição: ' + error.message);
                });
            }
        }

        function saveExibicaoSettings() {
            const produtoId = <?php echo e($product['id'] ?? 1); ?>;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '<?php echo e(csrf_token()); ?>';

            const exibicao = {
                ocultar_barra_secoes: document.getElementById('cfg-ocultar-barra')?.checked || false,
                exibir_progresso: document.getElementById('cfg-exibir-progresso')?.checked || false,
                exibir_indices: document.getElementById('cfg-exibir-indices')?.checked || false,
                lista_modulos_reduzida: document.getElementById('cfg-lista-reduzida')?.checked || false,
                marcar_como_visto: {
                    ativar: document.getElementById('cfg-marcar-visto')?.checked || false,
                    ocultar_apos_progresso: document.getElementById('cfg-ocultar-apos-progresso')?.checked || false,
                    tempo_progresso: parseInt(document.getElementById('cfg-tempo-progresso')?.value || '30', 10)
                },
                navegacao: {
                    tipo: document.getElementById('cfg-nav-tipo')?.value || 'miniatura',
                    exibir_titulo: document.getElementById('cfg-nav-exibir-titulo')?.checked ?? true
                },
                proximo_produto: {
                    texto: document.getElementById('cfg-proximo-texto')?.value || '',
                    produto: document.getElementById('cfg-proximo-produto')?.value || ''
                },
                alias_conteudos: {
                    plural: document.getElementById('cfg-alias-plural')?.value || 'aulas',
                    singular: document.getElementById('cfg-alias-singular')?.value || 'aula'
                },
                modo_teatro_padrao: document.getElementById('cfg-teatro-padrao')?.checked || false,
                video_em_destaque: document.getElementById('cfg-video-destaque')?.checked || false
            };

            const data = {
                produto_id: produtoId,
                cor_destaque: document.getElementById('cor-destaque').value,
                configuracoes_exibicao: JSON.stringify(exibicao),
                _token: csrfToken
            };

            console.log('Enviando dados:', data); // Debug

            fetch('/produto/settings', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(response => {
                console.log('Response status:', response.status); // Debug
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(result => {
                console.log('Result:', result); // Debug
                if (result.success) {
                    alert('Configurações de exibição salvas com sucesso!');
                } else {
                    alert('Erro ao salvar: ' + result.message);
                }
            })
            .catch(error => {
                console.error('Erro completo:', error); // Debug
                alert('Erro na requisição: ' + error.message);
            });
        }

        function resetExibicaoSettings() {
            if (confirm('Deseja descartar as alterações não salvas?')) {
                window.location.reload();
            }
        }

        // Funções para Certificado
        function saveCertificadoSettings() {
            const produtoId = <?php echo e($product['id'] ?? 1); ?>;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '<?php echo e(csrf_token()); ?>';
            
            const data = {
                produto_id: produtoId,
                certificado_ativo: document.getElementById('certificado-ativo').checked,
                _token: csrfToken
            };

            console.log('Enviando dados do certificado:', data);
            
            fetch('/produto/settings', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(result => {
                console.log('Result:', result);
                if (result.success) {
                    alert('Configurações de certificado salvas com sucesso!');
                } else {
                    alert('Erro ao salvar: ' + result.message);
                }
            })
            .catch(error => {
                console.error('Erro completo:', error);
                alert('Erro na requisição: ' + error.message);
            });
        }

        function resetCertificadoSettings() {
            if (confirm('Deseja descartar as alterações não salvas?')) {
                window.location.reload();
            }
        }
    </script>
</body>
<script>
function openThumbUploader(e, id){
    if(e){ e.preventDefault(); e.stopPropagation(); }
    var input = document.getElementById('thumb-input-' + id);
    if(input){ input.click(); }
}
</script>
</html>
<?php /**PATH C:\Users\oem\OneDrive\Área de Trabalho\saberon2\resources\views\admin\produto-detalhes.blade.php ENDPATH**/ ?>