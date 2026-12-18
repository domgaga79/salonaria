<?php
require __DIR__ . '/../app/init.php';
require __DIR__ . '/../app/layout.php';
require_permission('caixa');
$empresaId = current_empresa_id();
$id = (int)($_GET['id'] ?? 0);
$caixa = db_one('SELECT c.*, e.nome empresa_nome, ua.nome aberto_por_nome, uf.nome fechado_por_nome FROM caixas c JOIN empresas e ON e.id=c.empresa_id LEFT JOIN usuarios ua ON ua.id=c.aberto_por LEFT JOIN usuarios uf ON uf.id=c.fechado_por WHERE c.id=? AND c.empresa_id=?', [$id,$empresaId]);
if (!$caixa) { flash('danger','Caixa não encontrado.'); redirect('caixa.php'); }
$formas = db_all('SELECT forma_pagamento, COALESCE(SUM(valor),0) total FROM pagamentos WHERE caixa_id=? AND empresa_id=? GROUP BY forma_pagamento', [$id,$empresaId]);
$movs = db_all('SELECT tipo, origem, COALESCE(SUM(valor),0) total FROM caixa_movimentos WHERE caixa_id=? AND empresa_id=? GROUP BY tipo, origem', [$id,$empresaId]);
$entradas=$saidas=$sangrias=$reforcos=$vendas=0.0;
foreach($movs as $m){ if($m['tipo']==='entrada')$entradas+=(float)$m['total']; if($m['tipo']==='saida')$saidas+=(float)$m['total']; if($m['tipo']==='sangria')$sangrias+=(float)$m['total']; if($m['tipo']==='reforco')$reforcos+=(float)$m['total']; if($m['origem']==='venda')$vendas+=(float)$m['total']; }
$calculado = $caixa['status']==='fechado' ? (float)$caixa['saldo_final_calculado'] : (float)$caixa['saldo_inicial']+$entradas+$reforcos-$saidas-$sangrias;
render_header('Imprimir fechamento', 'Resumo em largura de bobina');
?>
<div class="print-actions"><button class="btn btn-primary" onclick="window.print()">Imprimir</button><a class="btn btn-light" href="caixa.php">Voltar</a></div>
<div class="print-ticket">
    <div class="center"><h1><?= e($caixa['empresa_nome']) ?></h1><p>FECHAMENTO DE CAIXA</p><p>#<?= (int)$caixa['id'] ?> · <?= e(strtoupper($caixa['status'])) ?></p></div>
    <div class="line"></div>
    <p>Aberto: <?= datetime_br($caixa['aberto_em']) ?></p>
    <p>Por: <?= e($caixa['aberto_por_nome'] ?: '-') ?></p>
    <p>Fechado: <?= $caixa['fechado_em'] ? datetime_br($caixa['fechado_em']) : '-' ?></p>
    <p>Por: <?= e($caixa['fechado_por_nome'] ?: '-') ?></p>
    <div class="line"></div>
    <table><tr><td>Saldo inicial</td><td style="text-align:right"><?= money_br((float)$caixa['saldo_inicial']) ?></td></tr><tr><td>Vendas</td><td style="text-align:right"><?= money_br($vendas) ?></td></tr><tr><td>Entradas</td><td style="text-align:right"><?= money_br($entradas+$reforcos) ?></td></tr><tr><td>Saídas</td><td style="text-align:right"><?= money_br($saidas+$sangrias) ?></td></tr><tr><td><strong>Calculado</strong></td><td style="text-align:right"><strong><?= money_br($calculado) ?></strong></td></tr><?php if($caixa['status']==='fechado'): ?><tr><td>Informado</td><td style="text-align:right"><?= money_br((float)$caixa['saldo_final_informado']) ?></td></tr><tr><td>Diferença</td><td style="text-align:right"><?= money_br((float)$caixa['diferenca']) ?></td></tr><?php endif; ?></table>
    <div class="line"></div>
    <p><strong>Formas de pagamento</strong></p>
    <table><?php foreach($formas as $f): ?><tr><td><?= e(ucfirst($f['forma_pagamento'])) ?></td><td style="text-align:right"><?= money_br((float)$f['total']) ?></td></tr><?php endforeach; ?><?php if(!$formas): ?><tr><td colspan="2">Sem pagamentos</td></tr><?php endif; ?></table>
    <?php if($caixa['observacao_fechamento']): ?><div class="line"></div><p>Obs.: <?= e($caixa['observacao_fechamento']) ?></p><?php endif; ?>
    <div class="line"></div><p class="center">Salonaria Express<br><?= date('d/m/Y H:i') ?></p>
</div>
<?php render_footer(); ?>
