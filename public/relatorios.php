<?php
require __DIR__ . '/../app/init.php';
require __DIR__ . '/../app/layout.php';
require_permission(user_can('relatorios') ? 'relatorios' : 'relatorios_view');
$empresaId = current_empresa_id();
$inicio = request_date('inicio', date('Y-m-01'));
$fim = request_date('fim', date('Y-m-d'));
$params = [$empresaId, $inicio . ' 00:00:00', $fim . ' 23:59:59'];
$totalVendas = db_one('SELECT COALESCE(SUM(valor),0) total, COUNT(*) qtd FROM pagamentos WHERE empresa_id=? AND criado_em BETWEEN ? AND ?', $params);
$porForma = db_all('SELECT forma_pagamento, COALESCE(SUM(valor),0) total, COUNT(*) qtd FROM pagamentos WHERE empresa_id=? AND criado_em BETWEEN ? AND ? GROUP BY forma_pagamento ORDER BY total DESC', $params);
$servicos = db_all('SELECT ai.descricao, COALESCE(SUM(ai.quantidade),0) qtd, COALESCE(SUM(ai.total),0) total FROM atendimento_itens ai JOIN atendimentos a ON a.id=ai.atendimento_id WHERE ai.empresa_id=? AND ai.tipo="servico" AND a.status="finalizado" AND a.finalizado_em BETWEEN ? AND ? GROUP BY ai.descricao ORDER BY total DESC LIMIT 20', $params);
$produtos = db_all('SELECT ai.descricao, COALESCE(SUM(ai.quantidade),0) qtd, COALESCE(SUM(ai.total),0) total FROM atendimento_itens ai JOIN atendimentos a ON a.id=ai.atendimento_id WHERE ai.empresa_id=? AND ai.tipo="produto" AND a.status="finalizado" AND a.finalizado_em BETWEEN ? AND ? GROUP BY ai.descricao ORDER BY total DESC LIMIT 20', $params);
$profissionais = db_all('SELECT p.nome, COUNT(DISTINCT a.id) atendimentos, COALESCE(SUM(a.valor_total),0) total FROM atendimentos a LEFT JOIN profissionais p ON p.id=a.profissional_id WHERE a.empresa_id=? AND a.status="finalizado" AND a.finalizado_em BETWEEN ? AND ? GROUP BY p.id,p.nome ORDER BY total DESC', $params);
$comissoes = db_all('SELECT p.nome, COALESCE(SUM(c.valor_comissao),0) total, COUNT(*) qtd FROM comissoes c LEFT JOIN profissionais p ON p.id=c.profissional_id WHERE c.empresa_id=? AND c.criado_em BETWEEN ? AND ? GROUP BY p.id,p.nome ORDER BY total DESC', $params);
$ticket = ((int)($totalVendas['qtd'] ?? 0) > 0) ? ((float)$totalVendas['total'] / (int)$totalVendas['qtd']) : 0;
render_header('Relatórios','Vendas, serviços, produtos e comissões');
?>
<section class="card" style="margin-bottom:16px;">
    <form class="filter-bar" method="get">
        <div class="form-row"><label>Início</label><input type="date" name="inicio" value="<?= e($inicio) ?>"></div>
        <div class="form-row"><label>Fim</label><input type="date" name="fim" value="<?= e($fim) ?>"></div>
        <button class="btn btn-primary">Filtrar</button>
        <button class="btn btn-light" type="button" onclick="window.print()">Imprimir</button>
    </form>
</section>
<div class="grid grid-4">
    <div class="stat-card"><span>Total recebido</span><strong><?= money_br((float)$totalVendas['total']) ?></strong><small><?= (int)$totalVendas['qtd'] ?> pagamento(s)</small></div>
    <div class="stat-card"><span>Ticket médio</span><strong><?= money_br($ticket) ?></strong><small>por pagamento</small></div>
    <div class="stat-card"><span>Serviços diferentes</span><strong><?= count($servicos) ?></strong><small>no período</small></div>
    <div class="stat-card"><span>Comissões</span><strong><?= money_br(array_sum(array_map(fn($c)=>(float)$c['total'],$comissoes))) ?></strong><small>geradas</small></div>
</div>
<div class="grid grid-2" style="margin-top:16px;">
<section class="card"><div class="card-title"><div><h2>Por forma de pagamento</h2><p>Recebimentos agrupados</p></div></div><div class="table-wrap"><table><thead><tr><th>Forma</th><th>Qtd</th><th>Total</th></tr></thead><tbody><?php foreach($porForma as $f): ?><tr><td><?= e(ucfirst($f['forma_pagamento'])) ?></td><td><?= (int)$f['qtd'] ?></td><td><strong><?= money_br((float)$f['total']) ?></strong></td></tr><?php endforeach; ?><?php if(!$porForma): ?><tr><td colspan="3">Sem dados.</td></tr><?php endif; ?></tbody></table></div></section>
<section class="card"><div class="card-title"><div><h2>Por profissional</h2><p>Produção e faturamento</p></div></div><div class="table-wrap"><table><thead><tr><th>Profissional</th><th>Atendimentos</th><th>Total</th></tr></thead><tbody><?php foreach($profissionais as $p): ?><tr><td><?= e($p['nome'] ?: '-') ?></td><td><?= (int)$p['atendimentos'] ?></td><td><strong><?= money_br((float)$p['total']) ?></strong></td></tr><?php endforeach; ?><?php if(!$profissionais): ?><tr><td colspan="3">Sem dados.</td></tr><?php endif; ?></tbody></table></div></section>
<section class="card"><div class="card-title"><div><h2>Serviços mais vendidos</h2><p>Top 20 no período</p></div></div><div class="table-wrap"><table><thead><tr><th>Serviço</th><th>Qtd</th><th>Total</th></tr></thead><tbody><?php foreach($servicos as $s): ?><tr><td><?= e($s['descricao']) ?></td><td><?= (int)$s['qtd'] ?></td><td><strong><?= money_br((float)$s['total']) ?></strong></td></tr><?php endforeach; ?><?php if(!$servicos): ?><tr><td colspan="3">Sem dados.</td></tr><?php endif; ?></tbody></table></div></section>
<section class="card"><div class="card-title"><div><h2>Produtos vendidos</h2><p>Top 20 no período</p></div></div><div class="table-wrap"><table><thead><tr><th>Produto</th><th>Qtd</th><th>Total</th></tr></thead><tbody><?php foreach($produtos as $p): ?><tr><td><?= e($p['descricao']) ?></td><td><?= (int)$p['qtd'] ?></td><td><strong><?= money_br((float)$p['total']) ?></strong></td></tr><?php endforeach; ?><?php if(!$produtos): ?><tr><td colspan="3">Sem dados.</td></tr><?php endif; ?></tbody></table></div></section>
<section class="card"><div class="card-title"><div><h2>Comissões</h2><p>Valores gerados por profissional</p></div></div><div class="table-wrap"><table><thead><tr><th>Profissional</th><th>Itens</th><th>Comissão</th></tr></thead><tbody><?php foreach($comissoes as $c): ?><tr><td><?= e($c['nome'] ?: '-') ?></td><td><?= (int)$c['qtd'] ?></td><td><strong><?= money_br((float)$c['total']) ?></strong></td></tr><?php endforeach; ?><?php if(!$comissoes): ?><tr><td colspan="3">Sem comissões.</td></tr><?php endif; ?></tbody></table></div></section>
</div>
<?php render_footer(); ?>
