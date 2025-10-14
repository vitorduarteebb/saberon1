<?php
require_once 'config/init.php';

// Apenas admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
	header('Location: index.php');
	exit;
}

$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['success_message'], $_SESSION['error_message']);

// Ações rápidas via POST (arquivar/ativar)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quick_action'])) {
	$action = $_POST['quick_action'];
	$id = (int)($_POST['id'] ?? 0);
	if ($id) {
		try {
			if ($action === 'archive') {
				$pdo->prepare('UPDATE pacotes_acesso SET status="arquivado" WHERE id=?')->execute([$id]);
				$_SESSION['success_message'] = 'Entrega arquivada.';
			} elseif ($action === 'activate') {
				$pdo->prepare('UPDATE pacotes_acesso SET status="ativo" WHERE id=?')->execute([$id]);
				$_SESSION['success_message'] = 'Entrega reativada.';
			}
		} catch (Throwable $e) {
			$_SESSION['error_message'] = 'Erro: ' . $e->getMessage();
		}
	}
	header('Location: entregas.php');
	exit;
}

// Criar pacote
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_package') {
	$nome = trim($_POST['nome'] ?? '');
	$modalidade = $_POST['modalidade'] ?? 'venda_unica';
	$postback = trim($_POST['postback_url'] ?? '');
	$vitrines = $_POST['vitrines'] ?? [];

	if ($nome === '') {
		$_SESSION['error_message'] = 'Nome da Entrega é obrigatório.';
		header('Location: entregas.php');
		exit;
	}

	try {
		$pdo->beginTransaction();
		$stmt = $pdo->prepare('INSERT INTO pacotes_acesso (nome, modalidade_venda, postback_url) VALUES (?, ?, ?)');
		$stmt->execute([$nome, $modalidade, $postback]);
		$pacoteId = (int)$pdo->lastInsertId();

		if (!empty($vitrines)) {
			$stmt = $pdo->prepare('INSERT INTO pacote_vitrines (pacote_id, vitrine_id) VALUES (?, ?)');
			foreach ($vitrines as $vitrineId) {
				$stmt->execute([$pacoteId, (int)$vitrineId]);
			}
		}

		$pdo->commit();
		$_SESSION['success_message'] = 'Entrega criada com sucesso!';
	} catch (Throwable $e) {
		$pdo->rollBack();
		$_SESSION['error_message'] = 'Erro: ' . $e->getMessage();
	}

	header('Location: entregas.php');
	exit;
}

// Busca e filtro
$q = trim($_GET['q'] ?? '');
$filter = $_GET['filter'] ?? 'todos';
$where = 'WHERE 1=1';
$params = [];
if ($q !== '') { $where .= ' AND nome LIKE ?'; $params[] = "%$q%"; }
if ($filter === 'ativos') { $where .= ' AND status="ativo"'; }
if ($filter === 'arquivados') { $where .= ' AND status="arquivado"'; }

$vitrines = $pdo->query('SELECT id, titulo as name, status FROM vitrines ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
$stmt = $pdo->prepare("SELECT * FROM pacotes_acesso $where ORDER BY created_at DESC");
$stmt->execute($params);
$pacotes = $stmt->fetchAll(PDO::FETCH_ASSOC);
$pacoteVitrines = $pdo->query('SELECT pacote_id, vitrine_id FROM pacote_vitrines')->fetchAll(PDO::FETCH_ASSOC);
$pacoteIdToVitrines = [];
foreach ($pacoteVitrines as $pv) {
	$pacoteIdToVitrines[$pv['pacote_id']][] = (int)$pv['vitrine_id'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Entregas - Saber ON</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
	<style>
		body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#0f0f0f; color:#fff; margin:0; }
		.header { background:#000; border-bottom:1px solid #333; padding:1rem 2rem; }
		.header-inner { max-width:1200px; margin:0 auto; display:flex; align-items:center; gap:2rem; }
		.nav a { color:#9ca3af; text-decoration:none; font-weight:600; padding:0.5rem 1rem; border-radius:8px; }
		.nav a.active { color:#60a5fa; }
		.container { max-width:1200px; margin:1.25rem auto; padding:0 2rem; }
		.page-title{font-size:2rem;font-weight:800;margin-bottom:.25rem}
		.tabs{display:flex;gap:2rem;border-bottom:1px solid #2a2a2a;margin-bottom:1rem}
		.tab{background:none;border:none;color:#9ca3af;font-weight:600;padding:0.75rem 0;cursor:pointer;position:relative;text-decoration:none}
		.tab:hover{color:#fff}
		.tab.active{color:#60a5fa}
		.tab.active::after{content:'';position:absolute;left:0;right:0;bottom:-1px;height:2px;background:#60a5fa}
		.toolbar{display:flex;gap:1rem;align-items:center;}
		.search{flex:1;position:relative}
		.search input{width:100%;background:#111;border:1px solid #262626;border-radius:999px;color:#fff;padding:0.9rem 2.5rem 0.9rem 1rem}
		.search i{position:absolute;right:0.9rem;top:50%;transform:translateY(-50%);color:#9ca3af}
		.btn{border:none;background:#3b82f6;color:#fff;padding:0.8rem 1.25rem;border-radius:999px;font-weight:700;cursor:pointer}
		.btn:hover{background:#2563eb}
		.select{background:#1b1b1b;border:1px solid #2a2a2a;border-radius:10px;color:#fff;padding:0.55rem 0.75rem}
		.list{background:#141414;border:1px solid #2a2a2a;border-radius:12px;margin-top:1rem}
		.row{display:flex;align-items:center;padding:1rem 1.25rem;border-top:1px solid #222}
		.row:first-child{border-top:none}
		.thumb{width:44px;height:44px;border-radius:10px;background:#1f2937;display:flex;align-items:center;justify-content:center;color:#9ca3af;margin-right:1rem}
		.title{font-weight:700}
		.sub{font-size:0.8rem;color:#9ca3af;margin-top:0.25rem}
		.actions{margin-left:auto;display:flex;gap:0.5rem}
		.icon-btn{width:34px;height:34px;border-radius:50%;background:#1f2937;border:1px solid #374151;color:#cbd5e1;display:flex;align-items:center;justify-content:center;cursor:pointer}
		.badge{padding:0.25rem 0.6rem;border:1px solid #374151;border-radius:999px;color:#cbd5e1;font-size:0.75rem}
		.alert{padding:0.75rem 1rem;border-radius:8px;margin-bottom:1rem}
		.alert.success{background:#063;color:#c8facc;border:1px solid #0a4}
		.alert.error{background:#3b0b0b;color:#ffc5c5;border:1px solid #6b1f1f}
		.small{font-size:0.85rem;color:#9ca3af}

		/* Formulário bonito */
		.card{background:#141414;border:1px solid #2a2a2a;border-radius:14px}
		.card-header{padding:1rem 1.25rem;border-bottom:1px solid #222;font-weight:800}
		.card-body{padding:1.25rem}
		.form-grid{display:grid;grid-template-columns:1.2fr 0.8fr;gap:1.25rem}
		.label{font-size:0.85rem;color:#9ca3af;font-weight:600;margin-bottom:0.45rem}
		.input{width:100%;background:#111;border:1px solid #262626;border-radius:10px;color:#fff;padding:0.85rem}
		.table{width:100%;border-collapse:separate;border-spacing:0 10px}
		.table thead th{font-size:0.75rem;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em;font-weight:700;padding:0 0.5rem}
		.table tbody tr{background:#101010;border:1px solid #232323}
		.table tbody td{padding:0.9rem 0.5rem;border-top:1px solid #232323;border-bottom:1px solid #232323}
		.table tbody tr td:first-child{border-left:1px solid #232323;border-top-left-radius:10px;border-bottom-left-radius:10px}
		.table tbody tr td:last-child{border-right:1px solid #232323;border-top-right-radius:10px;border-bottom-right-radius:10px}
		.status-pill{display:inline-block;padding:0.25rem 0.6rem;border-radius:999px;font-size:0.75rem;border:1px solid #2f2f2f;color:#cbd5e1}
		/* Toggle slim */
		.toggle-slim{position:relative;display:inline-block;width:38px;height:22px}
		.toggle-slim input{display:none}
		.toggle-slim span{position:absolute;cursor:pointer;top:0;left:0;right:0;bottom:0;background:#2a2a2a;border-radius:999px;transition:all .2s}
		.toggle-slim span:before{content:'';position:absolute;height:16px;width:16px;left:3px;top:3px;background:#9ca3af;border-radius:50%;transition:all .2s}
		.toggle-slim input:checked + span{background:#3b82f6}
		.toggle-slim input:checked + span:before{transform:translateX(16px);background:#fff}

		/* Modal para Nova Entrega */
		.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.6);display:none;align-items:center;justify-content:center;z-index:9999}
		.modal{background:#141414;border:1px solid #2a2a2a;border-radius:14px;padding:1.25rem;max-width:900px;width:90%}
		.modal-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;font-weight:800}
		.close-btn{background:#1f2937;border:1px solid #374151;color:#cbd5e1;border-radius:8px;padding:.4rem .6rem;cursor:pointer}
		.form-grid{display:grid;grid-template-columns:1.2fr 0.8fr;gap:1.25rem}
		.label{font-size:0.85rem;color:#9ca3af;font-weight:600;margin-bottom:0.45rem}
		.input{width:100%;background:#111;border:1px solid #262626;border-radius:10px;color:#fff;padding:0.85rem}
		.select-full{width:100%}
		.table{width:100%;border-collapse:separate;border-spacing:0 10px}
		.table thead th{font-size:0.75rem;color:#9ca3af;text-transform:uppercase;letter-spacing:.06em;font-weight:700;padding:0 0.5rem}
		.table tbody tr{background:#101010;border:1px solid #232323}
		.table tbody td{padding:0.9rem 0.5rem;border-top:1px solid #232323;border-bottom:1px solid #232323}
		.table tbody tr td:first-child{border-left:1px solid #232323;border-top-left-radius:10px;border-bottom-left-radius:10px}
		.table tbody tr td:last-child{border-right:1px solid #232323;border-top-right-radius:10px;border-bottom-right-radius:10px}
		.status-pill{display:inline-block;padding:0.25rem 0.6rem;border-radius:999px;font-size:0.75rem;border:1px solid #2f2f2f;color:#cbd5e1}

		/* Barra de ações inferior para seleção */
		.bottom-actions{position:sticky;bottom:0;left:0;right:0;background:rgba(15,15,15,.9);backdrop-filter:blur(4px);border-top:1px solid #2a2a2a;padding:0.75rem 2rem;display:flex;justify-content:flex-end}

		/* Novos estilos organizados */
		.main-content { flex: 1; padding: 2rem; max-width: 1200px; margin: 0 auto; width: 100%; }
		.page-header { margin-bottom: 2rem; }
		.page-title { font-size: 2rem; font-weight: 800; color: #fff; margin: 0 0 0.5rem 0; }
		.page-description { color: #9ca3af; font-size: 1rem; margin: 0; }
		
		.content-tabs { display: flex; gap: 2rem; border-bottom: 1px solid #374151; margin-bottom: 2rem; }
		.content-tab { display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem 0; color: #9ca3af; text-decoration: none; font-weight: 600; transition: color 0.2s; }
		.content-tab:hover { color: #fff; }
		.content-tab.active { color: #3bbcf2; position: relative; }
		.content-tab.active::after { content: ''; position: absolute; left: 0; right: 0; bottom: -1px; height: 2px; background: #3bbcf2; }
		
		.page-toolbar { display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 2rem; }
		.toolbar-left { display: flex; align-items: center; gap: 1rem; }
		.toolbar-right { display: flex; align-items: center; gap: 1rem; }
		
		.search-form { flex: 1; max-width: 400px; }
		.search-input-group { position: relative; }
		.search-input { width: 100%; background: #1a1a1a; border: 1px solid #374151; border-radius: 8px; color: #fff; padding: 0.75rem 3rem 0.75rem 1rem; font-size: 0.875rem; }
		.search-input:focus { outline: none; border-color: #60a5fa; }
		.search-btn { position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); background: none; border: none; color: #9ca3af; cursor: pointer; padding: 0.5rem; }
		
		.filter-form { margin: 0; }
		.filter-select { background: #1a1a1a; border: 1px solid #374151; border-radius: 8px; color: #fff; padding: 0.75rem 1rem; font-size: 0.875rem; cursor: pointer; }
		.filter-select:focus { outline: none; border-color: #60a5fa; }
		
		.btn-primary { background: #3b82f6; color: #fff; border: none; padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; transition: background 0.2s; }
		.btn-primary:hover { background: #2563eb; }
		
		.deliveries-section { margin-bottom: 2rem; }
		.section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
		.section-title { display: flex; align-items: center; gap: 0.5rem; font-size: 1.25rem; font-weight: 700; color: #fff; margin: 0; }
		.deliveries-count { background: #374151; color: #9ca3af; padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.875rem; }
		
		.empty-state { text-align: center; padding: 3rem 2rem; background: #1a1a1a; border: 1px solid #374151; border-radius: 12px; }
		.empty-icon { font-size: 3rem; color: #9ca3af; margin-bottom: 1rem; }
		.empty-state h4 { font-size: 1.25rem; font-weight: 600; color: #fff; margin: 0 0 0.5rem 0; }
		.empty-state p { color: #9ca3af; margin: 0 0 1.5rem 0; }
		
		.deliveries-list { display: flex; flex-direction: column; gap: 1rem; }
		.delivery-item { display: flex; align-items: center; gap: 1rem; padding: 1.5rem; background: #1a1a1a; border: 1px solid #374151; border-radius: 12px; transition: border-color 0.2s; }
		.delivery-item:hover { border-color: #60a5fa; }
		
		.delivery-select { flex-shrink: 0; }
		.delivery-info { display: flex; align-items: center; gap: 1rem; flex: 1; }
		.delivery-thumb { width: 50px; height: 50px; background: #374151; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #60a5fa; font-size: 1.25rem; }
		.delivery-details { flex: 1; }
		.delivery-name { font-size: 1.125rem; font-weight: 600; color: #fff; margin: 0 0 0.5rem 0; }
		.delivery-meta { display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem; }
		.delivery-id { background: #374151; color: #9ca3af; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.75rem; font-family: monospace; }
		.delivery-date { color: #9ca3af; font-size: 0.875rem; }
		.delivery-type { color: #60a5fa; font-size: 0.875rem; font-weight: 600; }
		.delivery-vitrines { display: flex; align-items: center; gap: 0.5rem; color: #9ca3af; font-size: 0.875rem; }
		
		.delivery-actions { display: flex; align-items: center; gap: 0.75rem; }
		.status-badge { padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; }
		.status-active { background: rgba(34, 197, 94, 0.1); color: #22c55e; border: 1px solid rgba(34, 197, 94, 0.3); }
		.status-archived { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); }
		
		.action-form { margin: 0; }
		.action-btn { width: 36px; height: 36px; background: #374151; border: 1px solid #4b5563; border-radius: 8px; color: #9ca3af; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; }
		.action-btn:hover { background: #4b5563; color: #fff; border-color: #60a5fa; }
		
		.alert { padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem; }
		.alert-success { background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); color: #22c55e; }
		.alert-error { background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444; }
	</style>
</head>
<body>
	<?php include 'includes/header.php'; ?>
	<main class="main-content">
		<div class="page-header">
			<h1 class="page-title">Entregas</h1>
			<p class="page-description">Gerencie os pacotes de acesso e entregas do sistema</p>
		</div>

		<?php if ($success_message): ?>
			<div class="alert alert-success">
				<i class="fas fa-check-circle"></i>
				<?= htmlspecialchars($success_message) ?>
			</div>
		<?php endif; ?>

		<?php if ($error_message): ?>
			<div class="alert alert-error">
				<i class="fas fa-exclamation-circle"></i>
				<?= htmlspecialchars($error_message) ?>
			</div>
		<?php endif; ?>

		<div class="content-tabs">
			<a href="vitrines.php" class="content-tab">
				<i class="fas fa-store"></i>
				Produtos
			</a>
			<a href="entregas.php" class="content-tab active">
				<i class="fas fa-truck"></i>
				Entregas
			</a>
			<!-- Banners oculto por solicitação -->
		</div>

		<div class="page-toolbar">
			<div class="toolbar-left">
				<form class="search-form" method="get">
					<div class="search-input-group">
						<input name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Pesquisar entregas..." class="search-input">
						<button type="submit" class="search-btn">
							<i class="fas fa-search"></i>
						</button>
					</div>
				</form>
				<form method="get" class="filter-form">
					<select class="filter-select" name="filter" onchange="this.form.submit()">
						<option value="todos" <?= $filter==='todos'?'selected':'' ?>>Mostrar todos</option>
						<option value="ativos" <?= $filter==='ativos'?'selected':'' ?>>Apenas ativos</option>
						<option value="arquivados" <?= $filter==='arquivados'?'selected':'' ?>>Arquivados</option>
					</select>
				</form>
			</div>
			<div class="toolbar-right">
				<button class="btn btn-primary" onclick="openCreate()">
					<i class="fas fa-plus"></i>
					Nova Entrega
				</button>
			</div>
		</div>

		<div class="deliveries-section">
			<div class="section-header">
				<h3 class="section-title">
					<i class="fas fa-truck"></i>
					Entregas Disponíveis
				</h3>
				<span class="deliveries-count"><?= count($pacotes) ?> entregas</span>
			</div>

			<?php if (empty($pacotes)): ?>
				<div class="empty-state">
					<div class="empty-icon">
						<i class="fas fa-truck"></i>
					</div>
					<h4>Nenhuma entrega encontrada</h4>
					<p>Crie sua primeira entrega para começar a gerenciar os pacotes de acesso.</p>
					<button class="btn btn-primary" onclick="openCreate()">
						<i class="fas fa-plus"></i>
						Criar Primeira Entrega
					</button>
				</div>
			<?php else: ?>
				<div class="deliveries-list">
					<?php foreach ($pacotes as $p): $ids=$pacoteIdToVitrines[$p['id']]??[]; ?>
					<div class="delivery-item">
						<div class="delivery-select">
							<label class="toggle-slim">
								<input type="checkbox" class="select-package" value="<?= $p['id'] ?>">
								<span></span>
							</label>
						</div>
						<div class="delivery-info">
							<div class="delivery-thumb">
								<i class="fas fa-box"></i>
							</div>
							<div class="delivery-details">
								<h4 class="delivery-name"><?= htmlspecialchars($p['nome']) ?></h4>
								<div class="delivery-meta">
									<span class="delivery-id">#<?= str_pad($p['id'],4,'0',STR_PAD_LEFT) ?></span>
									<span class="delivery-date"><?= $p['created_at'] ?></span>
									<span class="delivery-type"><?= $p['modalidade_venda']==='assinatura'?'Assinatura':'Venda única' ?></span>
								</div>
								<?php if (!empty($ids)): ?>
									<div class="delivery-vitrines">
										<i class="fas fa-store"></i>
										<span><?= count($ids) ?> vitrine(s) vinculada(s)</span>
									</div>
								<?php endif; ?>
							</div>
						</div>
						<div class="delivery-actions">
							<span class="status-badge <?= $p['status']==='arquivado'?'status-archived':'status-active' ?>">
								<?= $p['status']==='arquivado'?'Arquivado':'Ativo' ?>
							</span>
							<form method="post" class="action-form">
								<input type="hidden" name="id" value="<?= $p['id'] ?>">
								<input type="hidden" name="quick_action" value="<?= $p['status']==='arquivado'?'activate':'archive' ?>">
								<button class="action-btn" title="<?= $p['status']==='arquivado'?'Reativar':'Arquivar' ?>">
									<i class="fas <?= $p['status']==='arquivado'?'fa-box-open':'fa-archive' ?>"></i>
								</button>
							</form>
							<button class="action-btn" title="Editar" onclick="prefillFromExisting(<?= $p['id'] ?>);openCreate();return false;">
								<i class="fas fa-pen"></i>
							</button>
						</div>
					</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="bottom-actions">
			<button class="btn btn-primary" onclick="applySelection()">
				<i class="fas fa-check"></i>
				Salvar seleção
			</button>
		</div>
	</main>

	<!-- Modal Nova Entrega -->
	<div id="createModal" class="modal-overlay">
		<div class="modal">
			<div class="modal-header">
				<div>Nova Entrega</div>
				<button class="close-btn" onclick="closeCreate()">Fechar</button>
			</div>
			<form method="post">
				<input type="hidden" name="action" value="save_package">
				<div class="form-grid">
					<div>
						<div class="label">Nome da Entrega</div>
						<input class="input" name="nome" id="nomeEntrega" placeholder="Ex.: Combo Bônus" required>
					</div>
					<div>
						<div class="label">Modalidade de Venda</div>
						<select class="select select-full" name="modalidade" id="modalidadeEntrega">
							<option value="venda_unica">Venda única</option>
							<option value="assinatura">Assinatura</option>
						</select>
					</div>
				</div>
				<div style="margin-top:1rem;">
					<div class="label">URL Postback</div>
					<input class="input" name="postback_url" id="postbackEntrega" placeholder="https://seusite.com/api/postback/gateway">
				</div>

				<div class="label" style="margin-top:1rem;font-weight:800;">Selecionar vitrines deste pacote</div>
				<table class="table">
					<thead><tr><th style="width:120px;">Incluir</th><th>Vitrine</th><th style="width:140px;">Status</th></tr></thead>
					<tbody>
						<?php foreach ($vitrines as $v): ?>
						<tr>
							<td>
								<label class="toggle-slim">
									<input type="checkbox" name="vitrines[]" value="<?= $v['id'] ?>">
									<span></span>
								</label>
							</td>
							<td><?= htmlspecialchars($v['name']) ?></td>
							<td><span class="status-pill"><?= htmlspecialchars($v['status']) ?></span></td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<div style="display:flex;justify-content:flex-end;margin-top:1rem;">
					<button class="btn" type="submit"><i class="fas fa-save"></i>&nbsp;Salvar Pacote</button>
				</div>
			</form>
		</div>
	</div>

	<script>
		function openCreate(){ document.getElementById('createModal').style.display='flex'; }
		function closeCreate(){ document.getElementById('createModal').style.display='none'; }
		function prefillFromExisting(id){ const row=[...document.querySelectorAll('.row')].find(r=>r.querySelector('form input[name="id"]').value==id); if(!row) return; document.getElementById('nomeEntrega').value=row.querySelector('.title').textContent.trim(); }
		function applySelection(){ const ids=[...document.querySelectorAll('.select-package:checked')].map(i=>i.value); alert(ids.length?`Selecionados: ${ids.join(', ')}`:'Nenhuma entrega selecionada.'); }
		// Fechar modal ao clicar fora
		document.getElementById('createModal').addEventListener('click',e=>{ if(e.target.id==='createModal') closeCreate(); });
	</script>
</body>
</html>
