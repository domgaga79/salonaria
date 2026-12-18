<?php
require __DIR__ . '/../app/init.php';
require __DIR__ . '/../app/layout.php';
require_permission('clientes');
$empresaId = current_empresa_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $nome = trim($_POST['nome'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $nascimento = $_POST['data_nascimento'] ?: null;
    $observacoes = trim($_POST['observacoes'] ?? '');

    try {
        if ($action === 'delete' && $id > 0) {
            db_exec('UPDATE clientes SET ativo = 0, atualizado_em = NOW() WHERE id = ? AND empresa_id = ?', [$id, $empresaId]);
            log_action('cliente_inativado', 'clientes', $id, 'Cliente inativado');
            flash('success', 'Cliente inativado com sucesso.');
        } elseif ($nome === '') {
            flash('danger', 'Informe o nome do cliente.');
        } elseif ($id > 0) {
            db_exec('UPDATE clientes SET nome = ?, telefone = ?, data_nascimento = ?, observacoes = ?, atualizado_em = NOW() WHERE id = ? AND empresa_id = ?', [$nome, $telefone, $nascimento, $observacoes, $id, $empresaId]);
            log_action('cliente_atualizado', 'clientes', $id, 'Cliente atualizado');
            flash('success', 'Cliente atualizado com sucesso.');
        } else {
            db_exec('INSERT INTO clientes (empresa_id, nome, telefone, data_nascimento, observacoes, ativo, criado_em, atualizado_em) VALUES (?, ?, ?, ?, ?, 1, NOW(), NOW())', [$empresaId, $nome, $telefone, $nascimento, $observacoes]);
            log_action('cliente_criado', 'clientes', db_insert_id(), 'Cliente criado');
            flash('success', 'Cliente cadastrado com sucesso.');
        }
    } catch (Throwable $e) {
        flash('danger', 'Erro ao salvar cliente: ' . $e->getMessage());
    }
    redirect('clientes.php');
}

$edit = null;
if (isset($_GET['edit'])) {
    $edit = db_one('SELECT * FROM clientes WHERE id = ? AND empresa_id = ?', [(int)$_GET['edit'], $empresaId]);
}
$q = trim($_GET['q'] ?? '');
$params = [$empresaId];
$where = 'empresa_id = ? AND ativo = 1';
if ($q !== '') {
    $where .= ' AND (nome LIKE ? OR telefone LIKE ?)';
    $params[] = '%' . $q . '%';
    $params[] = '%' . $q . '%';
}
$clientes = db_all("SELECT *, (SELECT COUNT(*) FROM atendimentos a WHERE a.cliente_id = clientes.id AND a.empresa_id = clientes.empresa_id) total_atendimentos, (SELECT COALESCE(SUM(valor_total),0) FROM atendimentos a WHERE a.cliente_id = clientes.id AND a.empresa_id = clientes.empresa_id AND a.status = 'finalizado') total_gasto FROM clientes WHERE $where ORDER BY nome ASC LIMIT 300", $params);

render_header('Clientes', 'Cadastro e histórico básico');
?>
<div class="grid grid-2">
    <section class="card">
        <div class="card-title">
            <div><h2><?= $edit ? 'Editar cliente' : 'Novo cliente' ?></h2><p>Dados principais do cliente</p></div>
        </div>
        <form method="post" class="form-grid">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
            <div class="form-row"><label>Nome</label><input name="nome" value="<?= e($edit['nome'] ?? '') ?>" required></div>
            <div class="form-row"><label>WhatsApp/Telefone</label><input name="telefone" value="<?= e($edit['telefone'] ?? '') ?>" placeholder="(71) 99999-9999"></div>
            <div class="form-row"><label>Data de nascimento</label><input type="date" name="data_nascimento" value="<?= e($edit['data_nascimento'] ?? '') ?>"></div>
            <div class="form-row"><label>Observações/preferências</label><textarea name="observacoes" placeholder="Ex.: prefere barba desenhada, corte baixo, alergias, etc."><?= e($edit['observacoes'] ?? '') ?></textarea></div>
            <div class="actions">
                <button class="btn btn-primary" type="submit"><?= $edit ? 'Salvar alterações' : 'Cadastrar cliente' ?></button>
                <?php if ($edit): ?><a href="clientes.php" class="btn btn-light">Cancelar edição</a><?php endif; ?>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="card-title">
            <div><h2>Clientes ativos</h2><p><?= count($clientes) ?> registro(s)</p></div>
        </div>
        <form class="actions" method="get" style="margin-bottom:14px;">
            <input class="input" name="q" value="<?= e($q) ?>" placeholder="Buscar por nome ou telefone" style="max-width:360px;">
            <button class="btn btn-light" type="submit">Buscar</button>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Cliente</th><th>Histórico</th><th>Ações</th></tr></thead>
                <tbody>
                <?php foreach ($clientes as $c): ?>
                    <tr>
                        <td><strong><?= e($c['nome']) ?></strong><br><small><?= e($c['telefone'] ?: '-') ?></small></td>
                        <td><?= (int)$c['total_atendimentos'] ?> atendimento(s)<br><small><?= money_br((float)$c['total_gasto']) ?></small></td>
                        <td class="table-actions">
                            <a class="btn btn-light btn-sm" href="clientes.php?edit=<?= (int)$c['id'] ?>">Editar</a>
                            <form method="post" class="inline-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                <button class="btn btn-danger btn-sm" data-confirm="Inativar este cliente?" type="submit">Inativar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$clientes): ?><tr><td colspan="3">Nenhum cliente encontrado.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php render_footer(); ?>
