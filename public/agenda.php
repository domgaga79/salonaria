<?php
require __DIR__ . '/../app/init.php';
require __DIR__ . '/../app/layout.php';
require_permission(user_can('agenda') ? 'agenda' : 'agenda_view');
$empresaId = current_empresa_id();
$canEdit = user_can('agenda');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $canEdit) {
    csrf_check();
    $id=(int)($_POST['id']??0); $action=$_POST['action']??'';
    if($action==='delete' && $id){ db_exec('UPDATE agendamentos SET status="cancelado", atualizado_em=NOW() WHERE id=? AND empresa_id=?',[$id,$empresaId]); flash('success','Agendamento cancelado.'); redirect('agenda.php?data=' . urlencode($_POST['data_retorno'] ?? date('Y-m-d'))); }
    if($action==='status' && $id){ $status=$_POST['status']??'agendado'; $allowed=['agendado','confirmado','em_atendimento','finalizado','cancelado','faltou']; if(!in_array($status,$allowed,true))$status='agendado'; db_exec('UPDATE agendamentos SET status=?, atualizado_em=NOW() WHERE id=? AND empresa_id=?',[$status,$id,$empresaId]); flash('success','Status atualizado.'); redirect('agenda.php?data=' . urlencode($_POST['data_retorno'] ?? date('Y-m-d'))); }
    $clienteId=(int)($_POST['cliente_id']??0); $profissionalId=(int)($_POST['profissional_id']??0); $servicoId=(int)($_POST['servico_id']??0); $data=$_POST['data_agendamento']?:date('Y-m-d'); $horaInicio=$_POST['hora_inicio']?:'08:00'; $obs=trim($_POST['observacoes']??'');
    $serv = $servicoId ? db_one('SELECT duracao_minutos FROM servicos WHERE id=? AND empresa_id=?',[$servicoId,$empresaId]) : null;
    $dur = (int)($serv['duracao_minutos'] ?? 30);
    $horaFim = date('H:i:s', strtotime($data.' '.$horaInicio) + ($dur*60));
    if(!$clienteId || !$profissionalId){ flash('danger','Informe cliente e profissional.'); }
    elseif($id){ db_exec('UPDATE agendamentos SET cliente_id=?, profissional_id=?, servico_id=?, data_agendamento=?, hora_inicio=?, hora_fim=?, observacoes=?, atualizado_em=NOW() WHERE id=? AND empresa_id=?',[$clienteId,$profissionalId,$servicoId ?: null,$data,$horaInicio,$horaFim,$obs,$id,$empresaId]); flash('success','Agendamento atualizado.'); }
    else { db_exec('INSERT INTO agendamentos (empresa_id,cliente_id,profissional_id,servico_id,data_agendamento,hora_inicio,hora_fim,status,observacoes,criado_em,atualizado_em) VALUES (?,?,?,?,?,?,?,"agendado",?,NOW(),NOW())',[$empresaId,$clienteId,$profissionalId,$servicoId ?: null,$data,$horaInicio,$horaFim,$obs]); flash('success','Agendamento cadastrado.'); }
    redirect('agenda.php?data=' . urlencode($data));
}

$data = request_date('data', date('Y-m-d'));
$profFiltro = (int)($_GET['profissional_id'] ?? 0);
$params = [$empresaId,$data];
$where = 'a.empresa_id=? AND a.data_agendamento=?';
if($profFiltro){ $where .= ' AND a.profissional_id=?'; $params[]=$profFiltro; }
$agenda = db_all("SELECT a.*, c.nome cliente_nome, c.telefone cliente_telefone, p.nome profissional_nome, s.nome servico_nome FROM agendamentos a JOIN clientes c ON c.id=a.cliente_id LEFT JOIN profissionais p ON p.id=a.profissional_id LEFT JOIN servicos s ON s.id=a.servico_id WHERE $where ORDER BY a.hora_inicio",$params);
$clientes = db_all('SELECT id,nome FROM clientes WHERE empresa_id=? AND ativo=1 ORDER BY nome',[$empresaId]);
$profissionais = db_all('SELECT id,nome FROM profissionais WHERE empresa_id=? AND ativo=1 ORDER BY nome',[$empresaId]);
$servicos = db_all('SELECT id,nome,duracao_minutos,preco FROM servicos WHERE empresa_id=? AND ativo=1 ORDER BY nome',[$empresaId]);
$edit = ($canEdit && isset($_GET['edit'])) ? db_one('SELECT * FROM agendamentos WHERE id=? AND empresa_id=?',[(int)$_GET['edit'],$empresaId]) : null;
render_header('Agenda','Agendamentos por data e profissional');
?>
<div class="card" style="margin-bottom:16px;">
    <form class="filter-bar" method="get">
        <div class="form-row"><label>Data</label><input type="date" name="data" value="<?= e($data) ?>"></div>
        <div class="form-row"><label>Profissional</label><select name="profissional_id"><option value="0">Todos</option><?php foreach($profissionais as $p): ?><option value="<?= (int)$p['id'] ?>" <?= $profFiltro===(int)$p['id']?'selected':'' ?>><?= e($p['nome']) ?></option><?php endforeach; ?></select></div>
        <button class="btn btn-light" type="submit">Filtrar</button>
        <?php if($canEdit): ?><a class="btn btn-gold" href="agenda.php?data=<?= e(date('Y-m-d')) ?>">Hoje</a><?php endif; ?>
    </form>
</div>

<div class="grid <?= $canEdit ? 'grid-2' : '' ?>">
<?php if($canEdit): ?>
<section class="card"><div class="card-title"><div><h2><?= $edit?'Editar agendamento':'Novo agendamento' ?></h2><p>Escolha cliente, profissional, serviço e horário</p></div></div>
<form method="post" class="form-grid"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>">
<div class="form-row"><label>Cliente</label><select name="cliente_id" required><option value="">Selecione</option><?php foreach($clientes as $c): ?><option value="<?= (int)$c['id'] ?>" <?= ((int)($edit['cliente_id']??0)===(int)$c['id'])?'selected':'' ?>><?= e($c['nome']) ?></option><?php endforeach; ?></select></div>
<div class="form-row"><label>Profissional</label><select name="profissional_id" required><option value="">Selecione</option><?php foreach($profissionais as $p): ?><option value="<?= (int)$p['id'] ?>" <?= ((int)($edit['profissional_id']??0)===(int)$p['id'])?'selected':'' ?>><?= e($p['nome']) ?></option><?php endforeach; ?></select></div>
<div class="form-row"><label>Serviço</label><select name="servico_id"><option value="">Sem serviço definido</option><?php foreach($servicos as $s): ?><option value="<?= (int)$s['id'] ?>" <?= ((int)($edit['servico_id']??0)===(int)$s['id'])?'selected':'' ?>><?= e($s['nome']) ?> · <?= money_br((float)$s['preco']) ?> · <?= (int)$s['duracao_minutos'] ?> min</option><?php endforeach; ?></select></div>
<div class="grid grid-2"><div class="form-row"><label>Data</label><input type="date" name="data_agendamento" value="<?= e($edit['data_agendamento']??$data) ?>" required></div><div class="form-row"><label>Hora início</label><input type="time" name="hora_inicio" value="<?= e(substr($edit['hora_inicio']??'08:00',0,5)) ?>" required></div></div>
<div class="form-row"><label>Observações</label><textarea name="observacoes"><?= e($edit['observacoes']??'') ?></textarea></div>
<div class="actions"><button class="btn btn-primary">Salvar agendamento</button><?php if($edit): ?><a class="btn btn-light" href="agenda.php?data=<?= e($data) ?>">Cancelar</a><?php endif; ?></div>
</form></section>
<?php endif; ?>
<section class="card"><div class="card-title"><div><h2><?= date_br($data) ?></h2><p><?= count($agenda) ?> horário(s)</p></div></div>
<?php if(!$agenda): ?><div class="empty-state">Nenhum agendamento para esta data.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Horário</th><th>Cliente</th><th>Serviço</th><th>Status</th><th>Ações</th></tr></thead><tbody>
<?php foreach($agenda as $a): ?><tr><td><strong><?= e(substr($a['hora_inicio'],0,5)) ?></strong><br><small>até <?= e(substr($a['hora_fim'],0,5)) ?></small></td><td><?= e($a['cliente_nome']) ?><br><small><?= e($a['cliente_telefone']?:'-') ?></small></td><td><?= e($a['servico_nome']?:'-') ?><br><small><?= e($a['profissional_nome']?:'-') ?></small></td><td><?= status_badge($a['status']) ?></td><td class="table-actions"><?php if($canEdit): ?><a class="btn btn-light btn-sm" href="agenda.php?data=<?= e($data) ?>&edit=<?= (int)$a['id'] ?>">Editar</a><form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><input type="hidden" name="data_retorno" value="<?= e($data) ?>"><select name="status"><option value="confirmado">Confirmar</option><option value="em_atendimento">Em atendimento</option><option value="finalizado">Finalizado</option><option value="faltou">Faltou</option></select><button class="btn btn-light btn-sm">OK</button></form><form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><input type="hidden" name="data_retorno" value="<?= e($data) ?>"><button class="btn btn-danger btn-sm" data-confirm="Cancelar agendamento?">Cancelar</button></form><?php endif; ?><a class="btn btn-gold btn-sm" href="novo_atendimento.php?agendamento_id=<?= (int)$a['id'] ?>">Atender</a></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
</div>
<?php render_footer(); ?>
