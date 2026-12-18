<?php
require __DIR__ . '/../app/init.php';
require_permission('caixa');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('caixa.php');
csrf_check();
$empresaId = current_empresa_id();
$caixa = caixa_aberto($empresaId);
if (!$caixa) { flash('danger','Nenhum caixa aberto.'); redirect('caixa.php'); }
$abertos = (int)(db_one('SELECT COUNT(*) total FROM atendimentos WHERE empresa_id=? AND status="em_atendimento"', [$empresaId])['total'] ?? 0);
if ($abertos > 0) { flash('danger','Finalize ou cancele os atendimentos em aberto antes de fechar o caixa.'); redirect('caixa.php'); }
$totais = db_one('SELECT COALESCE(SUM(CASE WHEN tipo IN ("entrada","reforco") THEN valor ELSE 0 END),0) entradas, COALESCE(SUM(CASE WHEN tipo IN ("saida","sangria") THEN valor ELSE 0 END),0) saidas FROM caixa_movimentos WHERE caixa_id=? AND empresa_id=?', [$caixa['id'],$empresaId]);
$calculado = round((float)$caixa['saldo_inicial'] + (float)$totais['entradas'] - (float)$totais['saidas'], 2);
$informado = parse_money($_POST['saldo_final_informado'] ?? (string)$calculado);
$obs = trim($_POST['observacao_fechamento'] ?? '');
$diff = round($informado - $calculado, 2);
db_exec('UPDATE caixas SET status="fechado", fechado_por=?, fechado_em=NOW(), saldo_final_calculado=?, saldo_final_informado=?, diferenca=?, observacao_fechamento=?, atualizado_em=NOW() WHERE id=? AND empresa_id=?', [current_user()['id'],$calculado,$informado,$diff,$obs,$caixa['id'],$empresaId]);
log_action('caixa_fechado','caixas',(int)$caixa['id'],'Caixa fechado');
flash('success','Caixa fechado com sucesso.');
redirect('imprimir_fechamento.php?id=' . (int)$caixa['id']);
