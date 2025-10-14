

<?php $__env->startSection('title', 'Vendas - Saber ON'); ?>

<?php $__env->startPush('styles'); ?>
<style>
/* Fallback CSS local para a página de Vendas (quando utilitários não carregarem) */
/* Não sobrescrever o container do layout */
.sales-fallback .sf-container{max-width:inherit;margin:0;padding:0}
.sales-fallback .panel{background:#121212;border:1px solid #2a2a2a;border-radius:12px;overflow:hidden;box-shadow:0 6px 18px rgba(0,0,0,.2)}
.sales-fallback .panel-header{padding:6px 10px;border-bottom:1px solid #2a2a2a;color:#e5e7eb;font-weight:600;font-size:13px}
.sales-fallback .header-row{display:none}
@media(min-width:768px){
  .sales-fallback .header-row{display:flex;gap:6px;padding:6px 10px;color:#9ca3af;text-transform:uppercase;font-size:10px;border-bottom:1px solid #2a2a2a;letter-spacing:.04em}
  .sales-fallback .w-2-12{width:16.666%}
  .sales-fallback .w-3-12{width:25%}
  .sales-fallback .w-4-12{width:33.333%}
  .sales-fallback .w-1-12{width:8.333%}
}
.sales-fallback .list{padding:0}
.sales-fallback .item{background:linear-gradient(180deg,#151515 0%,#121212 100%);border-bottom:1px solid #232323;padding:8px 10px;margin:0;transition:background .15s ease}
.sales-fallback .item:hover{background:#171717}
.sales-fallback .row{display:flex;flex-wrap:wrap;gap:6px;align-items:center}
.sales-fallback .id{color:#9ca3af;font:12px ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace}
.sales-fallback .user{display:flex;align-items:center;gap:12px}
.sales-fallback .avatar{width:26px;height:26px;border-radius:50%;background:#2d2d2d;color:#fff;display:flex;align-items:center;justify-content:center;box-shadow:inset 0 0 0 1px rgba(255,255,255,.06)}
.sales-fallback .name{color:#e8eef8;font-weight:600;font-size:13px}
.sales-fallback .email{color:#d1d5db;font-size:12px}
.sales-fallback .phone{color:#9ca3af;font-size:11px}
.sales-fallback .status{display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:999px;font-size:10px;color:#fff}
.sales-fallback .dot{width:8px;height:8px;border-radius:999px;background:#fff;opacity:.9}
.sales-fallback .ok{background:#16a34a}.sales-fallback .warn{background:#ca8a04}.sales-fallback .err{background:#dc2626}
.sales-fallback .tx{color:#e5e7eb;font:12px ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace;margin-top:4px}
.sales-fallback .approval{background:#2f2f35;color:#e5e7eb;padding:3px 8px;border-radius:8px;font-size:11px}
.sales-fallback .dates{margin-left:auto;text-align:right;min-width:130px}
.sales-fallback .date{color:#e8eef8;font-weight:600;font-size:12px}
.sales-fallback .date2{color:#9ca3af;font-size:10px}
.sales-fallback .eye{width:20px;height:20px;border-radius:999px;background:#151515;border:1px solid #2a2a2a;color:#c7c7c7;display:inline-flex;align-items:center;justify-content:center;margin-left:6px;transition:background .15s ease,color .15s ease}
.sales-fallback .eye:hover{background:#1b1b1b;color:#fff}
.sales-fallback .tabs{display:flex;gap:14px;border-bottom:1px solid #2a2a2a;margin-bottom:10px}
.sales-fallback .tabs a{position:relative;padding:8px 0;color:#9ca3af;text-decoration:none;font-weight:500;font-size:13px}
.sales-fallback .tabs a.active{color:var(--color-accent,#f472b6)}
.sales-fallback .tabs a.active:after{content:"";position:absolute;left:0;right:0;bottom:-1px;height:2px;background:var(--color-accent,#ec4899);border-radius:2px}
.sales-fallback .search{display:flex;gap:8px;align-items:center;margin-bottom:16px}
.sales-fallback .bar{flex:1;display:flex;align-items:center;background:#151515;border:1px solid #303030;border-radius:999px;overflow:hidden;box-shadow:inset 0 1px 0 rgba(255,255,255,.02)}
.sales-fallback .bar input{flex:1;background:transparent;color:#fff;padding:10px 16px;border:0;outline:none}
.sales-fallback .bar input::placeholder{color:#6b7280}
.sales-fallback .bar select{background:#2b2b2f;color:#e5e7eb;border:0;padding:8px 10px;border-radius:999px}
.sales-fallback .btn{width:40px;height:40px;border-radius:999px;background:#2b2b2f;color:#e5e7eb;display:flex;align-items:center;justify-content:center}
.sales-fallback .btn:hover{background:#33333a}
.sales-fallback .sales-width{max-width:1040px;margin:0 auto}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-8 sales-fallback">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-white">Vendas</h1>
        </div>
    </div>

    <div class="sales-width">
    <!-- Tabs -->
    <div class="tabs">
        <a href="?tab=latest" class="<?php echo e(($tab==='latest') ? 'active' : ''); ?>">Últimas</a>
        <a href="?tab=queue" class="<?php echo e(($tab==='queue') ? 'active' : ''); ?>">Na Fila</a>
        <a href="?tab=error" class="<?php echo e(($tab==='error') ? 'active' : ''); ?>">Com erro <span class="status err" style="margin-left:6px;"><?php echo e($errorCount ?? 0); ?></span></a>
        <a href="?tab=imports">Importações</a>
    </div>

    <!-- Search -->
    <div class="search">
        <div class="bar"><input type="text" placeholder="Pesquisar"><select><option>por Email</option><option>por Nome</option><option>por Telefone</option><option>por ID</option></select></div>
        <div class="btn">🔍</div>
    </div>

    <!-- Communications List -->
    <div class="panel">
        <div class="panel-header">Últimas comunicações</div>

        <!-- Header row -->
        <div class="header-row">
            <div class="w-2-12">ID</div>
            <div class="w-4-12">Usuário</div>
            <div class="w-3-12">Status / Transação</div>
            <div class="w-1-12">Aprovação</div>
            <div class="w-2-12" style="text-align:right">Datas</div>
        </div>
        
        <div class="list">
            <?php $__empty_1 = true; $__currentLoopData = $communications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="item">
                <div class="row">
                    <!-- ID -->
                    <div class="w-2-12 id"><?php echo e($comm['id']); ?></div>

                    <!-- User Info -->
                    <div class="w-4-12 user">
                        <div class="avatar">
                            <?php if($comm['user']['avatar'] === '🍉'): ?>
                                <span class="text-base"><?php echo e($comm['user']['avatar']); ?></span>
                            <?php else: ?>
                                <span class="text-sm font-semibold"><?php echo e($comm['user']['avatar']); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="min-w-0">
                            <p class="name"><?php echo e($comm['user']['name']); ?></p>
                            <p class="email"><?php echo e($comm['user']['email']); ?></p>
                            <p class="phone"><?php echo e($comm['user']['phone']); ?></p>
                        </div>
                    </div>

                    <!-- Status & Transaction -->
                    <div class="w-3-12">
                        <div><span class="status <?php echo e($comm['status'] === 'Processado' ? 'ok' : ($comm['status'] === 'Na Fila' ? 'warn' : 'err')); ?>"><?php echo e($comm['status']); ?></span></div>
                        <div class="tx"><?php echo e($comm['transaction_id']); ?></div>
                    </div>

                    <!-- Approval -->
                    <div class="w-1-12">
                        <span class="approval"><?php echo e($comm['approval']); ?></span>
                    </div>

                    <!-- Dates & Actions -->
                    <div class="w-2-12 dates">
                        <div class="date"><?php echo e($comm['date']); ?></div>
                        <div class="date2"><?php echo e($comm['secondary_date']); ?></div>
                        <span class="eye">👁️</span>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="p-12 text-center text-gray-300">
                Nada encontrado 🤔
                <div class="mt-4">
                    <a href="?tab=latest" class="inline-flex items-center bg-pink-600 hover:bg-pink-500 text-white px-5 py-2.5 rounded-full text-sm">
                        <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Voltar
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\oem\OneDrive\Área de Trabalho\saberon2\resources\views\admin\vendas.blade.php ENDPATH**/ ?>