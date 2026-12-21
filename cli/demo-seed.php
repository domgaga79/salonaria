<?php
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require __DIR__.'/../app/init.php';
function ins($table,$data) { db_exec('INSERT INTO `'.$table.'` (`'.implode('`,`',array_keys($data)).'`) VALUES ('.implode(',',array_fill(0,count($data),'?')).')',array_values($data)); return db_insert_id(); }
function add($table,$data) { return ins($table,['empresa_id'=>1]+$data); }
function rows($table) { return db_all("SELECT * FROM `$table` WHERE empresa_id=1 AND ativo=1 ORDER BY id"); }
try {
 db()->beginTransaction();
 $e=db_one('SELECT id,nome FROM empresas WHERE id=1 FOR UPDATE');
 if (!$e || $e['nome']!=='Salão Modelo Bacuri' || (int)db_one('SELECT COUNT(*) n FROM empresas')['n']!==1) throw new RuntimeException('Empresa inesperada');
 if (db_one('SELECT id FROM usuarios WHERE email=?',['demo@salonaria.example'])) throw new RuntimeException('Demo ja existe; nenhuma alteracao');
 foreach(['agendamentos','atendimentos','pagamentos','comissoes','caixa_movimentos','estoque_movimentos'] as $t) if ((int)db_one("SELECT COUNT(*) n FROM `$t`")['n']) throw new RuntimeException('Tabela nao vazia: '.$t);
 $u=add('usuarios',['nome'=>'Visitante Demo','email'=>'demo@salonaria.example','senha_hash'=>password_hash(bin2hex(random_bytes(32)),PASSWORD_DEFAULT),'perfil'=>'recepcao']);
 $first=['Ana','Bruna','Camila','Daniela','Elisa','Fernanda','Gabriel','Helena','Isabela','Julia']; $last=['Almeida','Barros','Costa','Dias','Esteves'];
 foreach($first as $a) foreach($last as $b) { if(count(rows('clientes'))>=50) break 2; add('clientes',['nome'=>"$a $b (Demo)",'observacoes'=>'Cadastro ficticio']); }
 foreach(['Cabeleireiro','Barbeiro','Manicure','Esteticista','Colorista','Visagista','Maquiador','Massoterapeuta'] as $i=>$f) { if(count(rows('profissionais'))>=8) break; add('profissionais',['nome'=>$first[$i].' Demo','funcao'=>$f,'comissao_percentual'=>35]); }
 $services=['Corte feminino','Corte masculino','Escova','Hidratacao','Coloracao','Mechas','Barba','Manicure','Pedicure','Design de sobrancelhas','Maquiagem','Penteado','Progressiva','Botox capilar','Reconstrucao','Tonalizacao','Depilacao','Limpeza de pele','Massagem','Alongamento de unhas','Esmaltacao','Spa dos pes','Selagem','Tranca','Finalizacao'];
 foreach($services as $i=>$n) { if(count(rows('servicos'))>=25) break; add('servicos',['nome'=>$n.' Demo','categoria'=>'Beleza','preco'=>30+($i%10)*15,'duracao_minutos'=>30+($i%3)*15,'comissao_percentual'=>35]); }
 $products=['Shampoo','Condicionador','Mascara','Oleo capilar','Finalizador','Esmalte','Creme','Pomada','Gel','Serum'];
 for($i=0;count(rows('produtos'))<30;$i++){ $n=$products[$i%10].' '.['Essencial','Premium','Natural'][intdiv($i,10)%3]; $stock=10+$i%20; $id=add('produtos',['nome'=>$n.' Demo','categoria'=>'Cosmeticos','preco_venda'=>35+$i*2,'preco_custo'=>18+$i,'estoque_atual'=>$stock,'estoque_minimo'=>5]); add('estoque_movimentos',['produto_id'=>$id,'tipo'=>'entrada','quantidade'=>$stock,'observacao'=>'Estoque inicial demo','usuario_id'=>$u]); }
 $c=rows('clientes');$p=rows('profissionais');$s=rows('servicos');
 for($d=0;$d<30;$d++){
 $date=date('Y-m-d',strtotime('-'.(30-$d).' days')); $open=$date.' 08:00:00'; $close=$date.' 19:00:00';
 $cash=add('caixas',['aberto_por'=>$u,'fechado_por'=>$u,'status'=>'fechado','saldo_inicial'=>100,'aberto_em'=>$open,'fechado_em'=>$close,'criado_em'=>$open,'observacao_abertura'=>'Demo V2']); $sum=100;
 for($j=0;$j<($d<20?3:2);$j++){
 $i=$d*3+$j; $cl=$c[$i%count($c)];$pr=$p[$i%count($p)];$sv=$s[$i%count($s)];$hour=9+$j*3;$start=sprintf('%02d:00:00',$hour);$end=date('H:i:s',strtotime($date.' '.$start)+60*(int)$sv['duracao_minutos']);$ts=$date.' '.$start;$fin=$date.' '.$end;$v=(float)$sv['preco'];$pct=(float)$sv['comissao_percentual'];$form=['pix','dinheiro','credito','debito'][$i%4];
 $ag=add('agendamentos',['cliente_id'=>$cl['id'],'profissional_id'=>$pr['id'],'servico_id'=>$sv['id'],'data_agendamento'=>$date,'hora_inicio'=>$start,'hora_fim'=>$end,'status'=>'finalizado','criado_em'=>$ts]);
 $at=add('atendimentos',['cliente_id'=>$cl['id'],'profissional_id'=>$pr['id'],'agendamento_id'=>$ag,'status'=>'finalizado','valor_total'=>$v,'valor_pago'=>$v,'forma_pagamento'=>$form,'criado_por'=>$u,'criado_em'=>$ts,'finalizado_em'=>$fin]);
 $it=add('atendimento_itens',['atendimento_id'=>$at,'tipo'=>'servico','item_id'=>$sv['id'],'descricao'=>$sv['nome'],'quantidade'=>1,'preco_unit'=>$v,'total'=>$v,'profissional_id'=>$pr['id'],'comissao_percentual'=>$pct,'criado_em'=>$ts]);
 add('comissoes',['atendimento_id'=>$at,'atendimento_item_id'=>$it,'profissional_id'=>$pr['id'],'valor_base'=>$v,'percentual'=>$pct,'valor_comissao'=>round($v*$pct/100,2),'criado_em'=>$fin]);
 add('pagamentos',['atendimento_id'=>$at,'caixa_id'=>$cash,'forma_pagamento'=>$form,'valor'=>$v,'usuario_id'=>$u,'criado_em'=>$fin]);
 add('caixa_movimentos',['caixa_id'=>$cash,'tipo'=>'entrada','origem'=>'venda','atendimento_id'=>$at,'forma_pagamento'=>$form,'valor'=>$v,'usuario_id'=>$u,'criado_em'=>$fin]);$sum+=$v;
 }
 add('caixa_movimentos',['caixa_id'=>$cash,'tipo'=>'saida','origem'=>'manual','forma_pagamento'=>'dinheiro','valor'=>15,'descricao'=>'Despesa ficticia','usuario_id'=>$u,'criado_em'=>$close]);$sum-=15;
 db_exec('UPDATE caixas SET saldo_final_calculado=?,saldo_final_informado=? WHERE id=?',[$sum,$sum,$cash]);
 }
 for($i=0;$i<20;$i++){ $sv=$s[$i%count($s)];$date=date('Y-m-d',strtotime('+'.intdiv($i,4).' days'));$start=sprintf('%02d:00:00',9+($i%4)*2);add('agendamentos',['cliente_id'=>$c[$i%count($c)]['id'],'profissional_id'=>$p[$i%count($p)]['id'],'servico_id'=>$sv['id'],'data_agendamento'=>$date,'hora_inicio'=>$start,'hora_fim'=>date('H:i:s',strtotime($date.' '.$start)+60*(int)$sv['duracao_minutos']),'status'=>$i%2?'confirmado':'agendado']); }
 db()->commit(); echo "Demo criada.\n";
 foreach(['clientes','profissionais','servicos','produtos','agendamentos','atendimentos','pagamentos','comissoes','caixas','caixa_movimentos','estoque_movimentos','usuarios'] as $t) echo $t.': '.db_one("SELECT COUNT(*) n FROM `$t`")['n']."\n";
} catch(Throwable $e){if(db()->inTransaction())db()->rollBack();fwrite(STDERR,$e->getMessage()."\n");exit(1);}
