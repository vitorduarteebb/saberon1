

<?php $__env->startSection('title', 'E-mails - Configurações'); ?>

<?php $__env->startSection('content'); ?>
<div class="main-content">
    <div class="page-header">
        <div class="page-title">
            <h1>E-mails</h1>
            <p>Configurar templates e envio de e-mails do sistema</p>
        </div>
        <div class="page-actions">
            <button class="btn btn-primary">
                <i class="fas fa-plus"></i>
                Novo Template
            </button>
        </div>
    </div>

    <div class="content-grid">
        <!-- Configurações SMTP -->
        <div class="content-card">
            <div class="card-header">
                <h3>Configurações SMTP</h3>
            </div>
            <div class="card-content">
                <form class="settings-form">
                    <div class="form-group">
                        <label>Servidor SMTP</label>
                        <input type="text" value="smtp.gmail.com" placeholder="smtp.exemplo.com">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Porta</label>
                            <input type="number" value="587" placeholder="587">
                        </div>
                        <div class="form-group">
                            <label>Segurança</label>
                            <select>
                                <option value="tls" selected>TLS</option>
                                <option value="ssl">SSL</option>
                                <option value="none">Nenhuma</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>E-mail de Envio</label>
                        <input type="email" value="noreply@saberon.com" placeholder="email@exemplo.com">
                    </div>
                    <div class="form-group">
                        <label>Senha do E-mail</label>
                        <input type="password" placeholder="••••••••">
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary">Testar Conexão</button>
                        <button type="submit" class="btn btn-primary">Salvar Configurações</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Templates de E-mail -->
        <div class="content-card">
            <div class="card-header">
                <h3>Templates de E-mail</h3>
                <div class="card-actions">
                    <button class="btn btn-sm btn-secondary">
                        <i class="fas fa-filter"></i>
                        Filtrar
                    </button>
                </div>
            </div>
            <div class="card-content">
                <div class="templates-grid">
                    <div class="template-card">
                        <div class="template-header">
                            <h4>Boas-vindas</h4>
                            <span class="template-status active">Ativo</span>
                        </div>
                        <p class="template-description">E-mail enviado para novos usuários</p>
                        <div class="template-actions">
                            <button class="btn btn-sm btn-secondary">
                                <i class="fas fa-edit"></i>
                                Editar
                            </button>
                            <button class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i>
                                Visualizar
                            </button>
                        </div>
                    </div>

                    <div class="template-card">
                        <div class="template-header">
                            <h4>Recuperação de Senha</h4>
                            <span class="template-status active">Ativo</span>
                        </div>
                        <p class="template-description">E-mail para redefinir senha</p>
                        <div class="template-actions">
                            <button class="btn btn-sm btn-secondary">
                                <i class="fas fa-edit"></i>
                                Editar
                            </button>
                            <button class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i>
                                Visualizar
                            </button>
                        </div>
                    </div>

                    <div class="template-card">
                        <div class="template-header">
                            <h4>Certificado</h4>
                            <span class="template-status inactive">Inativo</span>
                        </div>
                        <p class="template-description">E-mail com certificado de conclusão</p>
                        <div class="template-actions">
                            <button class="btn btn-sm btn-secondary">
                                <i class="fas fa-edit"></i>
                                Editar
                            </button>
                            <button class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i>
                                Visualizar
                            </button>
                        </div>
                    </div>

                    <div class="template-card">
                        <div class="template-header">
                            <h4>Notificações</h4>
                            <span class="template-status active">Ativo</span>
                        </div>
                        <p class="template-description">E-mails de notificação do sistema</p>
                        <div class="template-actions">
                            <button class="btn btn-sm btn-secondary">
                                <i class="fas fa-edit"></i>
                                Editar
                            </button>
                            <button class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i>
                                Visualizar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Configurações de Envio -->
        <div class="content-card">
            <div class="card-header">
                <h3>Configurações de Envio</h3>
            </div>
            <div class="card-content">
                <div class="settings-list">
                    <div class="setting-item">
                        <div class="setting-info">
                            <h4>Envio Automático</h4>
                            <p>Enviar e-mails automaticamente quando necessário</p>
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
                            <h4>Fila de E-mails</h4>
                            <p>Usar fila para envio em lote</p>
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
                            <h4>Log de E-mails</h4>
                            <p>Registrar todos os e-mails enviados</p>
                        </div>
                        <div class="setting-control">
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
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

.settings-form {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-group label {
    color: #e5e7eb;
    font-weight: 500;
    font-size: 0.875rem;
}

.form-group input,
.form-group select {
    padding: 0.75rem;
    background: #2a2a2a;
    border: 1px solid #374151;
    border-radius: 0.5rem;
    color: white;
    font-size: 0.875rem;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #60a5fa;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
}

.templates-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
}

.template-card {
    background: #2a2a2a;
    border: 1px solid #374151;
    border-radius: 0.75rem;
    padding: 1.5rem;
    transition: all 0.2s;
}

.template-card:hover {
    border-color: #60a5fa;
    transform: translateY(-2px);
}

.template-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.75rem;
}

.template-header h4 {
    color: white;
    font-size: 1.125rem;
    font-weight: 600;
}

.template-status {
    padding: 0.25rem 0.5rem;
    border-radius: 0.375rem;
    font-size: 0.75rem;
    font-weight: 600;
}

.template-status.active {
    background: #10b981;
    color: white;
}

.template-status.inactive {
    background: #6b7280;
    color: white;
}

.template-description {
    color: #9ca3af;
    font-size: 0.875rem;
    margin-bottom: 1rem;
}

.template-actions {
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

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\oem\OneDrive\Área de Trabalho\saberon2\resources\views\admin\config\emails.blade.php ENDPATH**/ ?>