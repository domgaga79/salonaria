<?php
require __DIR__ . '/../app/init.php';
require __DIR__ . '/../app/layout.php';
require_role(['admin']);
$empresaId = current_empresa_id();
$perfis = ['admin'=>'Admin','recepcao'=>'Recepção','profissional'=>'Profissional','caixa'=>'Caixa','estoque'=>'Estoque'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id=(int)($_POST['id']??0); $action=$_POST['action']??'';
    if($action==='delete' && $id && $id !== (int)current_user()['id']){ db_exec('UPDATE usuarios SET ativo=0, atualizado_em=NOW() WHERE id=? AND empresa_id=?',[$id,$empresaId]); flash('success','Usuário inativado.'); redirect('usuarios.php'); }
    $nome=trim($_POST['nome']??''); $email=strtolower(trim($_POST['email']??'')); $perfil=$_POST['perfil']??'recepcao'; $senha=(string)($_POST['senha']??'');
    if(!isset($perfis[$perfil])) $perfil='recepcao';
    if($nome==='' || !filter_var($email,FILTER_VALIDATE_EMAIL)){ flash('danger','Informe nome e e-mail válido.'); redirect('usuarios.php'); }
    if($id){
        if($senha !== ''){ $hash=password_hash($senha,PASSWORD_DEFAULT); db_exec('UPDATE usuarios SET nome=?, email=?, perfil=?, senha_hash=?, atualizado_em=NOW() WHERE id=? AND empresa_id=?',[$nome,$email,$perfil,$hash,$id,$empresaId]); }
        else { db_exec('UPDATE usuarios SET nome=?, email=?, perfil=?, atualizado_em=NOW() WHERE id=? AND empresa_id=?',[$nome,$email,$perfil,$id,$empresaId]); }
        flash('success','Usuário atualizado.');
    } else {
        if($senha==='') $senha='123456';
        $hash=password_hash($senha,PASSWORD_DEFAULT);
        db_exec('INSERT INTO usuarios (empresa_id,nome,email,senha_hash,perfil,ativo,criado_em,atualizado_em) VALUES (?,?,?,?,?,1,NOW(),NOW())',[$empresaId,$nome,$email,$hash,$perfil]);
        flash('success','Usuário criado.');
    }
    redirect('usuarios.php');
}
$edit = isset($_GET['edit']) ? db_one('SELECT * FROM usuarios WHERE id=? AND empresa_id=?',[(int)$_GET['edit'],$empresaId]) : null;
$usuarios = db_all('SELECT * FROM usuarios WHERE empresa_id=? AND ativo=1 ORDER BY nome',[$empresaId]);
render_header('Usuários','Acessos e perfis do sistema');
?>
<div class="grid grid-2">
<section class="card"><div class="card-title"><div><h2><?= $edit?'Editar usuário':'Novo usuário' ?></h2><p>Controle de acesso</p></div></div>
<form method="post" class="form-grid"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>">
<div class="form-row"><label>Nome</label><input name="nome" value="<?= e($edit['nome']??'') ?>" required></div>
<div class="form-row"><label>E-mail</label><input type="email" name="email" value="<?= e($edit['email']??'') ?>" required></div>
<div class="form-row"><label>Perfil</label><select name="perfil"><?php foreach($perfis as $k=>$v): ?><option value="<?= e($k) ?>" <?= (($edit['perfil']??'')===$k)?'selected':'' ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
<div class="form-row"><label>Senha <?= $edit?'(preencha apenas para trocar)':'' ?></label><input type="password" name="senha" autocomplete="new-password"></div>
<div class="actions"><button class="btn btn-primary">Salvar</button><?php if($edit): ?><a class="btn btn-light" href="usuarios.php">Cancelar</a><?php endif; ?></div>
</form></section>
<section class="card"><div class="card-title"><div><h2>Usuários ativos</h2><p><?= count($usuarios) ?> acesso(s)</p></div></div><div class="table-wrap"><table><thead><tr><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Ações</th></tr></thead><tbody><?php foreach($usuarios as $u): ?><tr><td><?= e($u['nome']) ?></td><td><?= e($u['email']) ?></td><td><?= e($perfis[$u['perfil']] ?? $u['perfil']) ?></td><td class="table-actions"><a class="btn btn-light btn-sm" href="usuarios.php?edit=<?= (int)$u['id'] ?>">Editar</a><?php if((int)$u['id'] !== (int)current_user()['id']): ?><form class="inline-form" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$u['id'] ?>"><button class="btn btn-danger btn-sm" data-confirm="Inativar usuário?">Inativar</button></form><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div></section>
</div>
<?php render_footer(); ?>
