

<?php $__env->startSection('title', 'Administradores - Configurações'); ?>

<?php $__env->startSection('content'); ?>
<div class="main-content">
    <div class="page-header">
        <div class="page-title">
            <h1>Administradores</h1>
            <p>Gerenciar administradores e permissões do sistema</p>
        </div>
        <div class="page-actions">
            <button class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Novo Administrador
            </button>
        </div>
    </div>

    <div class="content-grid">
        <!-- Lista de Administradores -->
        <div class="content-card">
            <div class="card-header">
                <h3>Administradores Ativos</h3>
                <div class="card-actions">
                    <button class="btn btn-sm btn-secondary">
                        <i class="fas fa-filter"></i>
                        Filtrar
                    </button>
                </div>
            </div>
            <div class="card-content">
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>Email</th>
                                <th>Função</th>
                                <th>Último Acesso</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <div class="user-avatar">A</div>
                                        <span>Admin Principal</span>
                                    </div>
                                </td>
                                <td>admin@saberon.com</td>
                                <td>
                                    <span class="badge badge-primary">Super Admin</span>
                                </td>
                                <td>Hoje, 14:30</td>
                                <td>
                                    <span class="status-badge status-online">Online</span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-secondary" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" title="Desativar">
                                            <i class="fas fa-ban"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Configurações de Permissões -->
        <div class="content-card">
            <div class="card-header">
                <h3>Permissões do Sistema</h3>
            </div>
            <div class="card-content">
                <div class="settings-list">
                    <div class="setting-item">
                        <div class="setting-info">
                            <h4>Gerenciar Usuários</h4>
                            <p>Permitir criação, edição e exclusão de usuários</p>
                        </div>
                        <div class="setting-control">
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="setting-info">
                            <h4>Gerenciar Conteúdo</h4>
                            <p>Permitir criação e edição de produtos e vitrines</p>
                        </div>
                        <div class="setting-control">
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="setting-info">
                            <h4>Acesso a Relatórios</h4>
                            <p>Permitir visualização de relatórios e analytics</p>
                        </div>
                        <div class="setting-control">
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="setting-info">
                            <h4>Configurações do Sistema</h4>
                            <p>Permitir alteração de configurações globais</p>
                        </div>
                        <div class="setting-control">
                            <label class="toggle-switch">
                                <input type="checkbox">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 2rem;
}

.page-title h1 {
    font-size: 2rem;
    font-weight: 700;
    color: white;
    margin-bottom: 0.5rem;
}

.page-title p {
    color: #9ca3af;
    font-size: 1rem;
}

.content-grid {
    display: grid;
    gap: 2rem;
}

.content-card {
    background: #1a1a1a;
    border: 1px solid #374151;
    border-radius: 1rem;
    overflow: hidden;
}

.card-header {
    padding: 1.5rem;
    border-bottom: 1px solid #374151;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-header h3 {
    color: white;
    font-size: 1.25rem;
    font-weight: 600;
}

.card-content {
    padding: 1.5rem;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table th {
    text-align: left;
    padding: 0.75rem;
    color: #9ca3af;
    font-weight: 600;
    font-size: 0.875rem;
    border-bottom: 1px solid #374151;
}

.data-table td {
    padding: 0.75rem;
    border-bottom: 1px solid #2a2a2a;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.user-avatar {
    width: 2rem;
    height: 2rem;
    background: #60a5fa;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
}

.badge {
    padding: 0.25rem 0.5rem;
    border-radius: 0.375rem;
    font-size: 0.75rem;
    font-weight: 600;
}

.badge-primary {
    background: #3b82f6;
    color: white;
}

.status-badge {
    padding: 0.25rem 0.5rem;
    border-radius: 0.375rem;
    font-size: 0.75rem;
    font-weight: 600;
}

.status-online {
    background: #10b981;
    color: white;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.settings-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.setting-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    background: #2a2a2a;
    border-radius: 0.5rem;
}

.setting-info h4 {
    color: white;
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.setting-info p {
    color: #9ca3af;
    font-size: 0.875rem;
}

.toggle-switch {
    display: flex;
    align-items: center;
    gap: 0.5rem;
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
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\oem\OneDrive\Área de Trabalho\saberon2\resources\views\admin\config\administradores.blade.php ENDPATH**/ ?>