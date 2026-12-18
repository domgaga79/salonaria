<?php
require __DIR__ . '/../app/init.php';
require_permission('caixa');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('caixa.php');
csrf_check();
$empresaId = current_empresa_id();
$caixa = caixa_aberto($empresaId);
if (!$caixa) { flash('danger','Nenhum caixa aberto.'); redirect('caixa.php'); }
$tipo = $_POST['tipo'] ?? 'entrada';
if (!in_array($tipo, ['entrada','saida','sangria','reforco'], true)) $tipo = 'entrada';
$forma = $_POST['forma_pagamento'] ?? 'dinheiro';
if (!in_array($forma, ['dinheiro','pix','debito','credito'], true)) $forma = 'dinheiro';
$valor = parse_money($_POST['valor'] ?? '0');
$descricao = trim($_POST['descricao'] ?? '');
if ($valor <= 0 || $descricao === '') { flash('danger','Informe valor e descrição.'); redirect('caixa.php'); }
db_exec('INSERT INTO caixa_movimentos (empresa_id, caixa_id, tipo, origem, forma_pagamento, valor, descricao, usuario_id, criado_em) VALUES (?,?,?,?,?,?,?,?,NOW())', [$empresaId,$caixa['id'],$tipo,'manual',$forma,$valor,$descricao,current_user()['id']]);
log_action('caixa_movimento','caixa_movimentos',db_insert_id(),$tipo . ': ' . $descricao);
flash('success','Movimentação registrada.');
redirect('caixa.php');
