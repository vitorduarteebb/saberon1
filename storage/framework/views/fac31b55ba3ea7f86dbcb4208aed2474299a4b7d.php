

<?php $__env->startSection('title', 'Usuários • Exportações - Saber ON'); ?>

<?php $__env->startSection('content'); ?>
<div class="container" style="max-width:1080px;margin:0 auto;padding:24px 16px;">
    <h1 class="page-title">Exportações</h1>
    <div class="tabs" style="display:flex;gap:1.5rem;border-bottom:1px solid #2a2a2a;margin-bottom:1rem;">
        <a class="tab" href="<?php echo e(route('usuarios.index')); ?>">Usuários</a>
        <a class="tab" href="<?php echo e(route('usuarios.tags')); ?>">Tags</a>
        <a class="tab active" href="<?php echo e(route('usuarios.exportacoes')); ?>">Exportações</a>
    </div>
    <div class="segment" style="background:#141414;border:1px solid #2a2a2a;border-radius:12px;padding:16px;">
        <p style="color:#9ca3af;margin:0;">Em breve: exportar CSV/Excel com filtros, campos selecionáveis e agendamento.</p>
    </div>
</div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\oem\OneDrive\Área de Trabalho\saberon2\resources\views\admin\usuarios-exportacoes.blade.php ENDPATH**/ ?>