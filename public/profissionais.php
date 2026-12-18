<?php
require __DIR__ . '/../app/init.php';
require __DIR__ . '/../app/layout.php';
require_permission(user_can('profissionais') ? 'profissionais' : 'profissionais_view');
$empresaId = current_empresa_id();
$canEdit = user_can('profissionais');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $canEdit) {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'delete' && $id) {
        db_exec('UPDATE profissionais SET ativo = 0, atualizado_em = NOW() WHERE id = ? AND empresa_id = ?', [$id, $empresaId]);
        flash('success', 'Profissional inativado.');
        redirect('profissionais.php');
    }
    $nome = trim($_POST['nome'] ?? '');
    $funcao = trim($_POST['funcao'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $comissao = parse_money($_POST['comissao_percentual'] ?? '0');
    $observacoes = trim($_POST['observacoes'] ?? '');
    if ($nome === '') {
        flash('danger', 'Informe o nome do profissional.');
    } elseif ($id) {
        db_exec('UPDATE profissionais SET nome=?, funcao=?, telefone=?, comissao_percentual=?, observacoes=?, atualizado_em=NOW() WHERE id=? AND empresa_id=?', [$nome, $funcao, $telefone, $comissao, $observacoes, $id, $empresaId]);
        flash('success', 'Profissional atualizado.');
    } else {
        db_exec('INSERT INTO profissionais (empresa_id,nome,funcao,telefone,comissao_percentual,observacoes,ativo,criado_em,atualizado_em) VALUES (?,?,?,?,?,?,1,NOW(),NOW())', [$empresaId,$nome,$funcao,$telefone,$comissao,$observacoes]);
        flash('success', 'Profissional cadastrado.');
    }
    redirect('profissionais.php');
}

$edit = null;
if ($canEdit && isset($_GET['edit'])) $edit = db_one('SELECT * FROM profissionais WHERE id=? AND empresa_id=?', [(int)$_GET['edit'],$empresaId]);
$profissionais = db_all('SELECT p.*, (SELECT COUNT(*) FROM atendimentos a WHERE a.profissional_id=p.id AND a.empresa_id=p.empresa_id) total_atendimentos FROM profissionais p WHERE p.empresa_id=? AND p.ativo=1 ORDER BY p.nome', [$empresaId]);
render_header('Profissionais', 'Equipe, funções e comissão padrão');
?>
<div class="grid <?= $canEdit ? 'grid-2' : '' ?> profissionais-grid">
<?php if ($canEdit): ?>
<section class="card">
    <div class="card-title"><div><h2><?= $edit ? 'Editar profissional' : 'Novo profissional' ?></h2><p>Cadastro da equipe</p></div></div>
    <form method="post" class="form-grid">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <div class="form-row"><label>Nome</label><input name="nome" value="<?= e($edit['nome'] ?? '') ?>" required></div>
        <div class="form-row"><label>Função</label><input name="funcao" value="<?= e($edit['funcao'] ?? '') ?>" placeholder="Barbeiro, manicure, cabeleireira..."></div>
        <div class="form-row"><label>Telefone</label><input name="telefone" value="<?= e($edit['telefone'] ?? '') ?>"></div>
        <div class="form-row"><label>Comissão padrão (%)</label><input name="comissao_percentual" data-money value="<?= e(decimal_br((float)($edit['comissao_percentual'] ?? 0))) ?>"></div>
        <div class="form-row"><label>Observações</label><textarea name="observacoes"><?= e($edit['observacoes'] ?? '') ?></textarea></div>
        <div class="actions"><button class="btn btn-primary" type="submit">Salvar</button><?php if($edit): ?><a href="profissionais.php" class="btn btn-light">Cancelar</a><?php endif; ?></div>
    </form>
</section>
<?php endif; ?>
<section class="card profissionais-list-card">
    <div class="card-title"><div><h2>Equipe ativa</h2><p><?= count($profissionais) ?> profissional(is)</p></div></div>
    <div class="table-wrap equipe-ativa-wrap"><table class="equipe-ativa-table">
        <colgroup>
            <col class="col-profissional">
            <col class="col-comissao">
            <col class="col-atendimentos">
            <?php if($canEdit): ?><col class="col-acoes"><?php endif; ?>
        </colgroup>
        <thead><tr><th>Profissional</th><th>Comissão</th><th style="text-align:center;">Atend.</th><?php if($canEdit): ?><th>Ações</th><?php endif; ?></tr></thead><tbody>
    <?php foreach($profissionais as $p): ?>
    <tr>
        <td><strong><?= e($p['nome']) ?></strong><br><small><?= e($p['funcao'] ?: '-') ?></small></td>
        <td style="text-align:right;"><?= decimal_br((float)$p['comissao_percentual']) ?>%</td>
        <td style="text-align:center;"><?= (int)$p['total_atendimentos'] ?></td>
        <?php if($canEdit): ?><td class="table-actions profissionais-actions"><a class="btn btn-light btn-sm btn-xs" href="profissionais.php?edit=<?= (int)$p['id'] ?>">Editar</a><form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn btn-danger btn-sm btn-xs" data-confirm="Inativar profissional?">Inativar</button></form></td><?php endif; ?>
    </tr>
    <?php endforeach; ?>
    <?php if(!$profissionais): ?><tr><td colspan="4">Nenhum profissional cadastrado.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
</div>
<?php render_footer(); ?>
