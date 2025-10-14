

<?php $__env->startSection('title', 'Configurações - Sistema'); ?>

<?php $__env->startSection('content'); ?>
<div class="main-content">
    <div class="page-header">
        <div class="page-title">
            <h1>Configurações</h1>
            <p>Configurações gerais do sistema</p>
        </div>
    </div>

    <div class="settings-container">
        <!-- Navegação Principal -->
        <div class="settings-section">
            <h2 class="section-title">Navegação Principal</h2>
            <div class="nav-grid">
                <a href="<?php echo e(route('dashboard')); ?>" class="nav-card">
                    <i class="fas fa-chart-bar"></i>
                    <span>Dashboard</span>
                </a>
                <a href="<?php echo e(route('vitrines')); ?>" class="nav-card">
                    <i class="fas fa-store"></i>
                    <span>Vitrines</span>
                </a>
                <a href="<?php echo e(route('usuarios.index')); ?>" class="nav-card">
                    <i class="fas fa-users"></i>
                    <span>Usuários</span>
                </a>
                <a href="#" class="nav-card">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Vendas</span>
                </a>
                <a href="#" class="nav-card">
                    <i class="fas fa-headset"></i>
                    <span>Atendimento</span>
                </a>
            </div>
        </div>

        <!-- Minha Cademí -->
        <div class="settings-section">
            <h2 class="section-title">Minha Cademí</h2>
            <div class="nav-grid">
                <a href="<?php echo e(route('config.administradores')); ?>" class="nav-card">
                    <i class="fas fa-users-cog"></i>
                    <span>Administradores</span>
                </a>
                <a href="<?php echo e(route('config.emails')); ?>" class="nav-card">
                    <i class="fas fa-envelope"></i>
                    <span>E-mails</span>
                </a>
                <a href="<?php echo e(route('config.aparencia')); ?>" class="nav-card">
                    <i class="fas fa-palette"></i>
                    <span>Aparência</span>
                </a>
                <a href="<?php echo e(route('config.css-js')); ?>" class="nav-card">
                    <i class="fas fa-code"></i>
                    <span>CSS e Javascript</span>
                </a>
                <a href="<?php echo e(route('config.settings')); ?>" class="nav-card active">
                    <i class="fas fa-cog"></i>
                    <span>Configurações</span>
                </a>
                <a href="<?php echo e(route('config.gamificacao')); ?>" class="nav-card">
                    <i class="fas fa-trophy"></i>
                    <span>Gamificação</span>
                </a>
                <a href="#" class="nav-card">
                    <i class="fas fa-webhook"></i>
                    <span>Webhooks</span>
                </a>
            </div>
        </div>

        <!-- Domínio -->
        <div class="settings-section">
            <h2 class="section-title">
                Domínio 
                <a href="#" class="saiba-mais">saiba mais</a>
            </h2>
            <p class="section-description">
                Faça um apontamento CNAME do seu domínio para: core.cademi.com.br e clique em "verificar" para ativar o seu domínio customizado
            </p>
            
            <div class="setting-card">
                <div class="setting-group">
                    <label>Domínio Customizado</label>
                    <div class="domain-status">
                        <span class="status-active">Ativado:</span>
                        <span class="domain-name">aluno.saberon.com.br</span>
                    </div>
                </div>
                
                <div class="setting-group">
                    <label>Domínio Cademí</label>
                    <input type="text" value="centrodeensinosaber.cademi.com.br" readonly>
                </div>
                
                <div class="setting-group">
                    <label>Token Cademí</label>
                    <input type="text" value="3755e79fb3db1291356290cdddf4d595" readonly>
                </div>
            </div>
        </div>

        <!-- Páginas Dinâmicas -->
        <div class="settings-section">
            <h2 class="section-title">
                Páginas Dinâmicas 
                <a href="#" class="saiba-mais">saiba mais</a>
            </h2>
            <p class="section-description">
                As páginas dinâmicas te permitem incorporar uma página externa em alguns pontos chave da plataforma.
            </p>
            
            <div class="setting-card">
                <div class="setting-group">
                    <label>URL - Fluxo - Home</label>
                    <input type="url" placeholder="Insira uma URL válida com https://">
                </div>
                
                <div class="setting-group">
                    <label>URL - Fluxo - Primeiro Acesso</label>
                    <input type="url" placeholder="Insira uma URL válida com https://">
                </div>
            </div>
        </div>

        <!-- Idioma -->
        <div class="settings-section">
            <h2 class="section-title">Idioma</h2>
            <p class="section-description">
                Atualmente a tradução ocorre apenas nas áreas comuns da plataforma. A administração continuará em português.
            </p>
            
            <div class="setting-card">
                <div class="setting-group">
                    <select>
                        <option value="pt-BR" selected>Português</option>
                        <option value="en-US">English</option>
                        <option value="es-ES">Español</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Legal -->
        <div class="settings-section">
            <h2 class="section-title">
                Legal 
                <a href="#" class="saiba-mais">saiba mais</a>
            </h2>
            <p class="section-description">
                Clique no botão ao lado para inserir um termo de aceite para todos os alunos da sua plataforma.
            </p>
            
            <div class="setting-card">
                <button class="btn btn-primary">
                    <i class="fas fa-file-contract"></i>
                    Configurar Termo de Aceite
                </button>
            </div>
        </div>

        <!-- Usuários -->
        <div class="settings-section">
            <h2 class="section-title">Usuários</h2>
            
            <div class="setting-card">
                <div class="setting-group">
                    <label>Campo do Perfil como Senha</label>
                    <p class="setting-description">Usa uma informação do perfil como senha, aplicado apenas para usuários criados após a alteração do campo.</p>
                    <select>
                        <option value="padrao" selected>Padrão</option>
                        <option value="cpf">CPF</option>
                        <option value="data-nascimento">Data de Nascimento</option>
                    </select>
                </div>
                
                <div class="setting-group">
                    <label>Senha Inicial Padrão</label>
                    <p class="setting-description">Define uma senha padrão para todos os usuários que serão criados na plataforma, deixe esse campo em branco para senhas aleatórias.</p>
                    <input type="text" placeholder="Senha aleatória">
                </div>
                
                <div class="setting-group">
                    <h4>Bloquear edição do Perfil</h4>
                    <p class="setting-description">Bloquear a edição do perfil do usuário pode gerar uma grande quantidade de tickets caso você tenha emissão de certificados habilitadas em seus produtos.</p>
                    
                    <div class="toggle-list">
                        <div class="toggle-item">
                            <span>Bloquear Nome e CPF?</span>
                            <label class="toggle-switch">
                                <input type="checkbox">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="toggle-item">
                            <span>Bloquear Email?</span>
                            <label class="toggle-switch">
                                <input type="checkbox">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="toggle-item">
                            <span>Ocultar Documento?</span>
                            <label class="toggle-switch">
                                <input type="checkbox">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="toggle-item">
                            <span>Ocultar Endereço?</span>
                            <label class="toggle-switch">
                                <input type="checkbox">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="toggle-item">
                            <span>Ocultar Celular?</span>
                            <label class="toggle-switch">
                                <input type="checkbox">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Atendimento -->
        <div class="settings-section">
            <h2 class="section-title">
                Atendimento 
                <a href="#" class="saiba-mais">saiba mais</a>
            </h2>
            
            <div class="setting-card">
                <div class="toggle-list">
                    <div class="toggle-item">
                        <div class="toggle-info">
                            <span>Comentários</span>
                            <p>Ativa o sistema de comentários nas aulas.</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    
                    <div class="toggle-item">
                        <div class="toggle-info">
                            <span>Dúvidas</span>
                            <p>Ativa o sistema de dúvidas nas aulas.</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    
                    <div class="toggle-item">
                        <div class="toggle-info">
                            <span>Suporte</span>
                            <p>Ativa o sistema de suporte na plataforma.</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    
                    <div class="toggle-item">
                        <div class="toggle-info">
                            <span>FAQ</span>
                            <p>Ativa o sistema de FAQ na plataforma.</p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>
                
                <div class="setting-group">
                    <label>Título</label>
                    <input type="text" value="Perguntas Frequentes">
                </div>
                
                <div class="setting-group">
                    <label>Texto</label>
                    <textarea placeholder="Digite o texto do FAQ"></textarea>
                </div>
            </div>
        </div>

        <!-- Exibição -->
        <div class="settings-section">
            <h2 class="section-title">Exibição</h2>
            <p class="section-description">
                Escolha exibir somente o primeiro nome ou o nome completo do usuário/administrador nas áreas de atendimento. Padrão: primeiro nome.
            </p>
            
            <div class="setting-card">
                <div class="setting-group">
                    <select>
                        <option value="primeiro-nome" selected>Primeiro nome</option>
                        <option value="nome-completo">Nome completo</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Outras Funcionalidades -->
        <div class="settings-section">
            <h2 class="section-title">Outras Funcionalidades</h2>
            
            <div class="setting-card">
                <!-- Certificados -->
                <div class="feature-group">
                    <h4>
                        Certificados 
                        <a href="#" class="saiba-mais">saiba mais</a>
                    </h4>
                    <p>Libera a funcionalidade de progressão de aulas e emissão de certificado.</p>
                    <div class="toggle-item">
                        <span>Ativar?</span>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>

                <!-- Cadastro gratuito -->
                <div class="feature-group">
                    <h4>
                        Cadastro gratuito 
                        <a href="#" class="saiba-mais">saiba mais</a>
                    </h4>
                    <p>Libera o cadastro gratuito à plataforma.</p>
                    
                    <div class="toggle-list">
                        <div class="toggle-item">
                            <span>Ativar via Login?</span>
                            <label class="toggle-switch">
                                <input type="checkbox">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="toggle-item">
                            <span>Ativar via URL?</span>
                            <label class="toggle-switch">
                                <input type="checkbox">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                    
                    <button class="btn btn-secondary">Gerar formulário</button>
                    
                    <div class="setting-group">
                        <label>Liberar Entrega:</label>
                        <select>
                            <option>Customizado | Entrega Gratuita - Pílulas de Conhecimento</option>
                        </select>
                        <p>Apenas alunos gratuitos</p>
                    </div>
                    
                    <div class="toggle-list">
                        <div class="toggle-item">
                            <span>Restringir domínios no cadastro gratuito</span>
                            <label class="toggle-switch">
                                <input type="checkbox">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="toggle-item">
                            <span>Ativar recapcha</span>
                            <label class="toggle-switch">
                                <input type="checkbox">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Progresso -->
                <div class="feature-group">
                    <h4>Progresso</h4>
                    <p>Desabilita a opção de marcar a aula automaticamente como concluída após tempo definido na opção "Tempo para progresso" do produto. Padrão: ativo</p>
                    <div class="toggle-item">
                        <span>Desativar?</span>
                        <label class="toggle-switch">
                            <input type="checkbox">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>

                <!-- Conteúdos Dinâmicos -->
                <div class="feature-group">
                    <h4>
                        Conteúdos Dinâmicos 
                        <a href="#" class="saiba-mais">saiba mais</a>
                    </h4>
                    <p>Habilita a possibilidade de inserção de Páginas Dinâmicas em cada aula.</p>
                    <div class="toggle-item">
                        <span>Ativar?</span>
                        <label class="toggle-switch">
                            <input type="checkbox">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>

                <!-- DRM Social -->
                <div class="feature-group">
                    <h4>DRM Social</h4>
                    <p>Habilita a inserção do DRM Social em todos os PDFs hospedados na sua plataforma que tenham até 100 páginas.</p>
                    <div class="toggle-item">
                        <span>Ativar?</span>
                        <label class="toggle-switch">
                            <input type="checkbox">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>

                <!-- DRM Panda Vídeo -->
                <div class="feature-group">
                    <h4>DRM Panda Vídeo</h4>
                    <p>Habilita a inserção do DRM em todos os vídeos hospedados no Panda Vídeo</p>
                    <div class="toggle-item">
                        <span>Ativar?</span>
                        <label class="toggle-switch">
                            <input type="checkbox">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>

                <!-- DRM Videofront -->
                <div class="feature-group">
                    <h4>DRM Videofront</h4>
                    <p>Habilita DRM e API de videos da Videofront</p>
                    <div class="toggle-item">
                        <span>Ativar?</span>
                        <label class="toggle-switch">
                            <input type="checkbox">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>

                <!-- DRM Posição -->
                <div class="feature-group">
                    <h4>DRM Posição</h4>
                    <p>Escolha onde o identificador de segurança será posicionada no documento</p>
                    <select>
                        <option selected>No topo do arquivo</option>
                        <option>No centro do arquivo</option>
                        <option>Na parte inferior do arquivo</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Chaves de API -->
        <div class="settings-section">
            <h2 class="section-title">Chaves de API</h2>
            
            <div class="setting-card">
                <div class="api-header">
                    <h4>
                        API 
                        <a href="#" class="btn btn-link">Documentação</a>
                    </h4>
                    <p>Crie e gerencie suas chaves de API</p>
                    <button class="btn btn-primary">Adicionar Chave</button>
                </div>
            </div>
        </div>

        <!-- Links Importantes -->
        <div class="settings-section">
            <h2 class="section-title">Links Importantes</h2>
            
            <div class="links-grid">
                <a href="#" class="link-card">
                    <i class="fas fa-file-contract"></i>
                    <span>Termos de Uso</span>
                </a>
                <a href="#" class="link-card">
                    <i class="fas fa-shield-alt"></i>
                    <span>Política de Privacidade</span>
                </a>
                <a href="#" class="link-card">
                    <i class="fas fa-question-circle"></i>
                    <span>Central de Ajuda</span>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.settings-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
}

.settings-section {
    margin-bottom: 3rem;
}

.section-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: white;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.saiba-mais {
    font-size: 0.875rem;
    color: #60a5fa;
    text-decoration: none;
    font-weight: 500;
}

.saiba-mais:hover {
    text-decoration: underline;
}

.section-description {
    color: #9ca3af;
    font-size: 0.875rem;
    margin-bottom: 1.5rem;
    line-height: 1.6;
}

.nav-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.nav-card {
    background: #1a1a1a;
    border: 1px solid #374151;
    border-radius: 0.75rem;
    padding: 1.5rem;
    text-decoration: none;
    color: #e5e7eb;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
    transition: all 0.2s;
    text-align: center;
}

.nav-card:hover {
    border-color: #60a5fa;
    transform: translateY(-2px);
    color: white;
}

.nav-card.active {
    border-color: #60a5fa;
    background: #1e3a8a;
}

.nav-card i {
    font-size: 1.5rem;
    color: #60a5fa;
}

.nav-card span {
    font-weight: 500;
    font-size: 0.875rem;
}

.setting-card {
    background: #1a1a1a;
    border: 1px solid #374151;
    border-radius: 1rem;
    padding: 2rem;
    margin-bottom: 1rem;
}

.setting-group {
    margin-bottom: 1.5rem;
}

.setting-group:last-child {
    margin-bottom: 0;
}

.setting-group label {
    display: block;
    color: #e5e7eb;
    font-weight: 500;
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
}

.setting-group h4 {
    color: white;
    font-size: 1.125rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.setting-description {
    color: #9ca3af;
    font-size: 0.875rem;
    margin-bottom: 1rem;
    line-height: 1.5;
}

.setting-group input,
.setting-group select,
.setting-group textarea {
    width: 100%;
    padding: 0.75rem;
    background: #2a2a2a;
    border: 1px solid #374151;
    border-radius: 0.5rem;
    color: white;
    font-size: 0.875rem;
}

.setting-group input:focus,
.setting-group select:focus,
.setting-group textarea:focus {
    outline: none;
    border-color: #60a5fa;
}

.setting-group textarea {
    min-height: 100px;
    resize: vertical;
}

.domain-status {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-top: 0.5rem;
}

.status-active {
    color: #10b981;
    font-weight: 600;
}

.domain-name {
    color: white;
    font-weight: 500;
}

.toggle-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.toggle-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    background: #2a2a2a;
    border-radius: 0.5rem;
}

.toggle-info {
    flex: 1;
}

.toggle-info span {
    color: white;
    font-weight: 500;
    display: block;
    margin-bottom: 0.25rem;
}

.toggle-info p {
    color: #9ca3af;
    font-size: 0.875rem;
    margin: 0;
}

.toggle-item > span {
    color: white;
    font-weight: 500;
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

.feature-group {
    padding: 1.5rem;
    background: #0f0f0f;
    border-radius: 0.75rem;
    margin-bottom: 1.5rem;
}

.feature-group:last-child {
    margin-bottom: 0;
}

.feature-group h4 {
    color: white;
    font-size: 1.125rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.feature-group p {
    color: #9ca3af;
    font-size: 0.875rem;
    margin-bottom: 1rem;
    line-height: 1.5;
}

.api-header {
    text-align: center;
}

.api-header h4 {
    color: white;
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
}

.api-header p {
    color: #9ca3af;
    margin-bottom: 1.5rem;
}

.btn-link {
    color: #60a5fa;
    text-decoration: none;
    font-weight: 500;
}

.btn-link:hover {
    text-decoration: underline;
}

.links-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1rem;
}

.link-card {
    background: #1a1a1a;
    border: 1px solid #374151;
    border-radius: 0.75rem;
    padding: 1.5rem;
    text-decoration: none;
    color: #e5e7eb;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: all 0.2s;
}

.link-card:hover {
    border-color: #60a5fa;
    color: white;
    transform: translateY(-2px);
}

.link-card i {
    font-size: 1.25rem;
    color: #60a5fa;
}

.btn {
    padding: 0.75rem 1.5rem;
    border-radius: 0.5rem;
    border: none;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.2s;
}

.btn-primary {
    background: #60a5fa;
    color: white;
}

.btn-primary:hover {
    background: #3b82f6;
}

.btn-secondary {
    background: #374151;
    color: white;
}

.btn-secondary:hover {
    background: #4b5563;
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\oem\OneDrive\Área de Trabalho\saberon2\resources\views\admin\config\settings.blade.php ENDPATH**/ ?>