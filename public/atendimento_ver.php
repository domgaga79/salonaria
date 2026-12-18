<?php
require __DIR__ . '/../app/init.php';
require __DIR__ . '/../app/layout.php';
require_permission(user_can('atendimentos') ? 'atendimentos' : 'atendimentos_view');
$empresaId = current_empresa_id();
$id = (int)($_GET['id'] ?? 0);
$atendimento = db_one('SELECT at.*, c.nome cliente_nome, c.telefone cliente_telefone, p.nome profissional_nome FROM atendimentos at LEFT JOIN clientes c ON c.id=at.cliente_id LEFT JOIN profissionais p ON p.id=at.profissional_id WHERE at.id=? AND at.empresa_id=?', [$id, $empresaId]);
if (!$atendimento) { flash('danger','Atendimento não encontrado.'); redirect('atendimentos.php'); }
$itens = db_all('SELECT * FROM atendimento_itens WHERE atendimento_id=? AND empresa_id=? ORDER BY id', [$id, $empresaId]);
$pagamentos = db_all('SELECT * FROM pagamentos WHERE atendimento_id=? AND empresa_id=? ORDER BY id', [$id, $empresaId]);
$caixa = caixa_aberto($empresaId);
render_header('Atendimento #' . $id, 'Comanda do cliente');
?>
<div class="grid grid-2">
<section class="card">
    <div class="card-title"><div><h2><?= e($atendimento['cliente_nome'] ?: 'Cliente avulso') ?></h2><p><?= e($atendimento['cliente_telefone'] ?: '-') ?> · <?= e($atendimento['profissional_nome'] ?: '-') ?></p></div><?= status_badge($atendimento['status']) ?></div>
    <div class="total-box">
        <div class="total-line"><span>Criado em</span><strong><?= datetime_br($atendimento['criado_em']) ?></strong></div>
        <div class="total-line"><span>Total</span><strong><?= money_br((float)$atendimento['valor_total']) ?></strong></div>
        <?php if($atendimento['finalizado_em']): ?><div class="total-line"><span>Finalizado em</span><strong><?= datetime_br($atendimento['finalizado_em']) ?></strong></div><?php endif; ?>
    </div>
    <?php if($atendimento['observacoes']): ?><p><strong>Observações:</strong><br><?= nl2br(e($atendimento['observacoes'])) ?></p><?php endif; ?>
</section>

<section class="card">
    <div class="card-title"><div><h2>Pagamento</h2><p>Finalize no caixa aberto</p></div></div>
    <?php if($atendimento['status'] === 'finalizado'): ?>
        <div class="alert alert-success">Atendimento já finalizado.</div>
        <?php foreach($pagamentos as $p): ?><div class="total-line"><span><?= e(ucfirst($p['forma_pagamento'])) ?></span><strong><?= money_br((float)$p['valor']) ?></strong></div><?php endforeach; ?>
    <?php elseif(!$caixa): ?>
        <div class="alert alert-warning">Abra o caixa antes de receber este atendimento.</div>
        <?php if(user_can('caixa')): ?><a class="btn btn-primary" href="caixa.php">Ir para o caixa</a><?php endif; ?>
    <?php elseif(user_can('atendimentos')): ?>
        <form method="post" action="finalizar_atendimento.php" class="form-grid">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int)$id ?>">
            <div class="form-row"><label>Forma de pagamento</label><select name="forma_pagamento" required><option value="dinheiro">Dinheiro</option><option value="pix">Pix</option><option value="debito">Débito</option><option value="credito">Crédito</option><option value="misto">Misto</option></select></div>
            <div class="form-row"><label>Valor recebido</label><input name="valor" data-money value="<?= e(decimal_br((float)$atendimento['valor_total'])) ?>" required></div>
            <div class="form-row"><label>Observação do pagamento</label><textarea name="observacao" placeholder="Ex.: parte dinheiro, parte pix..."></textarea></div>
            <button class="btn btn-success" data-confirm="Finalizar e registrar pagamento deste atendimento?" type="submit">Receber e finalizar</button>
        </form>
    <?php endif; ?>
</section>
</div>

<section class="card" style="margin-top:16px;">
    <div class="card-title"><div><h2>Itens do atendimento</h2><p>Serviços e produtos incluídos</p></div></div>
    <div class="table-wrap"><table><thead><tr><th>Tipo</th><th>Item</th><th>Qtd</th><th>Preço</th><th>Total</th><th>Comissão</th></tr></thead><tbody>
    <?php foreach($itens as $i): ?><tr><td><?= status_badge($i['tipo']) ?></td><td><?= e($i['descricao']) ?></td><td><?= (int)$i['quantidade'] ?></td><td><?= money_br((float)$i['preco_unit']) ?></td><td><strong><?= money_br((float)$i['total']) ?></strong></td><td><?= decimal_br((float)$i['comissao_percentual']) ?>%</td></tr><?php endforeach; ?>
    </tbody></table></div>
</section>

<div class="actions" style="margin-top:16px;"><a class="btn btn-light" href="atendimentos.php">Voltar</a><?php if($atendimento['status'] !== 'finalizado' && user_can('atendimentos')): ?><a class="btn btn-danger" href="cancelar_atendimento.php?id=<?= (int)$id ?>&csrf=<?= e(csrf_token()) ?>" data-confirm="Cancelar este atendimento?">Cancelar atendimento</a><?php endif; ?></div>
<?php render_footer(); ?>
