

<?php $__env->startSection('title', 'Vitrines - Saber ON'); ?>

<?php $__env->startSection('content'); ?>
<div class="main-content">
    <?php if(session('success')): ?>
    <div class="alert success" style="background:#063;border:1px solid #0a4;color:#c8facc;padding:.75rem 1rem;border-radius:8px;margin-bottom:1rem;">
        <?php echo e(session('success')); ?>

    </div>
    <?php endif; ?>
    
    <?php if(session('error')): ?>
    <div class="alert error" style="background:#3b0b0b;border:1px solid #6b1f1f;color:#ffc5c5;padding:.75rem 1rem;border-radius:8px;margin-bottom:1rem;">
        <?php echo e(session('error')); ?>

    </div>
    <?php endif; ?>

    <div class="page-header">
        <h1 class="page-title">Vitrines</h1>
        <button class="new-showcase-btn" id="btnNovaVitrine" type="button" onclick="openNovaVitrineModal()">
            <i class="fas fa-plus"></i>
            Nova Vitrine
        </button>
    </div>

    <div class="tabs">
        <button class="tab active" id="tab-produtos" type="button" onclick="switchTab('produtos', this)">Produtos</button>
        <button class="tab" id="tab-entregas" type="button" onclick="switchTab('entregas', this)">Entregas</button>
    </div>

    <?php if(isset($vitrines) && is_array($vitrines)): ?>
        <?php $__currentLoopData = $vitrines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vitrine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="showcase-section" data-vitrine-id="<?php echo e($vitrine['id'] ?? 0); ?>">
            <div class="section-header">
                <div class="section-left">
                    <i class="fas fa-grip-vertical drag-handle" title="Mover"></i>
                    <i class="fas fa-chevron-down expand-icon" title="Expandir"></i>
                    <h2 class="section-title"><?php echo e($vitrine['name'] ?? 'Vitrine sem nome'); ?></h2>
                </div>
                <div class="section-right">
                    <div class="status-dropdown">
                        <button class="status-btn <?php echo e($vitrine['status'] ?? 'draft'); ?>" data-item-id="<?php echo e($vitrine['id'] ?? 0); ?>" data-item-type="vitrine" type="button" onclick="toggleDropdown(this)">
                            <i class="fas <?php echo e(($vitrine['status'] ?? '') == 'published' ? 'fa-globe' : (($vitrine['status'] ?? '') == 'unlisted' ? 'fa-eye-slash' : 'fa-file-alt')); ?>"></i>
                            <?php echo e(ucfirst($vitrine['status'] ?? 'draft')); ?>

                        </button>
                        <div class="dropdown-menu">
                            <button class="dropdown-item" type="button" onclick="changeStatus(this, 'published')">
                                <i class="fas fa-globe dropdown-icon published"></i>
                                Publicado
                            </button>
                            <button class="dropdown-item" type="button" onclick="changeStatus(this, 'draft')">
                                <i class="fas fa-file-alt dropdown-icon draft"></i>
                                Rascunho
                            </button>
                            <button class="dropdown-item" type="button" onclick="changeStatus(this, 'unlisted')">
                                <i class="fas fa-eye-slash dropdown-icon unlisted"></i>
                                Não listado
                            </button>
                            <button class="dropdown-item" type="button" onclick="changeStatus(this, 'hidden')">
                                <i class="fas fa-eye-slash dropdown-icon hidden"></i>
                                Oculto
                            </button>
                            <div class="dropdown-separator"></div>
                            <button class="dropdown-item publish-all" type="button" onclick="publishAll()">
                                Publicar tudo
                            </button>
                        </div>
                    </div>
                    <div class="more-options-dropdown">
                        <button class="more-options" data-vitrine-id="<?php echo e($vitrine['id'] ?? 0); ?>" type="button" onclick="toggleVitrineMenu(event, <?php echo e($vitrine['id'] ?? 0); ?>)">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <div class="more-options-menu" id="vitrine-menu-<?php echo e($vitrine['id'] ?? 0); ?>" style="display: none;">
                            <button class="more-options-item" type="button" onclick="editVitrine(<?php echo e($vitrine['id'] ?? 0); ?>)">
                                <i class="fas fa-edit"></i>
                                Editar
                            </button>
                            <button class="more-options-item" type="button" onclick="duplicateVitrine(<?php echo e($vitrine['id'] ?? 0); ?>)">
                                <i class="fas fa-copy"></i>
                                Duplicar
                            </button>
                            <div class="dropdown-separator"></div>
                            <button class="more-options-item delete" type="button" onclick="deleteVitrine(<?php echo e($vitrine['id'] ?? 0); ?>)">
                                <i class="fas fa-trash"></i>
                                Deletar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="content-items">
                <?php if(isset($vitrine['products']) && is_array($vitrine['products'])): ?>
                    <?php $__currentLoopData = $vitrine['products']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="content-item" data-produto-id="<?php echo e($product['id'] ?? 0); ?>">
                        <i class="fas fa-grip-vertical drag-handle"></i>
                        <div class="item-thumbnail">
                            <?php if(!empty($product['miniatura_url'] ?? '')): ?>
                                <img src="<?php echo e($product['miniatura_url']); ?>" alt="<?php echo e($product['name'] ?? 'Produto'); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 0.5rem;">
                            <?php else: ?>
                                <i class="fas fa-box"></i>
                            <?php endif; ?>
                        </div>
                        <div class="item-info">
                            <div class="item-title"><?php echo e($product['name'] ?? 'Produto sem nome'); ?></div>
                            <div class="item-subtitle"><?php echo e($product['type'] ?? 'Tipo não definido'); ?></div>
                        </div>
                        <div class="item-stats">
                            <div class="stats-number"><?php echo e($product['content_count'] ?? 0); ?></div>
                            <div class="stats-label">conteúdos</div>
                        </div>
                        <div class="item-badges">
                            <?php if(($vitrine['id'] ?? 0) == 1): ?>
                            <div class="free-badge">
                                <i class="fas fa-gift"></i>
                                Grátis
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="item-actions">
                            <div class="status-dropdown">
                                <button class="status-btn <?php echo e($product['status'] ?? 'draft'); ?>" data-item-id="<?php echo e($product['id'] ?? 0); ?>" data-item-type="produto" type="button" onclick="toggleDropdown(this)">
                                    <i class="fas <?php echo e(($product['status'] ?? '') == 'published' ? 'fa-globe' : (($product['status'] ?? '') == 'unlisted' ? 'fa-eye-slash' : 'fa-file-alt')); ?>"></i>
                                    <?php echo e(ucfirst($product['status'] ?? 'draft')); ?>

                                </button>
                                <div class="dropdown-menu">
                                    <button class="dropdown-item" type="button" onclick="changeStatus(this, 'draft')">
                                        <i class="fas fa-file-alt dropdown-icon draft"></i>
                                        Rascunho
                                    </button>
                                    <button class="dropdown-item" type="button" onclick="changeStatus(this, 'unlisted')">
                                        <i class="fas fa-eye-slash dropdown-icon unlisted"></i>
                                        Não listado
                                    </button>
                                    <button class="dropdown-item" type="button" onclick="changeStatus(this, 'hidden')">
                                        <i class="fas fa-eye-slash dropdown-icon hidden"></i>
                                        Oculto
                                    </button>
                                    <div class="dropdown-separator"></div>
                                    <button class="dropdown-item publish-all" onclick="publishAll()">
                                        Publicar tudo
                                    </button>
                                </div>
                            </div>
                            <div class="more-options-dropdown">
                                <button class="more-options" data-produto-id="<?php echo e($product['id'] ?? 0); ?>" type="button" onclick="toggleMenu(<?php echo e($product['id'] ?? 0); ?>); event.stopPropagation();">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <div class="more-options-menu" id="menu-<?php echo e($product['id'] ?? 0); ?>" style="display: none;">
                                    <button class="more-options-item" type="button" onclick="openProvas(<?php echo e($product['id'] ?? 0); ?>)">
                                        <i class="fas fa-clipboard-list"></i>
                                        Provas
                                    </button>
                                    <button class="more-options-item" type="button" onclick="openCertificado(<?php echo e($product['id'] ?? 0); ?>)">
                                        <i class="fas fa-certificate"></i>
                                        Certificado
                                    </button>
                                    <button class="more-options-item" type="button" onclick="openExibicao(<?php echo e($product['id'] ?? 0); ?>)">
                                        <i class="fas fa-eye"></i>
                                        Exibição
                                    </button>
                                    <button class="more-options-item" type="button" onclick="openDefinicoes(<?php echo e($product['id'] ?? 0); ?>)">
                                        <i class="fas fa-cog"></i>
                                        Definições
                                    </button>
                                    <div class="dropdown-separator"></div>
                                    <button class="more-options-item" type="button" onclick="duplicarProduto(<?php echo e($product['id'] ?? 0); ?>)">
                                        <i class="fas fa-copy"></i>
                                        Duplicar
                                    </button>
                                    <button class="more-options-item delete" type="button" onclick="deletarProduto(<?php echo e($product['id'] ?? 0); ?>)">
                                        <i class="fas fa-trash"></i>
                                        Deletar
                                    </button>
                                </div>
                            </div>
                            <i class="fas fa-chevron-right view-icon" title="Abrir" onclick="visualizarProduto(<?php echo e($product['id'] ?? 0); ?>); event.stopPropagation();"></i>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
                
                <button class="new-product-btn" type="button" onclick="newProduct(<?php echo e($vitrine['id'] ?? 0); ?>)">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php else: ?>
    <div class="showcase-section">
        <div class="section-header">
            <h2 class="section-title">Nenhuma vitrine encontrada</h2>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Modal de Adicionar Vitrine -->
<div id="addShowcaseModal" class="modal-overlay">
    <div class="modal">
        <h2 class="modal-title">Adicionar Vitrine</h2>
        <form class="modal-form" id="addShowcaseForm" method="POST">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="action" value="create_vitrine">
            <div class="form-group">
                <label for="showcaseName" class="form-label">Nome</label>
                <input type="text" id="showcaseName" name="nome" class="form-input" placeholder="Digite o nome da vitrine" required>
            </div>
            <div class="modal-actions">
                <button type="button" id="btnCancelShowcase" class="modal-btn cancel">Cancelar</button>
                <button type="submit" class="modal-btn save">Salvar & Continuar</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal de Adicionar Produto -->
<div id="addProductModal" class="modal-overlay">
    <div class="modal">
        <h2 class="modal-title">Adicionar Produto</h2>
        <form class="modal-form" id="addProductForm" method="POST" action="<?php echo e(route('vitrines.products.store')); ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="vitrine_id" id="productVitrineId">
            <div class="form-group">
                <label for="productName" class="form-label">Nome</label>
                <input type="text" id="productName" name="produto_nome" class="form-input" placeholder="Digite o nome do produto" required>
            </div>
            <div class="modal-actions">
                <button type="button" class="modal-btn cancel" onclick="closeProductModal()">Cancelar</button>
                <button type="submit" class="modal-btn save">Adicionar</button>
            </div>
        </form>
    </div>
</div>

<a href="https://wa.me/5511999999999" target="_blank" class="whatsapp-float">
    <i class="fab fa-whatsapp"></i>
</a>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
/* Vitrines CSS Original */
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

/* Main Content */
.main-content {
    max-width: 1400px;
    margin: 0 auto;
    padding: 2rem;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.page-title {
    font-size: 2rem;
    font-weight: bold;
    color: white;
}

.new-showcase-btn {
    background: #3b82f6;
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

.new-showcase-btn:hover {
    background: #ff5a8a;
    transform: translateY(-2px);
}

/* Tabs */
.tabs {
    display: flex;
    gap: 2rem;
    margin-bottom: 2rem;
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
    left: 0;
    right: 0;
    bottom: -1px;
    height: 2px;
    background: #3bbcf2;
}

/* Showcase Sections */
.showcase-section {
    background-color: #1a1a1a;
    border-radius: 0.75rem;
    margin-bottom: 1.5rem;
    border: 1px solid #374151;
    overflow: visible;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    border-bottom: 1px solid #374151;
    position: relative;
    z-index: 1;
}

.section-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.drag-handle {
    color: #9ca3af;
    cursor: grab;
    font-size: 1.125rem;
}

.expand-icon {
    color: #9ca3af;
    cursor: pointer;
    font-size: 1rem;
}

.section-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: white;
}

.section-right {
    display: flex;
    align-items: center;
    gap: 1rem;
    position: relative;
    z-index: 2;
}

.status-btn {
    border: none;
    border-radius: 0.375rem;
    padding: 0.5rem 1rem;
    font-weight: 500;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.2s;
    position: relative;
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

.status-btn.published {
    background-color: #10b981;
    color: white;
}

.status-btn.unlisted {
    background-color: #f59e0b;
    color: white;
}

.status-btn.draft {
    background-color: #6b7280;
    color: white;
}

.status-btn.hidden {
    background-color: #ef4444;
    color: white;
}

/* Dropdown Styles */
.status-dropdown {
    position: relative;
    display: inline-block;
}

.dropdown-menu {
    position: absolute;
    top: 100%;
    left: 0;
    background-color: #1a1a1a;
    border: 1px solid #374151;
    border-radius: 0.5rem;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    z-index: 1000;
    min-width: 150px;
    display: none;
    overflow: hidden;
}

.dropdown-menu.active {
    display: block;
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    color: white;
    cursor: pointer;
    transition: background-color 0.2s;
    font-size: 0.875rem;
    border: none;
    background: none;
    width: 100%;
    text-align: left;
}

.dropdown-item:hover {
    background-color: #374151;
}

.dropdown-icon {
    width: 16px;
    height: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.dropdown-icon.published {
    color: #10b981;
}

.dropdown-icon.draft {
    color: #6b7280;
}

.dropdown-icon.unlisted {
    color: #f59e0b;
}

.dropdown-icon.hidden {
    color: #ef4444;
}

.dropdown-separator {
    height: 1px;
    background-color: #374151;
    margin: 0.5rem 0;
}

.dropdown-item.publish-all {
    color: #ff6b9d;
    font-weight: 500;
}

.dropdown-item.publish-all:hover {
    background-color: #374151;
}

/* More Options */
.more-options-dropdown {
    position: relative;
    display: inline-block;
    z-index: 99998;
}

.more-options {
    background: #374151;
    border: none;
    color: #9ca3af;
    padding: 0.5rem;
    border-radius: 0.375rem;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 2rem;
    height: 2rem;
    font-size: 1rem;
}

.more-options:hover {
    background: #4b5563;
    color: #d1d5db;
}

.more-options-menu {
    position: absolute;
    top: 100%;
    right: 0;
    background: #1f2937;
    border: 1px solid #374151;
    border-radius: 0.5rem;
    padding: 0.5rem 0;
    min-width: 180px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    z-index: 99999;
    display: none;
}

.section-right .more-options-menu {
    top: auto;
    bottom: 100%;
    margin-bottom: 0.5rem;
    z-index: 99999;
}

.section-right .more-options-dropdown {
    z-index: 99998;
}

.more-options-menu.active {
    display: block;
}

.more-options-item {
    width: 100%;
    background: none;
    border: none;
    color: #d1d5db;
    padding: 0.75rem 1rem;
    text-align: left;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.875rem;
}

.more-options-item:hover {
    background: #374151;
    color: #ffffff;
}

.more-options-item.delete {
    color: #ef4444;
}

.more-options-item.delete:hover {
    background: #dc2626;
    color: #ffffff;
}

.more-options-item i {
    width: 1rem;
    text-align: center;
}

/* Content Items */
.content-items {
    padding: 1.5rem;
}

.content-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background-color: #111827;
    border-radius: 0.5rem;
    margin-bottom: 1rem;
    border: 1px solid #374151;
    position: relative;
    z-index: 1;
}

.content-item:last-child {
    margin-bottom: 0;
}

.item-thumbnail {
    width: 48px;
    height: 48px;
    background-color: #374151;
    border-radius: 0.375rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #9ca3af;
    font-size: 1.25rem;
}

.item-info {
    flex: 1;
}

.item-title {
    font-weight: 600;
    color: white;
    margin-bottom: 0.25rem;
}

.item-subtitle {
    font-size: 0.875rem;
    color: #9ca3af;
}

.item-stats {
    text-align: center;
    margin: 0 1rem;
}

.stats-number {
    font-size: 1.5rem;
    font-weight: bold;
    color: white;
}

.stats-label {
    font-size: 0.875rem;
    color: #9ca3af;
}

.item-badges {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.free-badge {
    background-color: #374151;
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 1rem;
    font-size: 0.75rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.item-actions {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    position: relative;
    z-index: 99997;
}

.view-icon {
    color: #9ca3af;
    cursor: pointer;
    font-size: 1.125rem;
    transition: all 0.2s;
}

.view-icon:hover {
    color: #60a5fa;
    transform: scale(1.1);
}

.new-product-btn {
    background: #3bbcf2;
    border: none;
    border-radius: 50%;
    width: 48px;
    height: 48px;
    color: white;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    margin-left: auto;
    transition: all 0.2s;
}

.new-product-btn:hover {
    background: #1ea6e0;
    transform: scale(1.05);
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

/* Modal Styles */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.7);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}

.modal-overlay.active {
    display: flex;
}

.modal {
    background-color: #1a1a1a;
    border-radius: 0.75rem;
    padding: 2rem;
    width: 90%;
    max-width: 500px;
    border: 1px solid #374151;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.modal-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: white;
    margin-bottom: 1.5rem;
}

.modal-form {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-label {
    font-size: 0.875rem;
    font-weight: 500;
    color: white;
}

.form-input {
    background-color: #374151;
    border: 1px solid #4b5563;
    border-radius: 0.5rem;
    padding: 0.75rem 1rem;
    color: white;
    font-size: 0.875rem;
    transition: border-color 0.2s;
}

.form-input:focus {
    outline: none;
    border-color: #3b82f6;
}

.form-input::placeholder {
    color: #9ca3af;
}

.modal-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    margin-top: 1.5rem;
}

.modal-btn {
    border: none;
    border-radius: 2rem;
    padding: 0.75rem 1.5rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s;
    font-size: 0.875rem;
}

.modal-btn.cancel {
    background-color: #374151;
    color: white;
}

.modal-btn.cancel:hover {
    background-color: #4b5563;
}

.modal-btn.save {
    background-color: #3b82f6;
    color: white;
}

.modal-btn.save:hover {
    background-color: #2563eb;
}

/* Responsive */
@media (max-width: 768px) {
    .main-content {
        padding: 1rem;
    }

    .page-header {
        flex-direction: column;
        gap: 1rem;
        align-items: flex-start;
    }

    .content-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }

    .item-badges {
        flex-direction: column;
        align-items: flex-start;
    }

    .modal {
        margin: 1rem;
        padding: 1.5rem;
    }

    .modal-actions {
        flex-direction: column;
    }

    .modal-btn {
        width: 100%;
    }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Funcionalidade das abas
function switchTab(tabName, el) {
    try {
        console.log('switchTab chamada com:', tabName, el);
        
        // Remove active de todas as abas
        document.querySelectorAll('.tab').forEach(tab => {
            tab.classList.remove('active');
        });
        
        // Adiciona active na aba clicada
        if (el) { 
            el.classList.add('active');
            console.log('Classe active adicionada ao elemento:', el);
        }
        
        // Redireciona conforme a aba
        if (tabName === 'entregas') {
            console.log('Redirecionando para entregas');
            window.location.href = '/entregas';
            return;
        }
        if (tabName === 'produtos') {
            console.log('Já estamos na página de produtos');
            return;
        }
        
        console.log(`Aba "${tabName}" clicada - nenhuma ação definida`);
    } catch(e) {
        console.error('Erro em switchTab:', e);
        alert('Erro ao trocar de aba: ' + e.message);
    }
}

// Função para nova vitrine
function openNovaVitrineModal(e) {
    try {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        const modal = document.getElementById('addShowcaseModal');
        const input = document.getElementById('showcaseName');
        if (modal) {
            modal.classList.add('active');
            if (input) {
                setTimeout(() => input.focus(), 100);
            }
        }
    } catch(e) {
        console.error('Erro ao abrir modal Nova Vitrine:', e);
    }
}

// Função para fechar modal
function closeModal() {
    document.getElementById('addShowcaseModal').classList.remove('active');
    document.getElementById('addShowcaseForm').reset();
}

// Função para novo produto
function newProduct(vitrineId) {
    const vitId = document.getElementById('productVitrineId');
    if (!vitId) return;
    vitId.value = vitrineId;
    const modal = document.getElementById('addProductModal');
    if (modal) modal.classList.add('active');
    const input = document.getElementById('productName');
    if (input) input.focus();
}

// Função para fechar modal de produto
function closeProductModal() {
    document.getElementById('addProductModal').classList.remove('active');
    document.getElementById('addProductForm').reset();
}

// Funcionalidade do dropdown de status
function toggleDropdown(button) {
    try {
        if (!button) {
            console.warn('toggleDropdown: botão não encontrado');
            return;
        }
        
        // Fechar todos os outros dropdowns
        document.querySelectorAll('.dropdown-menu').forEach(menu => { 
            if (menu !== button.nextElementSibling) {
                menu.classList.remove('active'); 
            }
        });
        
        // Fechar todos os menus de mais opções
        document.querySelectorAll('.more-options-menu').forEach(menu => {
            menu.style.display = 'none';
            menu.classList.remove('active');
        });
        
        // Toggle do dropdown atual
        const dropdown = button.nextElementSibling; 
        if (dropdown && dropdown.classList.contains('dropdown-menu')) {
            dropdown.classList.toggle('active');
        } else {
            console.warn('toggleDropdown: dropdown menu não encontrado');
        }
    } catch(e) {
        console.error('Erro em toggleDropdown:', e);
    }
}

function changeStatus(button, newStatus) {
    const dropdown = button.closest('.dropdown-menu');
    const statusBtn = dropdown.previousElementSibling;
    const statusText = button.textContent.trim();
    
    // Obter dados do botão
    const itemId = statusBtn.getAttribute('data-item-id');
    const itemType = statusBtn.getAttribute('data-item-type');
    
    // Atualizar o botão principal
    statusBtn.className = `status-btn ${newStatus}`;
    statusBtn.innerHTML = `
        <i class="fas ${getStatusIcon(newStatus)}"></i>
        ${statusText}
    `;
    
    // Fechar o dropdown
    dropdown.classList.remove('active');
    
    // Persistir no backend usando AJAX
    const url = itemType === 'vitrine'
        ? `<?php echo e(url('/vitrines')); ?>/${itemId}/status`
        : `<?php echo e(url('/vitrines/products')); ?>/${itemId}/status`;
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '<?php echo e(csrf_token()); ?>';
    
    // Usar fetch para enviar a requisição
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': csrfToken
        },
        body: `_token=${csrfToken}&status=${newStatus}`
    })
    .then(response => {
        if (response.ok) {
            // Recarregar a página para mostrar o status atualizado
            window.location.reload();
        } else {
            alert('Erro ao atualizar status. Tente novamente.');
        }
    })
    .catch(error => {
        alert('Erro na requisição. Tente novamente.');
    });
}

function getStatusIcon(status) {
    const icons = {
        'published': 'fa-globe',
        'draft': 'fa-file-alt',
        'unlisted': 'fa-eye-slash',
        'hidden': 'fa-eye-slash'
    };
    return icons[status] || 'fa-circle';
}

// Função para publicar tudo
function publishAll() {
    if (confirm('Tem certeza que deseja publicar todos os itens desta vitrine?')) {
        // Alterar todos os botões de status para "Publicado"
        document.querySelectorAll('.status-btn').forEach(btn => {
            const itemId = btn.getAttribute('data-item-id');
            const itemType = btn.getAttribute('data-item-type');
            
            if (itemId && itemType) {
                // Atualizar visualmente
                btn.className = 'status-btn published';
                btn.innerHTML = `
                    <i class="fas fa-globe"></i>
                    Publicado
                `;
            }
        });
        
        // Fechar todos os dropdowns
        document.querySelectorAll('.dropdown-menu').forEach(menu => {
            menu.classList.remove('active');
        });
        
        alert('Todos os itens foram publicados com sucesso!');
        console.log('Todos os itens foram publicados');
    }
}

// Toggle do menu
function toggleMenu(produtoId) {
    try {
        if (!produtoId) {
            console.warn('toggleMenu: produtoId não fornecido');
            return;
        }
        
        // Fechar menus e dropdowns antes
        document.querySelectorAll('.more-options-menu').forEach(m => { 
            m.style.display = 'none'; 
            m.classList.remove('active'); 
        });
        document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('active'));
        
        const menu = document.getElementById('menu-' + produtoId);
        if (!menu) {
            console.warn('toggleMenu: menu não encontrado para produto', produtoId);
            return;
        }
        
        const visible = menu.style.display === 'block' || menu.classList.contains('active');
        if (visible) { 
            menu.style.display = 'none'; 
            menu.classList.remove('active'); 
        } else { 
            menu.style.display = 'block'; 
            menu.classList.add('active'); 
        }
    } catch(e) {
        console.error('Erro em toggleMenu:', e);
    }
}

// Funções para as opções do menu
function openProvas(produtoId) {
    console.log('Abrindo provas para produto:', produtoId);
    // window.location.href = `/produto-detalhes?id=${produtoId}&tab=provas`;
}

function openCertificado(produtoId) {
    console.log('Abrindo certificado para produto:', produtoId);
    // window.location.href = `/produto-detalhes?id=${produtoId}&tab=certificado`;
}

function openExibicao(produtoId) {
    console.log('Abrindo exibição para produto:', produtoId);
    // window.location.href = `/produto-detalhes?id=${produtoId}&tab=exibicao`;
}

function openDefinicoes(produtoId) {
    console.log('Abrindo definições para produto:', produtoId);
    // window.location.href = `/produto-detalhes?id=${produtoId}&tab=definicoes`;
}

function duplicarProduto(produtoId) {
    if (confirm(`Tem certeza que deseja duplicar este produto?`)) {
        console.log('Duplicando produto:', produtoId);
        // Implementar duplicação
    }
}

function deletarProduto(produtoId) {
    if (confirm(`Tem certeza que deseja deletar este produto? Esta ação não pode ser desfeita.`)) {
        console.log('Deletando produto:', produtoId);
        // Implementar exclusão
    }
}

// Funções para o menu das vitrines
function toggleVitrineMenu(e, vitrineId) {
    try {
        if (e) { e.preventDefault(); e.stopPropagation(); }
        
        // Fechar todos os outros menus
        document.querySelectorAll('.more-options-menu').forEach(menu => {
            menu.style.display = 'none';
            menu.classList.remove('active');
        });
        
        // Fechar todos os dropdowns de status
        document.querySelectorAll('.dropdown-menu').forEach(menu => {
            menu.classList.remove('active');
        });
        
        // Encontrar o botão e o menu associado (preferir nextElementSibling para evitar erros de ID)
        const btn = (e && (e.currentTarget || e.target.closest('.more-options'))) || null;
        const menu = btn ? btn.nextElementSibling : document.getElementById('vitrine-menu-' + vitrineId);
        
        if (menu) {
            const visible = menu.style.display === 'block' || menu.classList.contains('active');
            if (visible) {
                menu.style.display = 'none';
                menu.classList.remove('active');
            } else {
                menu.style.display = 'block';
                menu.classList.add('active');
            }
        } else {
            console.warn('toggleVitrineMenu: menu não encontrado');
        }
    } catch(e) {
        console.error('Erro em toggleVitrineMenu:', e);
    }
}

function editVitrine(vitrineId) {
    console.log('editVitrine chamada para ID:', vitrineId);
    alert(`Editando vitrine ID: ${vitrineId}`);
}

function duplicateVitrine(vitrineId) {
    console.log('duplicateVitrine chamada para ID:', vitrineId);
    if (confirm(`Tem certeza que deseja duplicar esta vitrine?`)) {
        console.log('Duplicando vitrine:', vitrineId);
        // Implementar duplicação
    }
}

function deleteVitrine(vitrineId) {
    console.log('deleteVitrine chamada para ID:', vitrineId);
    if (confirm(`Tem certeza que deseja deletar esta vitrine? Esta ação não pode ser desfeita e todos os produtos serão removidos.`)) {
        console.log('Deletando vitrine:', vitrineId);
        // Implementar exclusão
    }
}

// Função para visualizar produto
function visualizarProduto(produtoId) {
    console.log('Visualizando produto ID:', produtoId);
    window.location.href = `/produto-detalhes/${produtoId}`;
}

// Delegar expand/contrair
document.addEventListener('click', function(e){
    const icon = e.target.closest('.expand-icon');
    if (icon) {
        e.preventDefault();
        const section = icon.closest('.showcase-section');
        if (section) {
            const list = section.querySelector('.content-items');
            if (list) { 
                list.style.display = (list.style.display==='none'?'':'none'); 
            }
        }
    }
});

// Fechar modal ao clicar fora dele
document.addEventListener('click', function(e){
    const overlay = document.getElementById('addShowcaseModal');
    if (overlay && e.target === overlay) {
        closeModal();
    }
    
    const cancelBtn = document.getElementById('btnCancelShowcase');
    if (cancelBtn && e.target === cancelBtn) {
        e.preventDefault();
        closeModal();
    }
});

// Fechar modal de produto ao clicar fora dele
document.addEventListener('click', function(e){
    const overlay = document.getElementById('addProductModal');
    if (overlay && e.target === overlay) {
        closeProductModal();
    }
});

// Fechar modal com tecla ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
        closeProductModal();
    }
});

// Fechar dropdowns ao clicar fora
document.addEventListener('click', function(e){
    if (!e.target.closest('.status-dropdown')) {
        document.querySelectorAll('.dropdown-menu').forEach(function(menu){ 
            menu.classList.remove('active'); 
        });
    }
    // Não fechar se o clique foi dentro do menu de opções
    if (!e.target.closest('.more-options-dropdown') && !e.target.closest('.more-options-menu')) {
        document.querySelectorAll('.more-options-menu').forEach(function(menu){ 
            menu.style.display='none'; 
            menu.classList.remove('active'); 
        });
    }
});

// Bloquear propagação interna nos botões de três pontos
document.addEventListener('click', function(e){
    const btn = e.target.closest('.more-options');
    if (btn) { 
        e.stopPropagation(); 
    }
}, true);

// Garantir que botões que deveriam ser button não submetam forms
document.querySelectorAll('button').forEach(function(b){
    const type = b.getAttribute('type');
    if (!type) b.setAttribute('type','button');
});

// Garantir que todas as funções estão no escopo global
window.switchTab = switchTab;
window.toggleDropdown = toggleDropdown;
window.toggleMenu = toggleMenu;
window.toggleVitrineMenu = toggleVitrineMenu;
window.visualizarProduto = visualizarProduto;
window.newProduct = newProduct;
window.changeStatus = changeStatus;
window.publishAll = publishAll;
window.duplicarProduto = duplicarProduto;
window.deletarProduto = deletarProduto;
window.editVitrine = editVitrine;
window.duplicateVitrine = duplicateVitrine;
window.deleteVitrine = deleteVitrine;
window.openProvas = openProvas;
window.openCertificado = openCertificado;
window.openExibicao = openExibicao;
window.openDefinicoes = openDefinicoes;
window.openNovaVitrineModal = openNovaVitrineModal;

console.log('Todas as funções foram registradas no escopo global');

// Delegação de clique para o botão de três pontos da vitrine (garantia extra)
document.addEventListener('click', function(e){
    const btn = e.target.closest('.showcase-section .section-right .more-options');
    if (btn) {
        e.preventDefault();
        e.stopPropagation();
        const id = btn.getAttribute('data-vitrine-id');
        toggleVitrineMenu(e, id);
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\oem\OneDrive\Área de Trabalho\saberon2\resources\views\admin\vitrines.blade.php ENDPATH**/ ?>