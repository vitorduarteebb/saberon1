

<?php $__env->startSection('title', 'Entregas - Saber ON'); ?>

<?php $__env->startSection('content'); ?>
<div class="container" style="max-width:1080px;margin:0 auto;padding:24px 16px;">
    <h1 class="page-title">Entregas</h1>
    
    <div class="tabs" style="display:flex;gap:1.5rem;border-bottom:1px solid #2a2a2a;margin-bottom:1rem;">
        <a href="<?php echo e(route('vitrines')); ?>" class="tab">Produtos</a>
        <a href="<?php echo e(route('entregas')); ?>" class="tab active">Entregas</a>
    </div>

    <div class="segment" style="background:#141414;border:1px solid #2a2a2a;border-radius:12px;padding:16px;">
        <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem;">
            <i class="fas fa-truck" style="color:#60a5fa;font-size:1.5rem;"></i>
            <h3 style="margin:0;color:#fff;">Gerenciamento de Entregas</h3>
        </div>
        
        <p style="color:#9ca3af;margin:0 0 1rem 0;">
            Controle de entregas de produtos, status de envio e acompanhamento de pedidos.
        </p>
        
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));gap:1rem;margin-top:1rem;">
            <div style="background:#0f0f0f;border:1px solid #262626;border-radius:8px;padding:1rem;">
                <h4 style="color:#60a5fa;margin:0 0 0.5rem 0;">📦 Pendentes</h4>
                <p style="color:#9ca3af;margin:0;font-size:0.9rem;">Produtos aguardando envio</p>
            </div>
            
            <div style="background:#0f0f0f;border:1px solid #262626;border-radius:8px;padding:1rem;">
                <h4 style="color:#f59e0b;margin:0 0 0.5rem 0;">🚚 Em Trânsito</h4>
                <p style="color:#9ca3af;margin:0;font-size:0.9rem;">Produtos sendo entregues</p>
            </div>
            
            <div style="background:#0f0f0f;border:1px solid #262626;border-radius:8px;padding:1rem;">
                <h4 style="color:#10b981;margin:0 0 0.5rem 0;">✅ Entregues</h4>
                <p style="color:#9ca3af;margin:0;font-size:0.9rem;">Produtos entregues com sucesso</p>
            </div>
        </div>
        
        <div style="margin-top:1.5rem;padding:1rem;background:#0f0f0f;border-radius:8px;border:1px solid #262626;">
            <p style="color:#9ca3af;margin:0;font-style:italic;">
                <i class="fas fa-info-circle" style="margin-right:0.5rem;"></i>
                Em breve: integração com correios, rastreamento automático e notificações por email.
            </p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\oem\OneDrive\Área de Trabalho\saberon2\resources\views\admin\entregas.blade.php ENDPATH**/ ?>