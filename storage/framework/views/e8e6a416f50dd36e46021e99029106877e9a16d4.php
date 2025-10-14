

<?php $__env->startSection('title', 'Atendimento - Saber ON'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-8">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-white">Atendimento</h1>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Left Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Tabs -->
            <div class="bg-gray-800 rounded-lg p-6">
                <div class="space-y-4">
                    <a href="?tab=suporte" class="block text-pink-400 border-b-2 border-pink-400 pb-2 text-sm font-medium">
                        Suporte
                    </a>
                    <a href="?tab=faq" class="block text-gray-400 hover:text-white pb-2 text-sm font-medium transition duration-200">
                        FAQ
                    </a>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-gray-800 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Filtros</h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Filtrar por Departamento</label>
                        <select class="w-full bg-gray-700 text-white px-3 py-2 rounded-lg border border-gray-600 focus:outline-none focus:ring-2 focus:ring-pink-500 text-sm">
                            <option>Todos os departamentos</option>
                            <option>Suporte Técnico</option>
                            <option>Financeiro</option>
                            <option>Pedagógico</option>
                        </select>
                    </div>
                    
                    <div class="space-y-2">
                        <button class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition duration-200">
                            Respondidos
                        </button>
                        <button class="w-full bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition duration-200">
                            Encerrados
                        </button>
                    </div>
                </div>
            </div>

            <!-- Ticket Status -->
            <div class="bg-gray-800 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-white mb-4">AGUARDANDO RESPOSTA</h3>
                <div class="text-center py-8">
                    <div class="text-4xl mb-4">😔</div>
                    <p class="text-gray-400">Sem tickets abertos</p>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="lg:col-span-3 space-y-6">
            <!-- Ticket Search -->
            <div class="bg-gray-800 rounded-lg p-6">
                <div class="space-y-4">
                    <p class="text-gray-300">Selecione um ticket ao lado ou</p>
                    
                    <div class="flex space-x-4">
                        <div class="flex-1">
                            <input type="text" placeholder="procure aqui" class="w-full bg-gray-700 text-white px-4 py-3 rounded-lg border border-gray-600 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                        </div>
                        <button class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-3 rounded-lg transition duration-200">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <p class="text-gray-300">Insira o ID do Ticket</p>
                    
                    <div class="flex space-x-4">
                        <div class="flex-1">
                            <input type="text" placeholder="para abrir" class="w-full bg-gray-700 text-white px-4 py-3 rounded-lg border border-gray-600 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                        </div>
                        <button class="bg-pink-600 hover:bg-pink-700 text-white px-4 py-3 rounded-lg transition duration-200">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Department Management -->
            <div class="bg-gray-800 rounded-lg p-6">
                <div class="text-center py-12">
                    <div class="text-4xl mb-4">😲</div>
                    <p class="text-gray-400 mb-6">Nenhum departamento cadastrado</p>
                    <button class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-3 rounded-lg font-medium transition duration-200 flex items-center space-x-2 mx-auto">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <span>+ Novo departamento</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\oem\OneDrive\Área de Trabalho\saberon2\resources\views\admin\atendimento.blade.php ENDPATH**/ ?>