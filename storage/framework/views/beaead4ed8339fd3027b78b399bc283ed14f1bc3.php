

<?php $__env->startSection('title', 'Gamificação - Configurações'); ?>

<?php $__env->startSection('content'); ?>
<div class="main-content">
    <div class="page-header">
        <div class="page-title">
            <h1>Gamificação</h1>
            <p>Configurar sistema de pontos, badges e conquistas</p>
        </div>
    </div>

    <div class="content-grid">
        <!-- Sistema de Pontos -->
        <div class="content-card">
            <div class="card-header">
                <h3>Sistema de Pontos</h3>
            </div>
            <div class="card-content">
                <div class="points-settings">
                    <div class="setting-item">
                        <div class="setting-info">
                            <h4>Ativar Sistema de Pontos</h4>
                            <p>Permitir que usuários ganhem pontos por atividades</p>
                        </div>
                        <div class="setting-control">
                            <label class="toggle-switch">
                                <input type="checkbox" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="points-rules">
                        <h4>Regras de Pontuação</h4>
                        <div class="rule-item">
                            <label>Assistir uma aula</label>
                            <input type="number" value="10" min="0">
                            <span>pontos</span>
                        </div>
                        <div class="rule-item">
                            <label>Completar um módulo</label>
                            <input type="number" value="50" min="0">
                            <span>pontos</span>
                        </div>
                        <div class="rule-item">
                            <label>Finalizar um curso</label>
                            <input type="number" value="200" min="0">
                            <span>pontos</span>
                        </div>
                        <div class="rule-item">
                            <label>Fazer uma prova</label>
                            <input type="number" value="30" min="0">
                            <span>pontos</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sistema de Badges -->
        <div class="content-card">
            <div class="card-header">
                <h3>Badges e Conquistas</h3>
            </div>
            <div class="card-content">
                <div class="badges-grid">
                    <div class="badge-item">
                        <div class="badge-icon">🏆</div>
                        <h4>Primeiro Curso</h4>
                        <p>Complete seu primeiro curso</p>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    
                    <div class="badge-item">
                        <div class="badge-icon">⭐</div>
                        <h4>Estudante Dedicado</h4>
                        <p>Assista 10 aulas consecutivas</p>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    
                    <div class="badge-item">
                        <div class="badge-icon">🎯</div>
                        <h4>Perfeccionista</h4>
                        <p>Acerte 100% em uma prova</p>
                        <label class="toggle-switch">
                            <input type="checkbox">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    
                    <div class="badge-item">
                        <div class="badge-icon">🚀</div>
                        <h4>Velocista</h4>
                        <p>Complete um curso em 1 dia</p>
                        <label class="toggle-switch">
                            <input type="checkbox">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ranking e Leaderboard -->
        <div class="content-card">
            <div class="card-header">
                <h3>Ranking e Leaderboard</h3>
            </div>
            <div class="card-content">
                <div class="ranking-settings">
                    <div class="setting-item">
                        <div class="setting-info">
                            <h4>Exibir Ranking</h4>
                            <p>Mostrar ranking de usuários por pontos</p>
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
                            <h4>Ranking Semanal</h4>
                            <p>Resetar ranking a cada semana</p>
                        </div>
                        <div class="setting-control">
                            <label class="toggle-switch">
                                <input type="checkbox">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="setting-info">
                            <h4>Ranking Mensal</h4>
                            <p>Resetar ranking a cada mês</p>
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

        <!-- Recompensas -->
        <div class="content-card">
            <div class="card-header">
                <h3>Recompensas</h3>
            </div>
            <div class="card-content">
                <div class="rewards-settings">
                    <div class="setting-item">
                        <div class="setting-info">
                            <h4>Desconto por Pontos</h4>
                            <p>Permitir trocar pontos por descontos</p>
                        </div>
                        <div class="setting-control">
                            <label class="toggle-switch">
                                <input type="checkbox">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="setting-item">
                        <div class="setting-info">
                            <h4>Certificados Especiais</h4>
                            <p>Emitir certificados especiais para top performers</p>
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
                            <h4>Acesso Antecipado</h4>
                            <p>Dar acesso antecipado a novos cursos</p>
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
}

.card-header h3 {
    color: white;
    font-size: 1.25rem;
    font-weight: 600;
}

.card-content {
    padding: 1.5rem;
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

.points-rules {
    margin-top: 1.5rem;
}

.points-rules h4 {
    color: white;
    font-size: 1.125rem;
    font-weight: 600;
    margin-bottom: 1rem;
}

.rule-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.75rem;
    background: #2a2a2a;
    border-radius: 0.5rem;
    margin-bottom: 0.5rem;
}

.rule-item label {
    flex: 1;
    color: #e5e7eb;
    font-weight: 500;
}

.rule-item input {
    width: 80px;
    padding: 0.5rem;
    background: #1a1a1a;
    border: 1px solid #374151;
    border-radius: 0.375rem;
    color: white;
    text-align: center;
}

.rule-item span {
    color: #9ca3af;
    font-size: 0.875rem;
}

.badges-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.badge-item {
    background: #2a2a2a;
    border: 1px solid #374151;
    border-radius: 0.75rem;
    padding: 1.5rem;
    text-align: center;
    transition: all 0.2s;
}

.badge-item:hover {
    border-color: #60a5fa;
    transform: translateY(-2px);
}

.badge-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.badge-item h4 {
    color: white;
    font-size: 1.125rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.badge-item p {
    color: #9ca3af;
    font-size: 0.875rem;
    margin-bottom: 1rem;
}

.toggle-switch {
    display: flex;
    align-items: center;
    justify-content: center;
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

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\oem\OneDrive\Área de Trabalho\saberon2\resources\views\admin\config\gamificacao.blade.php ENDPATH**/ ?>