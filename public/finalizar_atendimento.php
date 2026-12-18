<?php
require __DIR__ . '/../app/init.php';
require_permission('atendimentos');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('atendimentos.php');
csrf_check();
$empresaId = current_empresa_id();
$id = (int)($_POST['id'] ?? 0);
$forma = $_POST['forma_pagamento'] ?? 'dinheiro';
$allowed = ['dinheiro','pix','debito','credito','misto'];
if (!in_array($forma, $allowed, true)) $forma = 'dinheiro';
$valor = parse_money($_POST['valor'] ?? '0');
$observacao = trim($_POST['observacao'] ?? '');
$caixa = caixa_aberto($empresaId);
if (!$caixa) { flash('danger','Abra o caixa antes de finalizar atendimento.'); redirect('atendimento_ver.php?id='.$id); }

try {
    db()->beginTransaction();
    $at = db_one('SELECT * FROM atendimentos WHERE id=? AND empresa_id=? FOR UPDATE', [$id, $empresaId]);
    if (!$at) throw new RuntimeException('Atendimento não encontrado.');
    if ($at['status'] === 'finalizado') throw new RuntimeException('Atendimento já finalizado.');
    if ($valor <= 0) $valor = (float)$at['valor_total'];

    db_exec('INSERT INTO pagamentos (empresa_id, atendimento_id, caixa_id, forma_pagamento, valor, observacao, usuario_id, criado_em) VALUES (?,?,?,?,?,?,?,NOW())', [$empresaId,$id,$caixa['id'],$forma,$valor,$observacao,current_user()['id']]);
    db_exec('INSERT INTO caixa_movimentos (empresa_id, caixa_id, tipo, origem, atendimento_id, forma_pagamento, valor, descricao, usuario_id, criado_em) VALUES (?,?,?,?,?,?,?,?,?,NOW())', [$empresaId,$caixa['id'],'entrada','venda',$id,$forma,$valor,'Recebimento do atendimento #' . $id,current_user()['id']]);
    db_exec('UPDATE atendimentos SET status="finalizado", valor_pago=?, forma_pagamento=?, finalizado_em=NOW(), atualizado_em=NOW() WHERE id=? AND empresa_id=?', [$valor,$forma,$id,$empresaId]);

    $itens = db_all('SELECT * FROM atendimento_itens WHERE atendimento_id=? AND empresa_id=?', [$id,$empresaId]);
    foreach ($itens as $item) {
        if ($item['tipo'] === 'produto') {
            db_exec('UPDATE produtos SET estoque_atual = GREATEST(0, estoque_atual - ?), atualizado_em=NOW() WHERE id=? AND empresa_id=?', [(int)$item['quantidade'], (int)$item['item_id'], $empresaId]);
            db_exec('INSERT INTO estoque_movimentos (empresa_id, produto_id, tipo, quantidade, observacao, usuario_id, criado_em) VALUES (?,?,?,?,?,?,NOW())', [$empresaId,(int)$item['item_id'],'saida',(int)$item['quantidade'],'Baixa automática do atendimento #' . $id,current_user()['id']]);
        }
        if ($item['tipo'] === 'servico' && (float)$item['comissao_percentual'] > 0) {
            $valorComissao = round(((float)$item['total'] * (float)$item['comissao_percentual']) / 100, 2);
            db_exec('INSERT INTO comissoes (empresa_id, atendimento_id, atendimento_item_id, profissional_id, valor_base, percentual, valor_comissao, status, criado_em) VALUES (?,?,?,?,?,?,?,"pendente",NOW())', [$empresaId,$id,(int)$item['id'],(int)$item['profissional_id'],(float)$item['total'],(float)$item['comissao_percentual'],$valorComissao]);
        }
    }
    if (!empty($at['agendamento_id'])) {
        db_exec('UPDATE agendamentos SET status="finalizado", atualizado_em=NOW() WHERE id=? AND empresa_id=?', [(int)$at['agendamento_id'],$empresaId]);
    }
    log_action('atendimento_finalizado', 'atendimentos', $id, 'Atendimento recebido e finalizado');
    db()->commit();
    flash('success','Atendimento finalizado e pagamento registrado.');
} catch (Throwable $e) {
    if (db()->inTransaction()) db()->rollBack();
    flash('danger','Erro ao finalizar atendimento: ' . $e->getMessage());
}
redirect('atendimento_ver.php?id=' . $id);
