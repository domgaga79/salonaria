<?php
require __DIR__ . '/../app/init.php';
require_permission('atendimentos');
$token = $_GET['csrf'] ?? '';
if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    http_response_code(419);
    exit('Token inválido.');
}
$empresaId = current_empresa_id();
$id = (int)($_GET['id'] ?? 0);
$at = db_one('SELECT * FROM atendimentos WHERE id=? AND empresa_id=?', [$id,$empresaId]);
if (!$at) { flash('danger','Atendimento não encontrado.'); redirect('atendimentos.php'); }
if ($at['status'] === 'finalizado') { flash('danger','Não é possível cancelar atendimento finalizado.'); redirect('atendimento_ver.php?id='.$id); }
db_exec('UPDATE atendimentos SET status="cancelado", atualizado_em=NOW() WHERE id=? AND empresa_id=?', [$id,$empresaId]);
log_action('atendimento_cancelado','atendimentos',$id,'Atendimento cancelado');
flash('success','Atendimento cancelado.');
redirect('atendimentos.php');
