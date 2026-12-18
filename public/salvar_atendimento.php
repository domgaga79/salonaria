<?php
require __DIR__ . '/../app/init.php';
require_permission('atendimentos');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('novo_atendimento.php');
csrf_check();
$empresaId = current_empresa_id();
$clienteId = (int)($_POST['cliente_id'] ?? 0);
$profissionalId = (int)($_POST['profissional_id'] ?? 0);
$agendamentoId = (int)($_POST['agendamento_id'] ?? 0) ?: null;
$observacoes = trim($_POST['observacoes'] ?? '');
$tipos = $_POST['tipo'] ?? [];
$itemIds = $_POST['item_id'] ?? [];
$descricoes = $_POST['descricao'] ?? [];
$quantidades = $_POST['quantidade'] ?? [];
$precos = $_POST['preco_unit'] ?? [];
$comissoes = $_POST['comissao_percentual'] ?? [];

if (!$clienteId || !$profissionalId || !is_array($tipos) || count($tipos) === 0) {
    flash('danger', 'Informe cliente, profissional e pelo menos um item.');
    redirect('novo_atendimento.php');
}

try {
    db()->beginTransaction();
    $total = 0.0;
    $itens = [];
    foreach ($tipos as $i => $tipo) {
        $tipo = $tipo === 'produto' ? 'produto' : 'servico';
        $itemId = (int)($itemIds[$i] ?? 0);
        $descricao = trim((string)($descricoes[$i] ?? ''));
        $qtd = max(1, (int)($quantidades[$i] ?? 1));
        $preco = round((float)($precos[$i] ?? 0), 2);
        $comissao = round((float)($comissoes[$i] ?? 0), 2);
        if (!$itemId || $descricao === '' || $preco < 0) continue;
        $subtotal = round($qtd * $preco, 2);
        $total += $subtotal;
        $itens[] = compact('tipo','itemId','descricao','qtd','preco','subtotal','comissao');
    }
    if (!$itens) throw new RuntimeException('Nenhum item válido informado.');

    db_exec('INSERT INTO atendimentos (empresa_id, cliente_id, profissional_id, agendamento_id, status, valor_total, observacoes, criado_por, criado_em, atualizado_em) VALUES (?, ?, ?, ?, "em_atendimento", ?, ?, ?, NOW(), NOW())', [$empresaId, $clienteId, $profissionalId, $agendamentoId, $total, $observacoes, current_user()['id']]);
    $atendimentoId = db_insert_id();
    foreach ($itens as $it) {
        db_exec('INSERT INTO atendimento_itens (empresa_id, atendimento_id, tipo, item_id, descricao, quantidade, preco_unit, total, profissional_id, comissao_percentual, criado_em) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())', [$empresaId, $atendimentoId, $it['tipo'], $it['itemId'], $it['descricao'], $it['qtd'], $it['preco'], $it['subtotal'], $profissionalId, $it['comissao']]);
    }
    if ($agendamentoId) {
        db_exec('UPDATE agendamentos SET status="em_atendimento", atualizado_em=NOW() WHERE id=? AND empresa_id=?', [$agendamentoId, $empresaId]);
    }
    log_action('atendimento_criado', 'atendimentos', $atendimentoId, 'Atendimento criado');
    db()->commit();
    flash('success', 'Atendimento aberto com sucesso.');
    redirect('atendimento_ver.php?id=' . $atendimentoId);
} catch (Throwable $e) {
    if (db()->inTransaction()) db()->rollBack();
    flash('danger', 'Erro ao salvar atendimento: ' . $e->getMessage());
    redirect('novo_atendimento.php');
}
