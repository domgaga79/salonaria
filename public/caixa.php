<?php
require __DIR__ . '/../app/init.php';
require __DIR__ . '/../app/layout.php';
require_permission('caixa');
$empresaId = current_empresa_id();
$caixa = caixa_aberto($empresaId);

function caixa_resumo(int $caixaId, int $empresaId): array {
    $movs = db_all('SELECT tipo, origem, forma_pagamento, COALESCE(SUM(valor),0) total FROM caixa_movimentos WHERE caixa_id=? AND empresa_id=? GROUP BY tipo, origem, forma_pagamento', [$caixaId, $empresaId]);
    $formas = db_all('SELECT forma_pagamento, COALESCE(SUM(valor),0) total FROM pagamentos WHERE caixa_id=? AND empresa_id=? GROUP BY forma_pagamento', [$caixaId, $empresaId]);
    $entrada = $saida = $sangria = $reforco = $vendas = 0.0;
    foreach ($movs as $m) {
        if ($m['tipo'] === 'entrada') $entrada += (float)$m['total'];
        if ($m['tipo'] === 'saida') $saida += (float)$m['total'];
        if ($m['tipo'] === 'sangria') $sangria += (float)$m['total'];
        if ($m['tipo'] === 'reforco') $reforco += (float)$m['total'];
        if ($m['origem'] === 'venda') $vendas += (float)$m['total'];
    }
    return compact('entrada','saida','sangria','reforco','vendas','formas');
}

$resumo = $caixa ? caixa_resumo((int)$caixa['id'], $empresaId) : null;
$movimentos = $caixa ? db_all('SELECT cm.*, u.nome usuario_nome FROM caixa_movimentos cm LEFT JOIN usuarios u ON u.id=cm.usuario_id WHERE cm.caixa_id=? AND cm.empresa_id=? ORDER BY cm.id DESC LIMIT 120', [$caixa['id'], $empresaId]) : [];
$ultimos = db_all('SELECT c.*, ua.nome aberto_por_nome, uf.nome fechado_por_nome FROM caixas c LEFT JOIN usuarios ua ON ua.id=c.aberto_por LEFT JOIN usuarios uf ON uf.id=c.fechado_por WHERE c.empresa_id=? ORDER BY c.id DESC LIMIT 8', [$empresaId]);
$abertos = db_one('SELECT COUNT(*) total FROM atendimentos WHERE empresa_id=? AND status="em_atendimento"', [$empresaId])['total'] ?? 0;
render_header('Caixa', 'Abertura, movimentações e fechamento');
?>
<?php if(!$caixa): ?>
<div class="grid grid-2">
<section class="card">
    <div class="card-title"><div><h2>Abrir caixa</h2><p>Informe o saldo inicial para começar o dia</p></div></div>
    <form method="post" action="abrir_caixa.php" class="form-grid">
        <?= csrf_field() ?>
        <div class="form-row"><label>Saldo inicial</label><input name="saldo_inicial" data-money value="0,00"></div>
        <div class="form-row"><label>Observação</label><textarea name="observacao" placeholder="Ex.: abertura do turno da manhã"></textarea></div>
        <button class="btn btn-primary">Abrir caixa</button>
    </form>
</section>
<section class="card">
    <div class="card-title"><div><h2>Últimos caixas</h2><p>Histórico recente</p></div></div>
    <div class="table-wrap"><table><thead><tr><th>#</th><th>Status</th><th>Período</th><th>Total</th><th></th></tr></thead><tbody>
    <?php foreach($ultimos as $u): ?><tr><td>#<?= (int)$u['id'] ?></td><td><?= status_badge($u['status']) ?></td><td><?= datetime_br($u['aberto_em']) ?><br><small><?= $u['fechado_em'] ? datetime_br($u['fechado_em']) : '-' ?></small></td><td><?= money_br((float)$u['saldo_final_calculado']) ?></td><td><a class="btn btn-light btn-sm" href="imprimir_fechamento.php?id=<?= (int)$u['id'] ?>">Imprimir</a></td></tr><?php endforeach; ?>
    <?php if(!$ultimos): ?><tr><td colspan="5">Nenhum caixa registrado.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
</div>
<?php else: ?>
<div class="grid grid-4">
    <div class="stat-card"><span>Saldo inicial</span><strong><?= money_br((float)$caixa['saldo_inicial']) ?></strong><small>aberto <?= time_br($caixa['aberto_em']) ?></small></div>
    <div class="stat-card"><span>Entradas</span><strong><?= money_br((float)$resumo['entrada'] + (float)$resumo['reforco']) ?></strong><small>vendas e reforços</small></div>
    <div class="stat-card"><span>Saídas</span><strong><?= money_br((float)$resumo['saida'] + (float)$resumo['sangria']) ?></strong><small>despesas e sangrias</small></div>
    <div class="stat-card"><span>Calculado</span><strong><?= money_br((float)$caixa['saldo_inicial'] + (float)$resumo['entrada'] + (float)$resumo['reforco'] - (float)$resumo['saida'] - (float)$resumo['sangria']) ?></strong><small><?= (int)$abertos ?> atendimento(s) aberto(s)</small></div>
</div>

<div class="grid grid-2" style="margin-top:16px;">
<section class="card">
    <div class="card-title"><div><h2>Registrar movimentação</h2><p>Entrada, saída, sangria ou reforço</p></div></div>
    <form method="post" action="movimento_caixa.php" class="form-grid">
        <?= csrf_field() ?>
        <div class="grid grid-2"><div class="form-row"><label>Tipo</label><select name="tipo"><option value="entrada">Entrada</option><option value="saida">Saída</option><option value="sangria">Sangria</option><option value="reforco">Reforço</option></select></div><div class="form-row"><label>Forma</label><select name="forma_pagamento"><option value="dinheiro">Dinheiro</option><option value="pix">Pix</option><option value="debito">Débito</option><option value="credito">Crédito</option></select></div></div>
        <div class="form-row"><label>Valor</label><input name="valor" data-money value="0,00" required></div>
        <div class="form-row"><label>Descrição</label><textarea name="descricao" required placeholder="Ex.: compra de material, troco, sangria..."></textarea></div>
        <button class="btn btn-primary">Registrar movimentação</button>
    </form>
</section>

<section class="card">
    <div class="card-title"><div><h2>Fechar caixa</h2><p>Conferência final do caixa aberto</p></div></div>
    <?php if((int)$abertos > 0): ?><div class="alert alert-warning">Existem <?= (int)$abertos ?> atendimento(s) em aberto. Finalize ou cancele antes de fechar o caixa.</div><?php endif; ?>
    <div class="total-box" style="margin-bottom:14px;">
        <?php foreach($resumo['formas'] as $f): ?><div class="total-line"><span><?= e(ucfirst($f['forma_pagamento'])) ?></span><strong><?= money_br((float)$f['total']) ?></strong></div><?php endforeach; ?>
        <div class="total-line"><span>Vendas</span><strong><?= money_br((float)$resumo['vendas']) ?></strong></div>
    </div>
    <form method="post" action="fechar_caixa.php" class="form-grid">
        <?= csrf_field() ?>
        <div class="form-row"><label>Valor informado/conferido</label><input name="saldo_final_informado" data-money value="<?= e(decimal_br((float)$caixa['saldo_inicial'] + (float)$resumo['entrada'] + (float)$resumo['reforco'] - (float)$resumo['saida'] - (float)$resumo['sangria'])) ?>"></div>
        <div class="form-row"><label>Observação de fechamento</label><textarea name="observacao_fechamento"></textarea></div>
        <button class="btn btn-success" <?= ((int)$abertos>0)?'disabled':'' ?> data-confirm="Fechar o caixa atual?">Fechar caixa</button>
    </form>
</section>
</div>

<section class="card" style="margin-top:16px;">
    <div class="card-title"><div><h2>Movimentos do caixa</h2><p>Últimos lançamentos</p></div><a class="btn btn-light btn-sm" href="imprimir_fechamento.php?id=<?= (int)$caixa['id'] ?>">Pré-imprimir</a></div>
    <div class="table-wrap"><table><thead><tr><th>Hora</th><th>Tipo</th><th>Origem</th><th>Forma</th><th>Valor</th><th>Descrição</th></tr></thead><tbody>
    <?php foreach($movimentos as $m): ?><tr><td><?= time_br($m['criado_em']) ?></td><td><?= status_badge($m['tipo']) ?></td><td><?= e($m['origem']) ?></td><td><?= e($m['forma_pagamento'] ?: '-') ?></td><td><strong><?= money_br((float)$m['valor']) ?></strong></td><td><?= e($m['descricao']) ?><br><small><?= e($m['usuario_nome'] ?: '-') ?></small></td></tr><?php endforeach; ?>
    <?php if(!$movimentos): ?><tr><td colspan="6">Nenhum movimento registrado.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
<?php endif; ?>
<?php render_footer(); ?>
