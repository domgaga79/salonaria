<?php
require __DIR__ . '/../app/init.php';
require __DIR__ . '/../app/layout.php';
require_permission(user_can('servicos') ? 'servicos' : 'servicos_view');
$empresaId = current_empresa_id();
$canEdit = user_can('servicos');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $canEdit) {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'delete' && $id) {
        db_exec('UPDATE servicos SET ativo = 0, atualizado_em = NOW() WHERE id = ? AND empresa_id = ?', [$id, $empresaId]);
        flash('success', 'Serviço inativado.');
        redirect('servicos.php');
    }

    $nome = trim($_POST['nome'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $preco = parse_money($_POST['preco'] ?? '0');
    $duracao = (int)($_POST['duracao_minutos'] ?? 30);
    $comissao = parse_money($_POST['comissao_percentual'] ?? '0');

    if ($nome === '') {
        flash('danger', 'Informe o nome do serviço.');
    } elseif ($id) {
        db_exec('UPDATE servicos SET nome = ?, categoria = ?, preco = ?, duracao_minutos = ?, comissao_percentual = ?, atualizado_em = NOW() WHERE id = ? AND empresa_id = ?', [$nome, $categoria, $preco, $duracao, $comissao, $id, $empresaId]);
        flash('success', 'Serviço atualizado.');
    } else {
        db_exec('INSERT INTO servicos (empresa_id, nome, categoria, preco, duracao_minutos, comissao_percentual, ativo, criado_em, atualizado_em) VALUES (?, ?, ?, ?, ?, ?, 1, NOW(), NOW())', [$empresaId, $nome, $categoria, $preco, $duracao, $comissao]);
        flash('success', 'Serviço cadastrado.');
    }
    redirect('servicos.php');
}

$edit = null;
if ($canEdit && isset($_GET['edit'])) {
    $edit = db_one('SELECT * FROM servicos WHERE id = ? AND empresa_id = ?', [(int)$_GET['edit'], $empresaId]);
}
$servicos = db_all('SELECT * FROM servicos WHERE empresa_id = ? AND ativo = 1 ORDER BY categoria, nome', [$empresaId]);
render_header('Serviços', 'Tabela de preços e duração');
?>
<div class="grid <?= $canEdit ? 'grid-2' : '' ?> servicos-grid">
<?php if ($canEdit): ?>
<section class="card">
    <div class="card-title">
        <div>
            <h2><?= $edit ? 'Editar serviço' : 'Novo serviço' ?></h2>
            <p>Preço, duração e comissão</p>
        </div>
    </div>
    <form method="post" class="form-grid">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <div class="form-row">
            <label>Nome</label>
            <input name="nome" value="<?= e($edit['nome'] ?? '') ?>" required>
        </div>
        <div class="form-row">
            <label>Categoria</label>
            <input name="categoria" value="<?= e($edit['categoria'] ?? '') ?>" placeholder="Corte, barba, cabelo, unha...">
        </div>
        <div class="grid grid-3">
            <div class="form-row">
                <label>Preço</label>
                <input name="preco" data-money value="<?= e(decimal_br((float)($edit['preco'] ?? 0))) ?>">
            </div>
            <div class="form-row">
                <label>Duração min.</label>
                <input type="number" name="duracao_minutos" value="<?= e((string)($edit['duracao_minutos'] ?? 30)) ?>">
            </div>
            <div class="form-row">
                <label>Comissão %</label>
                <input name="comissao_percentual" data-money value="<?= e(decimal_br((float)($edit['comissao_percentual'] ?? 0))) ?>">
            </div>
        </div>
        <div class="actions">
            <button class="btn btn-primary" type="submit">Salvar</button>
            <?php if ($edit): ?><a class="btn btn-light" href="servicos.php">Cancelar</a><?php endif; ?>
        </div>
    </form>
</section>
<?php endif; ?>
<section class="card servicos-list-card">
    <div class="card-title">
        <div>
            <h2>Serviços ativos</h2>
            <p><?= count($servicos) ?> serviço(s)</p>
        </div>
    </div>
    <div class="table-wrap servicos-ativos-wrap">
        <table class="servicos-ativos-table">
            <colgroup>
                <col class="col-servico">
                <col class="col-preco">
                <col class="col-duracao">
                <col class="col-comissao">
                <?php if ($canEdit): ?><col class="col-acoes"><?php endif; ?>
            </colgroup>
            <thead>
                <tr>
                    <th>Serviço</th>
                    <th>Preço</th>
                    <th>Duração</th>
                    <th>Comissão</th>
                    <?php if ($canEdit): ?><th>Ações</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($servicos as $s): ?>
                <tr>
                    <td><strong><?= e($s['nome']) ?></strong><br><small><?= e($s['categoria'] ?: '-') ?></small></td>
                    <td><strong><?= money_br((float)$s['preco']) ?></strong></td>
                    <td><?= (int)$s['duracao_minutos'] ?> min</td>
                    <td><?= decimal_br((float)$s['comissao_percentual']) ?>%</td>
                    <?php if ($canEdit): ?>
                    <td class="table-actions servicos-actions">
                        <a class="btn btn-light btn-sm btn-xs" href="servicos.php?edit=<?= (int)$s['id'] ?>">Editar</a>
                        <form class="inline-form" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                            <input type="hidden" name="action" value="delete">
                            <button class="btn btn-danger btn-sm btn-xs" data-confirm="Inativar serviço?">Inativar</button>
                        </form>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            <?php if (!$servicos): ?><tr><td colspan="<?= $canEdit ? 5 : 4 ?>">Nenhum serviço cadastrado.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
</div>
<?php render_footer(); ?>