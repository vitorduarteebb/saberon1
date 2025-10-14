<?php
require_once 'config/init.php';

header('Content-Type: application/json');

// Verificar autenticação/admin
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Acesso negado']);
    exit;
}

// Método permitido
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

// Obter body (JSON ou x-www-form-urlencoded)
$raw = file_get_contents('php://input');
$input = json_decode($raw, true);
if (!$input) {
    // fallback para form data
    $input = [
        'module_id' => $_POST['module_id'] ?? null,
        'status' => $_POST['status'] ?? null,
    ];
}

if (!isset($input['module_id'], $input['status'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
    exit;
}

$module_id = (int)$input['module_id'];
$status = trim((string)$input['status']);

// Validar status permitido pela UI
$allowedStatuses = ['published', 'draft', 'unlisted', 'hidden'];
if (!in_array($status, $allowedStatuses, true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Status inválido']);
    exit;
}

try {
    $stmt = $pdo->prepare('UPDATE produto_modulos SET status = ? WHERE id = ?');
    $ok = $stmt->execute([$status, $module_id]);

    if ($ok) {
        // Limpar cache se disponível
        if (function_exists('clearStudentAreaCache')) {
            clearStudentAreaCache();
        }
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Falha ao atualizar']);
    }
} catch (Throwable $e) {
    error_log('Erro ao atualizar status do módulo: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro interno']);
}
?>
