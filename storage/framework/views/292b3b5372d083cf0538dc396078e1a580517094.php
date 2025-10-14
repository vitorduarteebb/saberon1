<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Revendedores - Saber ON</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
	<style>
		body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#0f0f0f;color:#fff;margin:0}
        .header{background:#000000;border-bottom:1px solid #333;padding:1rem 2rem;position:sticky;top:0;z-index:100000}
		.header-inner{max-width:1400px;margin:0 auto;display:flex;justify-content:space-between;align-items:center}
		.logo-section{display:flex;align-items:center;gap:1rem}
		.logo{font-size:1.5rem;font-weight:bold;color:#60a5fa}
		.logo-badge{background:#3b82f6;color:#fff;padding:0.25rem 0.5rem;border-radius:999px;font-size:0.75rem;font-weight:600}
		.nav{display:flex;gap:2rem;align-items:center}
		.nav a{color:#9ca3af;text-decoration:none;font-weight:500;padding:0.5rem 0;transition:color 0.2s}
		.nav a:hover{color:#fff}
		.nav a.active{color:#60a5fa;border-bottom:2px solid #60a5fa}
		.header-actions{display:flex;align-items:center;gap:1rem}
		.icon-btn{background:none;border:none;color:#9ca3af;cursor:pointer;padding:0.5rem;border-radius:0.375rem;transition:color 0.2s;font-size:1.125rem}
		.icon-btn:hover{color:#fff}
		.user-btn{background:#1a1a1a;border:1px solid #333;color:#fff;padding:0.5rem 0.75rem;border-radius:999px;display:flex;gap:0.5rem;align-items:center;cursor:pointer}
		.user-menu{position:absolute;right:0;top:100%;background:#1a1a1a;border:1px solid #333;border-radius:0.5rem;min-width:280px;display:none;box-shadow:0 10px 25px rgba(0,0,0,.3);z-index:1000}
		.user-menu.active{display:block}
		.user-menu a{display:block;padding:1rem 1.25rem;color:#fff;text-decoration:none;border-bottom:1px solid #2a2a2a}
		.user-menu a:hover{background:#2a2a2a}
		.user-menu a:last-child{border-bottom:none}
		.container{max-width:1200px;margin:1.25rem auto;padding:0 2rem}
		.page-title{font-size:2rem;font-weight:800;margin-bottom:.25rem}
		.tabs{display:flex;gap:2rem;border-bottom:1px solid #2a2a2a;margin-bottom:1rem}
		.tab{background:none;border:none;color:#9ca3af;font-weight:600;padding:0.75rem 0;cursor:pointer;position:relative;text-decoration:none}
		.tab:hover{color:#fff}
		.tab.active{color:#3b82f6}
		.tab.active::after{content:'';position:absolute;left:0;right:0;bottom:-1px;height:2px;background:#3b82f6}
		.toolbar{display:flex;align-items:center;gap:1rem;justify-content:space-between}
		.search{flex:1;position:relative;max-width:520px}
		.search input{width:100%;background:#111;border:1px solid #262626;border-radius:999px;color:#fff;padding:0.9rem 2.5rem 0.9rem 1rem;display:block}
		.search i{position:absolute;right:0.9rem;top:50%;transform:translateY(-50%);color:#9ca3af}
		.action-btn{border:none;background:#3b82f6;color:#fff;padding:0.8rem 1rem;border-radius:999px;font-weight:700;cursor:pointer;white-space:nowrap}
		.segment{background:#141414;border:1px solid #2a2a2a;border-radius:12px;margin-top:1rem}
		.row{display:flex;align-items:center;padding:1rem 1.25rem;border-top:1px solid #222}
		.row:first-child{border-top:none}
		.avatar{width:36px;height:36px;border-radius:50%;background:#2a2a2a;display:flex;align-items:center;justify-content:center;color:#cbd5e1;margin-right:0.75rem}
		.meta{font-size:.82rem;color:#9ca3af}
		.right{margin-left:auto;display:flex;gap:0.4rem}
		.icon-btn{width:30px;height:30px;border-radius:50%;background:#1f2937;border:1px solid #374151;color:#cbd5e1;display:flex;align-items:center;justify-content:center;cursor:pointer}
		.badge{border:1px solid #374151;background:#1f2937;color:#cbd5e1;border-radius:999px;padding:.25rem .6rem;font-size:.75rem;margin-left:.5rem}
		.progress-bar{width:120px;height:6px;background:#1f2937;border-radius:3px;overflow:hidden;margin-left:1rem}
		.progress-fill{height:100%;border-radius:3px;transition:width 0.3s ease}
		.progress-green{background:#10b981}
		.progress-yellow{background:#f59e0b}
		.progress-red{background:#ef4444}
		@media (max-width: 640px){.toolbar{flex-direction:column;align-items:stretch}.search{max-width:none}.action-btn{width:100%}}
		/* Modal */
		.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.6);display:none;align-items:center;justify-content:center;z-index:9999}
		.modal{background:#1a1a1a;border:1px solid #2a2a2a;border-radius:12px;max-width:900px;width:92%;overflow:hidden}
		.modal-header{padding:1rem 1.25rem;border-bottom:1px solid #2a2a2a;font-size:1.4rem;font-weight:800}
		.modal-body{padding:1.25rem}
		.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.25rem}
		.label{font-size:.9rem;color:#cbd5e1;margin-bottom:.5rem}
		.input, .select{width:100%;background:#0f0f0f;border:1px solid #262626;border-radius:10px;color:#fff;padding:.9rem}
		.modal-actions{display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-top:1.25rem}
		.btn-dark{background:#0f0f0f;border:1px solid #262626;color:#cbd5e1;border-radius:999px;padding:1rem 1.25rem;font-weight:700;cursor:pointer}
	</style>
</head>
<body>
	<header class="header">
		<div class="header-inner">
			<div class="logo-section">
				<a href="<?php echo e(route('dashboard')); ?>" style="display:flex;align-items:center;gap:.5rem;text-decoration:none;">
					<span class="logo">Saber</span>
					<span class="logo-badge">ON</span>
				</a>
			</div>
			
            <nav class="nav">
                <a href="<?php echo e(route('dashboard')); ?>" class="nav-item">Dashboard</a>
                <a href="<?php echo e(route('vitrines')); ?>" class="nav-item">Vitrines</a>
                <a href="<?php echo e(route('usuarios.index')); ?>" class="nav-item">Usuários</a>
                <a href="<?php echo e(route('revendedores')); ?>" class="nav-item active">Revendedores</a>
                <a href="<?php echo e(route('vendas')); ?>" class="nav-item">Vendas</a>
                <a href="<?php echo e(route('atendimento')); ?>" class="nav-item">Atendimento</a>
            </nav>
			
			<div class="header-actions">
				<button class="icon-btn" title="Buscar">
					<i class="fas fa-search"></i>
				</button>
				<button class="icon-btn" title="Notificações">
					<i class="fas fa-bell"></i>
				</button>
                <button class="icon-btn" title="Configurações" onclick="openSettingsModal()">
					<i class="fas fa-cog"></i>
				</button>
			<div class="user-dropdown" style="position: relative;">
					<button id="userBtn" class="user-btn">
						<i class="fas fa-user"></i>
						<i class="fas fa-chevron-down"></i>
					</button>
					<div id="userMenu" class="user-menu">
						<a href="<?php echo e(url('/area-aluno')); ?>">Entrar na área do aluno</a>
						<a href="<?php echo e(route('dashboard')); ?>">Área Administrativa</a>
						<a href="#">Meu Perfil</a>
						<a href="#">Configurações</a>
						<a href="<?php echo e(route('logout')); ?>">Sair</a>
					</div>
				</div>
			</div>
		</div>
	</header>

	<div class="container">
		<?php if(session('success')): ?>
		<div class="alert success" style="background:#063;border:1px solid #0a4;color:#c8facc;padding:.75rem 1rem;border-radius:8px;margin-bottom:1rem;">
			<?php echo e(session('success')); ?>

		</div>
		<?php endif; ?>
		
		<?php if(session('error')): ?>
		<div class="alert error" style="background:#3b0b0b;border:1px solid #6b1f1f;color:#ffc5c5;padding:.75rem 1rem;border-radius:8px;margin-bottom:1rem;">
			<?php echo e(session('error')); ?>

		</div>
		<?php endif; ?>

		<h1 class="page-title">Revendedores</h1>
		<div class="tabs">
			<a href="<?php echo e(route('revendedores')); ?>" class="tab active">Revendedores</a>
			<a href="#" class="tab">Relatórios</a>
			<a href="#" class="tab">Configurações</a>
		</div>

		<div class="toolbar">
			<div class="search">
				<input placeholder="Pesquisar revendedores" />
				<i class="fas fa-search"></i>
			</div>
			<button class="action-btn" id="openNewReseller"><i class="fas fa-user-plus"></i>&nbsp;Novo Revendedor</button>
		</div>

		<div class="segment">
			<?php if(isset($resellers) && count($resellers) > 0): ?>
				<?php $__currentLoopData = $resellers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
				<?php
					$percent = $r['percent'];
					$progressClass = $percent >= 100 ? 'progress-red' : ($percent >= 80 ? 'progress-yellow' : 'progress-green');
					$statusText = $percent >= 100 ? 'Limite Atingido' : ($percent >= 80 ? 'Quase no Limite' : 'OK');
					$statusColor = $percent >= 100 ? '#ef4444' : ($percent >= 80 ? '#f59e0b' : '#10b981');
				?>
				<div class="row">
					<div class="meta" style="width:80px;color:#9ca3af;">#<?php echo e(str_pad($r['id'], 6, '0', STR_PAD_LEFT)); ?></div>
					<div class="avatar"><i class="fas fa-user"></i></div>
					<div style="flex:1;">
						<div style="font-weight:700;display:flex;align-items:center;gap:.5rem;">
							<?php echo e($r['name']); ?>

							<span class="badge" style="background:<?php echo e($r['status'] === 'active' ? '#10b981' : '#6b7280'); ?>;color:#fff;"><?php echo e($r['status'] === 'active' ? 'Ativo' : 'Inativo'); ?></span>
						</div>
						<div class="meta">
							<strong><?php echo e($r['utilizados']); ?></strong> de <strong><?php echo e($r['cota_maxima']); ?></strong> alunos • 
							<span style="color:<?php echo e($percent >= 100 ? '#ef4444' : ($percent >= 80 ? '#f59e0b' : '#10b981')); ?>;"><?php echo e($percent); ?>% utilizado</span>
						</div>
					</div>
					<div style="display:flex;align-items:center;gap:1rem;">
						<div class="progress-bar">
							<div class="progress-fill <?php echo e($progressClass); ?>" style="width:<?php echo e($percent); ?>%"></div>
						</div>
						<span style="font-size:.75rem;color:<?php echo e($statusColor); ?>;font-weight:600;"><?php echo e($statusText); ?></span>
					</div>
					<div class="right">
						<button class="icon-btn" title="Mais opções"><i class="fas fa-ellipsis-h"></i></button>
						<button class="icon-btn" title="Editar" onclick="editReseller(<?php echo e($r['id']); ?>, '<?php echo e($r['name']); ?>', <?php echo e($r['cota_maxima']); ?>, '<?php echo e($r['status']); ?>')"><i class="fas fa-pen"></i></button>
					</div>
				</div>
				<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
			<?php else: ?>
			<div class="row" style="text-align:center;padding:3rem 1.25rem;">
				<div style="width:100%;">
					<div style="font-size:3rem;color:#374151;margin-bottom:1rem;"><i class="fas fa-users"></i></div>
					<div style="font-size:1.2rem;font-weight:600;margin-bottom:.5rem;">Nenhum revendedor cadastrado</div>
					<div style="color:#9ca3af;margin-bottom:1.5rem;">Comece criando seu primeiro revendedor para gerenciar as cotas</div>
					<button class="action-btn" onclick="openResellerModal()"><i class="fas fa-plus"></i>&nbsp;Criar Primeiro Revendedor</button>
				</div>
			</div>
			<?php endif; ?>
		</div>
	</div>

	<!-- Modal Novo Revendedor -->
	<div id="resellerModal" class="modal-overlay">
		<div class="modal">
			<div class="modal-header" id="modalTitle">Novo Revendedor</div>
			<div class="modal-body">
				<form id="resellerForm" onsubmit="saveReseller(event)">
					<input type="hidden" id="resellerId" name="id">
					<div class="form-grid">
						<div>
							<div class="label">Nome do Revendedor</div>
							<input class="input" id="resellerName" name="name" required placeholder="Ex: João Silva">
						</div>
						<div>
							<div class="label">Cota Máxima de Alunos</div>
							<input class="input" id="resellerCota" name="cota_maxima" type="number" min="1" required placeholder="Ex: 100, 500, 1000">
							<div id="quotaInfo" style="font-size:.75rem;color:#9ca3af;margin-top:.25rem;"></div>
						</div>
						<div>
							<div class="label">Status</div>
							<select class="select" id="resellerStatus" name="status">
								<option value="active" selected>Ativo</option>
								<option value="inactive">Inativo</option>
							</select>
						</div>
					</div>
					<div class="modal-actions">
						<button type="button" class="btn-dark" onclick="closeResellerModal()">Cancelar</button>
						<button type="submit" class="action-btn">Salvar & Continuar</button>
					</div>
				</form>
			</div>
		</div>
	</div>

    <!-- Settings Modal -->
    <div id="settingsModal" class="modal-overlay" style="z-index:99999">
        <div class="modal" style="max-width:420px">
            <div class="modal-header">Configurações</div>
            <div class="modal-body" style="display:flex;flex-direction:column;gap:.5rem">
                <a href="<?php echo e(route('config.administradores')); ?>" class="tab" style="padding:.5rem 0">Administradores</a>
                <a href="<?php echo e(route('config.emails')); ?>" class="tab" style="padding:.5rem 0">E-mails</a>
                <a href="<?php echo e(route('config.aparencia')); ?>" class="tab" style="padding:.5rem 0">Aparência</a>
                <a href="<?php echo e(route('config.css-js')); ?>" class="tab" style="padding:.5rem 0">CSS e Javascript</a>
                <a href="<?php echo e(route('config.settings')); ?>" class="tab" style="padding:.5rem 0">Configurações</a>
                <a href="<?php echo e(route('config.gamificacao')); ?>" class="tab" style="padding:.5rem 0">Gamificação</a>
                <div class="modal-actions" style="margin-top:1rem">
                    <button type="button" class="btn-dark" onclick="closeSettingsModal()">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
		// Funcionalidade do menu do usuário
		const userBtn = document.getElementById('userBtn');
		const userMenu = document.getElementById('userMenu');
		
		if (userBtn && userMenu) {
			userBtn.addEventListener('click', () => {
				userMenu.classList.toggle('active');
			});
			
			document.addEventListener('click', e => {
				if (!e.target.closest('.user-dropdown')) {
					userMenu.classList.remove('active');
				}
			});
		}

		// Funcionalidade do modal
		document.getElementById('openNewReseller').addEventListener('click', ()=>{openResellerModal()});
		document.getElementById('resellerModal').addEventListener('click', (e)=>{ if(e.target.id==='resellerModal'){ closeResellerModal(); }});
		document.addEventListener('keydown', (e)=>{ if(e.key==='Escape'){ const m=document.getElementById('resellerModal'); if(m.style.display==='flex') closeResellerModal(); }});

        // Settings modal
        window.openSettingsModal = function(){
            document.getElementById('settingsModal').style.display='flex';
        };
        window.closeSettingsModal = function(){
            document.getElementById('settingsModal').style.display='none';
        };

		function openResellerModal() {
			document.getElementById('modalTitle').textContent = 'Novo Revendedor';
			document.getElementById('resellerForm').reset();
			document.getElementById('resellerId').value = '';
			document.getElementById('resellerModal').style.display = 'flex';
		}

		function editReseller(id, name, cota, status) {
			document.getElementById('modalTitle').textContent = 'Editar Revendedor';
			document.getElementById('resellerId').value = id;
			document.getElementById('resellerName').value = name;
			document.getElementById('resellerCota').value = cota;
			document.getElementById('resellerStatus').value = status;
			
			// Buscar informações do revendedor para mostrar dados atuais
			fetch(`/revendedores/info/${id}`)
				.then(response => response.json())
				.then(data => {
					if (data.success) {
						const quotaInfo = document.getElementById('quotaInfo');
						quotaInfo.innerHTML = `
							<strong>Atual:</strong> ${data.data.utilizados} alunos cadastrados<br>
							<strong>Limite mínimo:</strong> ${data.data.utilizados} alunos (não pode ser menor que o atual)
						`;
						document.getElementById('resellerCota').min = data.data.utilizados;
					}
				})
				.catch(error => {
					console.error('Erro ao buscar informações:', error);
				});
			
			document.getElementById('resellerModal').style.display = 'flex';
		}

		function closeResellerModal() {
			document.getElementById('resellerModal').style.display = 'none';
		}

		function saveReseller(event) {
			event.preventDefault();
			
			const formData = new FormData(event.target);
			const isEdit = formData.get('id') !== '';
			const url = isEdit ? '/revendedores/update' : '/revendedores/store';
			const submitBtn = event.target.querySelector('button[type="submit"]');
			const originalText = submitBtn.innerHTML;
			
			submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Salvando...';
			submitBtn.disabled = true;
			
			fetch(url, {
				method: 'POST',
				body: formData,
				headers: {
					'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
				}
			})
			.then(response => response.json())
			.then(data => {
				if (data.success) {
					submitBtn.innerHTML = '<i class="fas fa-check"></i> Salvo!';
					submitBtn.style.background = '#10b981';
					
					setTimeout(() => {
						location.reload();
					}, 1000);
				} else {
					submitBtn.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Erro!';
					submitBtn.style.background = '#ef4444';
					
					setTimeout(() => {
						submitBtn.innerHTML = originalText;
						submitBtn.disabled = false;
						submitBtn.style.background = '#3b82f6';
					}, 2000);
					
					alert('Erro: ' + (data.message || 'Erro desconhecido'));
				}
			})
			.catch(error => {
				console.error('Error:', error);
				submitBtn.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Erro!';
				submitBtn.style.background = '#ef4444';
				
				setTimeout(() => {
					submitBtn.innerHTML = originalText;
					submitBtn.disabled = false;
					submitBtn.style.background = '#3b82f6';
				}, 2000);
				
				alert('Erro ao salvar revendedor');
			});
		}
	</script>
</body>
</html><?php /**PATH C:\Users\oem\OneDrive\Área de Trabalho\saberon2\resources\views\admin\revendedores.blade.php ENDPATH**/ ?>