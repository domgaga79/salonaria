<?php
require __DIR__ . '/../app/init.php';
require __DIR__ . '/../app/layout.php';
require_permission(user_can('atendimentos') ? 'atendimentos' : 'atendimentos_view');
$empresaId = current_empresa_id();
$status = $_GET['status'] ?? '';
$q = trim($_GET['q'] ?? '');
$params = [$empresaId];
$where = 'at.empresa_id=?';
if (in_array($status, ['em_atendimento','finalizado','cancelado'], true)) { $where .= ' AND at.status=?'; $params[] = $status; }
if ($q !== '') { $where .= ' AND (c.nome LIKE ? OR p.nome LIKE ?)'; $params[]='%'.$q.'%'; $params[]='%'.$q.'%'; }
$atendimentos = db_all("SELECT at.*, c.nome cliente_nome, p.nome profissional_nome FROM atendimentos at LEFT JOIN clientes c ON c.id=at.cliente_id LEFT JOIN profissionais p ON p.id=at.profissional_id WHERE $where ORDER BY at.id DESC LIMIT 200", $params);
render_header('Atendimentos', 'Comandas de clientes e serviços realizados');
?>
<section class="card">
    <div class="actions-between" style="margin-bottom:16px;">
        <div><h2 style="margin:0;">Atendimentos</h2><p style="margin:3px 0;color:var(--muted);">Controle de comandas do salão/barbearia</p></div>
        <?php if(user_can('atendimentos')): ?><a class="btn btn-gold" href="novo_atendimento.php">Novo atendimento</a><?php endif; ?>
    </div>
    <form class="filter-bar" method="get">
        <div class="form-row"><label>Status</label><select name="status"><option value="">Todos</option><option value="em_atendimento" <?= $status==='em_atendimento'?'selected':'' ?>>Em atendimento</option><option value="finalizado" <?= $status==='finalizado'?'selected':'' ?>>Finalizado</option><option value="cancelado" <?= $status==='cancelado'?'selected':'' ?>>Cancelado</option></select></div>
        <div class="form-row"><label>Busca</label><input name="q" value="<?= e($q) ?>" placeholder="Cliente ou profissional"></div>
        <button class="btn btn-light">Filtrar</button>
        <a class="btn btn-light" href="atendimentos.php">Limpar</a>
    </form>
    <div class="table-wrap"><table><thead><tr><th>#</th><th>Cliente</th><th>Profissional</th><th>Total</th><th>Status</th><th>Criado em</th><th>Ações</th></tr></thead><tbody>
    <?php foreach($atendimentos as $a): ?><tr><td><strong>#<?= (int)$a['id'] ?></strong></td><td><?= e($a['cliente_nome'] ?: 'Cliente avulso') ?></td><td><?= e($a['profissional_nome'] ?: '-') ?></td><td><strong><?= money_br((float)$a['valor_total']) ?></strong></td><td><?= status_badge($a['status']) ?></td><td><?= datetime_br($a['criado_em']) ?></td><td><a class="btn btn-light btn-sm" href="atendimento_ver.php?id=<?= (int)$a['id'] ?>">Abrir</a></td></tr><?php endforeach; ?>
    <?php if(!$atendimentos): ?><tr><td colspan="7">Nenhum atendimento encontrado.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
<?php render_footer(); ?>
