<?php
require __DIR__ . '/../app/init.php';
require_permission('caixa');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('caixa.php');
csrf_check();
$empresaId = current_empresa_id();
if (caixa_aberto($empresaId)) { flash('warning','Já existe um caixa aberto.'); redirect('caixa.php'); }
$saldo = parse_money($_POST['saldo_inicial'] ?? '0');
$obs = trim($_POST['observacao'] ?? '');
db_exec('INSERT INTO caixas (empresa_id, aberto_por, status, saldo_inicial, observacao_abertura, aberto_em, criado_em, atualizado_em) VALUES (?, ?, "aberto", ?, ?, NOW(), NOW(), NOW())', [$empresaId,current_user()['id'],$saldo,$obs]);
$id = db_insert_id();
log_action('caixa_aberto','caixas',$id,'Caixa aberto');
flash('success','Caixa aberto com sucesso.');
redirect('caixa.php');
