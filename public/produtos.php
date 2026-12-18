<?php
require __DIR__ . '/../app/init.php';
require __DIR__ . '/../app/layout.php';
require_permission(user_can('produtos') ? 'produtos' : 'produtos_view');
$empresaId = current_empresa_id();
$canEdit = user_can('produtos') || user_can('estoque');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $canEdit) {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'delete' && $id) {
        db_exec('UPDATE produtos SET ativo=0, atualizado_em=NOW() WHERE id=? AND empresa_id=?', [$id, $empresaId]);
        flash('success', 'Produto inativado.');
        redirect('produtos.php');
    }
    if ($action === 'estoque' && $id) {
        $tipo = $_POST['tipo_movimento'] === 'saida' ? 'saida' : 'entrada';
        $quantidade = max(0, (int)($_POST['quantidade'] ?? 0));
        $obs = trim($_POST['observacao'] ?? '');
        if ($quantidade > 0) {
            db()->beginTransaction();
            $produto = db_one('SELECT estoque_atual FROM produtos WHERE id=? AND empresa_id=? FOR UPDATE', [$id, $empresaId]);
            if (!$produto) throw new RuntimeException('Produto não encontrado.');
            $novo = (int)$produto['estoque_atual'] + ($tipo === 'entrada' ? $quantidade : -$quantidade);
            if ($novo < 0) $novo = 0;
            db_exec('UPDATE produtos SET estoque_atual=?, atualizado_em=NOW() WHERE id=? AND empresa_id=?', [$novo, $id, $empresaId]);
            db_exec('INSERT INTO estoque_movimentos (empresa_id, produto_id, tipo, quantidade, observacao, usuario_id, criado_em) VALUES (?,?,?,?,?,?,NOW())', [$empresaId, $id, $tipo, $quantidade, $obs, current_user()['id']]);
            db()->commit();
            flash('success', 'Estoque atualizado.');
        }
        redirect('produtos.php');
    }

    $nome = trim($_POST['nome'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $precoVenda = parse_money($_POST['preco_venda'] ?? '0');
    $precoCusto = parse_money($_POST['preco_custo'] ?? '0');
    $estoqueAtual = max(0, (int)($_POST['estoque_atual'] ?? 0));
    $estoqueMinimo = max(0, (int)($_POST['estoque_minimo'] ?? 0));
    $tipoProduto = $_POST['tipo_produto'] === 'uso_interno' ? 'uso_interno' : 'venda';

    if ($nome === '') {
        flash('danger', 'Informe o nome do produto.');
    } elseif ($id) {
        db_exec('UPDATE produtos SET nome=?, categoria=?, preco_venda=?, preco_custo=?, estoque_atual=?, estoque_minimo=?, tipo_produto=?, atualizado_em=NOW() WHERE id=? AND empresa_id=?', [$nome,$categoria,$precoVenda,$precoCusto,$estoqueAtual,$estoqueMinimo,$tipoProduto,$id,$empresaId]);
        flash('success', 'Produto atualizado.');
    } else {
        db_exec('INSERT INTO produtos (empresa_id,nome,categoria,preco_venda,preco_custo,estoque_atual,estoque_minimo,tipo_produto,ativo,criado_em,atualizado_em) VALUES (?,?,?,?,?,?,?,?,1,NOW(),NOW())', [$empresaId,$nome,$categoria,$precoVenda,$precoCusto,$estoqueAtual,$estoqueMinimo,$tipoProduto]);
        flash('success', 'Produto cadastrado.');
    }
    redirect('produtos.php');
}

$edit = ($canEdit && isset($_GET['edit'])) ? db_one('SELECT * FROM produtos WHERE id=? AND empresa_id=?', [(int)$_GET['edit'], $empresaId]) : null;
$produtos = db_all('SELECT * FROM produtos WHERE empresa_id=? AND ativo=1 ORDER BY categoria,nome', [$empresaId]);
render_header('Produtos', 'Venda, uso interno e estoque básico');
?>
<div class="grid <?= $canEdit ? 'grid-2' : '' ?>">
<?php if ($canEdit): ?>
<section class="card">
    <div class="card-title"><div><h2><?= $edit ? 'Editar produto' : 'Novo produto' ?></h2><p>Produto para venda ou uso interno</p></div></div>
    <form method="post" class="form-grid">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <div class="form-row"><label>Nome</label><input name="nome" value="<?= e($edit['nome'] ?? '') ?>" required></div>
        <div class="form-row"><label>Categoria</label><input name="categoria" value="<?= e($edit['categoria'] ?? '') ?>" placeholder="Pomada, shampoo, creme..."></div>
        <div class="grid grid-2"><div class="form-row"><label>Preço venda</label><input name="preco_venda" data-money value="<?= e(decimal_br((float)($edit['preco_venda'] ?? 0))) ?>"></div><div class="form-row"><label>Custo</label><input name="preco_custo" data-money value="<?= e(decimal_br((float)($edit['preco_custo'] ?? 0))) ?>"></div></div>
        <div class="grid grid-3"><div class="form-row"><label>Estoque atual</label><input type="number" name="estoque_atual" value="<?= e((string)($edit['estoque_atual'] ?? 0)) ?>"></div><div class="form-row"><label>Estoque mínimo</label><input type="number" name="estoque_minimo" value="<?= e((string)($edit['estoque_minimo'] ?? 0)) ?>"></div><div class="form-row"><label>Tipo</label><select name="tipo_produto"><option value="venda" <?= (($edit['tipo_produto'] ?? '') === 'venda') ? 'selected' : '' ?>>Venda</option><option value="uso_interno" <?= (($edit['tipo_produto'] ?? '') === 'uso_interno') ? 'selected' : '' ?>>Uso interno</option></select></div></div>
        <div class="actions"><button class="btn btn-primary">Salvar</button><?php if($edit): ?><a class="btn btn-light" href="produtos.php">Cancelar</a><?php endif; ?></div>
    </form>
</section>
<?php endif; ?>
<section class="card">
    <div class="card-title"><div><h2>Produtos ativos</h2><p><?= count($produtos) ?> produto(s)</p></div></div>
    <div class="table-wrap"><table><thead><tr><th>Produto</th><th>Preço</th><th>Estoque</th><th>Tipo</th><?php if($canEdit): ?><th>Ações</th><?php endif; ?></tr></thead><tbody>
    <?php foreach($produtos as $p): $baixo = (int)$p['estoque_atual'] <= (int)$p['estoque_minimo']; ?>
    <tr>
        <td><strong><?= e($p['nome']) ?></strong><br><small><?= e($p['categoria'] ?: '-') ?></small></td>
        <td><strong><?= money_br((float)$p['preco_venda']) ?></strong><br><small>Custo <?= money_br((float)$p['preco_custo']) ?></small></td>
        <td><strong style="color:<?= $baixo ? 'var(--danger)' : 'inherit' ?>"><?= (int)$p['estoque_atual'] ?></strong><br><small>Mín.: <?= (int)$p['estoque_minimo'] ?></small></td>
        <td><?= e($p['tipo_produto'] === 'uso_interno' ? 'Uso interno' : 'Venda') ?></td>
        <?php if($canEdit): ?><td class="table-actions">
            <a class="btn btn-light btn-sm" href="produtos.php?edit=<?= (int)$p['id'] ?>">Editar</a>
            <form class="inline-form" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn btn-danger btn-sm" data-confirm="Inativar produto?">Inativar</button></form>
            <details><summary class="btn btn-light btn-sm">Estoque</summary><form method="post" class="form-grid" style="min-width:220px;margin-top:10px;"><?= csrf_field() ?><input type="hidden" name="action" value="estoque"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><select name="tipo_movimento"><option value="entrada">Entrada</option><option value="saida">Saída</option></select><input type="number" name="quantidade" min="1" placeholder="Qtd"><input name="observacao" placeholder="Observação"><button class="btn btn-primary btn-sm">Aplicar</button></form></details>
        </td><?php endif; ?>
    </tr>
    <?php endforeach; ?>
    <?php if(!$produtos): ?><tr><td colspan="5">Nenhum produto cadastrado.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
</div>
<?php render_footer(); ?>
