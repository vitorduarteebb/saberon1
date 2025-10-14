

<?php $__env->startSection('title', 'Perfil do Usuário - Saber ON'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-8">
    <!-- Header -->
    <div class="flex items-center space-x-4">
        <a href="<?php echo e(route('usuarios.index')); ?>" class="text-gray-400 hover:text-white transition duration-200">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </a>
        <h1 class="text-3xl font-bold text-white">Voltar para Usuários</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column - User Profile -->
        <div class="lg:col-span-1 space-y-6">
            <!-- User Info -->
            <div class="bg-gray-800 rounded-lg p-6">
                <div class="text-center">
                    <div class="w-20 h-20 bg-gray-600 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-medium"><?php echo e(substr($user->name, 0, 1)); ?></span>
                    </div>
                    <h2 class="text-xl font-semibold text-white mb-2"><?php echo e($user->name); ?></h2>
                    <p class="text-gray-400 text-sm"><?php echo e($user->email); ?></p>
                    <span class="inline-block mt-2 px-3 py-1 bg-gray-700 text-gray-300 text-xs rounded"><?php echo e($user->role_display); ?></span>
                </div>
            </div>

            <!-- User Stats -->
            <div class="bg-gray-800 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Estatísticas</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-400">Último acesso</span>
                        <span class="text-white"><?php echo e($user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : 'Nunca'); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Status</span>
                        <span class="text-green-400 capitalize"><?php echo e($user->status); ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400">Telefone</span>
                        <span class="text-white"><?php echo e($user->phone ?: 'Não informado'); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - User Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Tabs -->
            <div class="border-b border-gray-700">
                <nav class="-mb-px flex space-x-8">
                    <a href="#" class="text-pink-400 border-b-2 border-pink-400 py-2 px-1 text-sm font-medium">
                        Perfil
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white py-2 px-1 text-sm font-medium transition duration-200">
                        Compras
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white py-2 px-1 text-sm font-medium transition duration-200">
                        Acessos
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white py-2 px-1 text-sm font-medium transition duration-200">
                        Logs
                    </a>
                </nav>
            </div>

            <!-- Compras Section -->
            <div class="bg-gray-800 rounded-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-white">Compras</h3>
                    <span class="text-gray-400 text-sm"><?php echo e(count($compras)); ?> compra<?php echo e(count($compras) !== 1 ? 's' : ''); ?></span>
                </div>

                <?php if(count($compras) > 0): ?>
                <div class="space-y-4">
                    <?php $__currentLoopData = $compras; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $compra): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between p-4 bg-gray-700 rounded-lg">
                        <div class="flex items-center space-x-4">
                            <div class="text-sm text-gray-400 font-mono"><?php echo e($compra['id']); ?></div>
                            <div>
                                <h4 class="text-white font-medium"><?php echo e($compra['name']); ?></h4>
                                <p class="text-gray-400 text-sm">Válido até <?php echo e($compra['valid_until']); ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                            </svg>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php else: ?>
                <div class="text-center py-8">
                    <svg class="h-12 w-12 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                    <p class="text-gray-400">Nenhuma compra encontrada</p>
                </div>
                <?php endif; ?>
            </div>

            <!-- Add Delivery Modal -->
            <div class="bg-gray-800 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Adicionar Entrega</h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Entrega</label>
                        <div class="relative">
                            <select class="w-full bg-gray-700 text-white px-4 py-3 rounded-lg border border-gray-600 focus:outline-none focus:ring-2 focus:ring-pink-500">
                                <option>Customizado | 5W2H: Planejamento e Organização</option>
                                <option>Customizado | 8 P's do Marketing: O Novo Centro da Estratégia</option>
                                <option>Customizado | Análise de Demonstrativo Contábeis: Diagnóstico Econômico e Financeiro de uma Empresa</option>
                                <option>Customizado | Análise e Seleção de Candidatos: Práticas para uma Contratação Eficaz</option>
                                <option>Customizado | Aprenda a fazer Mudanças Organizacionais</option>
                                <option>Customizado | Assinatura Saber On (+ Bolsa de Estudos no Grupo Saber)</option>
                                <option>Customizado | Atendimento e Vendas no Varejo: Como Impulsionar as Vendas</option>
                                <option>Customizado | Autoestima no Trabalho: Aliando o Sucesso Pessoal à Produtividade</option>
                                <option>Customizado | Canva: Criando Conteúdos Criativos</option>
                                <option>Customizado | Cargos e Funções: Estruturando o Setor de Vendas da Empresa</option>
                                <option>Customizado | Combo Top - Saber On (Aluno Egresso)</option>
                                <option>Customizado | Combo Tradicional 01 - Saber On</option>
                                <option>Customizado | Como Cobrar Inadimplentes: Melhorando a Saúde Financeira das Empresas</option>
                                <option>Customizado | Como Elaborar Contratos: Formalizando Negócios com Proteção Jurídica</option>
                                <option>Customizado | Como Falar com Sucesso em Público</option>
                                <option>Customizado | Como Vender pelo WhatsApp: Dicas Práticas para Fechar Negócios</option>
                                <option>Customizado | Comunicação Interpersonal: Desenvolvendo as Relações Humanas</option>
                                <option>Customizado | Conflito com o Cliente e Tratamento de Reclamações</option>
                                <option>Customizado | Conheça seu Cliente: Personalidade, Expressão e Temperamento do Cliente</option>
                                <option>Customizado | Copywriting: Estratégias de Produção de Textos Persuasivos</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    
                    <button class="w-full bg-pink-600 hover:bg-pink-700 text-white px-6 py-3 rounded-lg font-medium transition duration-200 flex items-center justify-center space-x-2">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <span>+ Adicionar Entrega Avulsa</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\oem\OneDrive\Área de Trabalho\saberon2\resources\views\admin\usuario-profile.blade.php ENDPATH**/ ?>