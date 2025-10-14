

<?php $__env->startSection('title', 'CSS e Javascript - Configurações'); ?>

<?php $__env->startSection('content'); ?>
<div class="main-content">
    <div class="page-header">
        <div class="page-title">
            <h1>CSS e Javascript</h1>
            <p>Personalizar estilos e scripts do sistema</p>
        </div>
    </div>

    <div class="content-grid">
        <!-- CSS Personalizado -->
        <div class="content-card">
            <div class="card-header">
                <h3>CSS Personalizado</h3>
            </div>
            <div class="card-content">
                <div class="code-editor">
                    <div class="editor-header">
                        <span>styles.css</span>
                        <div class="editor-actions">
                            <button class="btn btn-sm btn-secondary">
                                <i class="fas fa-save"></i>
                                Salvar
                            </button>
                        </div>
                    </div>
                    <textarea class="code-textarea" placeholder="/* Adicione seu CSS personalizado aqui */">/* CSS Personalizado */
.custom-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.custom-button {
    background: #60a5fa;
    border-radius: 0.5rem;
    transition: all 0.3s ease;
}</textarea>
                </div>
            </div>
        </div>

        <!-- Javascript Personalizado -->
        <div class="content-card">
            <div class="card-header">
                <h3>Javascript Personalizado</h3>
            </div>
            <div class="card-content">
                <div class="code-editor">
                    <div class="editor-header">
                        <span>scripts.js</span>
                        <div class="editor-actions">
                            <button class="btn btn-sm btn-secondary">
                                <i class="fas fa-save"></i>
                                Salvar
                            </button>
                        </div>
                    </div>
                    <textarea class="code-textarea" placeholder="// Adicione seu JavaScript personalizado aqui">// JavaScript Personalizado
document.addEventListener('DOMContentLoaded', function() {
    // Seu código aqui
    console.log('Sistema carregado com sucesso!');
    
    // Exemplo de função personalizada
    function customAlert(message) {
        alert('Custom: ' + message);
    }
});</textarea>
                </div>
            </div>
        </div>

        <!-- Configurações -->
        <div class="content-card">
            <div class="card-header">
                <h3>Configurações</h3>
            </div>
            <div class="card-content">
                <div class="settings-list">
                    <div class="setting-item">
                        <div class="setting-info">
                            <h4>Minificação CSS</h4>
                            <p>Comprimir arquivos CSS para melhor performance</p>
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
                            <h4>Minificação JS</h4>
                            <p>Comprimir arquivos JavaScript para melhor performance</p>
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
                            <h4>Cache de Arquivos</h4>
                            <p>Ativar cache para arquivos CSS e JS</p>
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
}

.card-header h3 {
    color: white;
    font-size: 1.25rem;
    font-weight: 600;
}

.card-content {
    padding: 1.5rem;
}

.code-editor {
    background: #0f0f0f;
    border: 1px solid #374151;
    border-radius: 0.5rem;
    overflow: hidden;
}

.editor-header {
    background: #2a2a2a;
    padding: 0.75rem 1rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #374151;
}

.editor-header span {
    color: #9ca3af;
    font-size: 0.875rem;
    font-weight: 500;
}

.code-textarea {
    width: 100%;
    height: 300px;
    background: #0f0f0f;
    border: none;
    color: #e5e7eb;
    font-family: 'Courier New', monospace;
    font-size: 0.875rem;
    line-height: 1.5;
    padding: 1rem;
    resize: vertical;
    outline: none;
}

.code-textarea:focus {
    outline: none;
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

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\oem\OneDrive\Área de Trabalho\saberon2\resources\views\admin\config\css-js.blade.php ENDPATH**/ ?>