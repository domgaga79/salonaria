<?php
require __DIR__ . '/../app/init.php';
require __DIR__ . '/../app/layout.php';
require_permission('atendimentos');
$empresaId = current_empresa_id();
$agendamento = null;
if (isset($_GET['agendamento_id'])) {
    $agendamento = db_one('SELECT * FROM agendamentos WHERE id=? AND empresa_id=?', [(int)$_GET['agendamento_id'], $empresaId]);
}
$clientes = db_all('SELECT id,nome,telefone FROM clientes WHERE empresa_id=? AND ativo=1 ORDER BY nome', [$empresaId]);
$profissionais = db_all('SELECT id,nome,comissao_percentual FROM profissionais WHERE empresa_id=? AND ativo=1 ORDER BY nome', [$empresaId]);
$servicos = db_all('SELECT id,nome,preco,comissao_percentual,duracao_minutos FROM servicos WHERE empresa_id=? AND ativo=1 ORDER BY nome', [$empresaId]);
$produtos = db_all('SELECT id,nome,preco_venda,estoque_atual FROM produtos WHERE empresa_id=? AND ativo=1 AND tipo_produto="venda" ORDER BY nome', [$empresaId]);
render_header('Novo atendimento', 'Abra uma comanda para cliente, serviço e produto');
?>
<form method="post" action="salvar_atendimento.php" id="form-atendimento">
    <?= csrf_field() ?>
    <input type="hidden" name="agendamento_id" value="<?= (int)($agendamento['id'] ?? 0) ?>">
    <div class="grid grid-2">
        <section class="card">
            <div class="card-title"><div><h2>Dados do atendimento</h2><p>Cliente e profissional responsável</p></div></div>
            <div class="form-grid">
                <div class="form-row"><label>Cliente</label><select name="cliente_id" required><option value="">Selecione</option><?php foreach($clientes as $c): ?><option value="<?= (int)$c['id'] ?>" <?= ((int)($agendamento['cliente_id']??0)===(int)$c['id'])?'selected':'' ?>><?= e($c['nome']) ?><?= $c['telefone']?' · '.e($c['telefone']):'' ?></option><?php endforeach; ?></select></div>
                <div class="form-row"><label>Profissional principal</label><select name="profissional_id" required><option value="">Selecione</option><?php foreach($profissionais as $p): ?><option value="<?= (int)$p['id'] ?>" data-comissao="<?= e((string)$p['comissao_percentual']) ?>" <?= ((int)($agendamento['profissional_id']??0)===(int)$p['id'])?'selected':'' ?>><?= e($p['nome']) ?> · <?= decimal_br((float)$p['comissao_percentual']) ?>%</option><?php endforeach; ?></select></div>
                <div class="form-row"><label>Observações</label><textarea name="observacoes" placeholder="Ex.: cliente chegou sem agendamento, preferência do corte, alergias..."></textarea></div>
            </div>
        </section>

        <section class="card">
            <div class="card-title"><div><h2>Adicionar itens</h2><p>Serviços e produtos vendidos</p></div></div>
            <div class="item-builder">
                <div class="form-row"><label>Item</label><select id="item-select"><option value="">Selecione</option><optgroup label="Serviços"><?php foreach($servicos as $s): ?><option value="servico:<?= (int)$s['id'] ?>" data-tipo="servico" data-id="<?= (int)$s['id'] ?>" data-nome="<?= e($s['nome']) ?>" data-preco="<?= e((string)$s['preco']) ?>" data-comissao="<?= e((string)$s['comissao_percentual']) ?>"><?= e($s['nome']) ?> · <?= money_br((float)$s['preco']) ?></option><?php endforeach; ?></optgroup><optgroup label="Produtos"><?php foreach($produtos as $p): ?><option value="produto:<?= (int)$p['id'] ?>" data-tipo="produto" data-id="<?= (int)$p['id'] ?>" data-nome="<?= e($p['nome']) ?>" data-preco="<?= e((string)$p['preco_venda']) ?>" data-comissao="0"><?= e($p['nome']) ?> · <?= money_br((float)$p['preco_venda']) ?> · Est.: <?= (int)$p['estoque_atual'] ?></option><?php endforeach; ?></optgroup></select></div>
                <div class="form-row"><label>Preço</label><input id="item-preco" data-money value="0,00"></div>
                <div class="form-row"><label>Qtd</label><input id="item-qtd" type="number" min="1" value="1"></div>
                <div class="form-row"><label>Comissão %</label><input id="item-comissao" data-money value="0,00"></div>
                <button class="btn btn-gold" type="button" id="add-item">Adicionar</button>
            </div>
            <div id="itens" class="item-list" style="margin-top:14px;"></div>
            <div class="total-box" style="margin-top:14px;"><div class="total-line"><span>Total do atendimento</span><strong id="total-label">R$ 0,00</strong></div></div>
        </section>
    </div>
    <section class="card" style="margin-top:16px;">
        <div class="actions-between">
            <a class="btn btn-light" href="atendimentos.php">Cancelar</a>
            <button class="btn btn-primary" type="submit">Salvar atendimento</button>
        </div>
    </section>
</form>

<script>
(function(){
    const select = document.getElementById('item-select');
    const preco = document.getElementById('item-preco');
    const qtd = document.getElementById('item-qtd');
    const comissao = document.getElementById('item-comissao');
    const add = document.getElementById('add-item');
    const itens = document.getElementById('itens');
    const totalLabel = document.getElementById('total-label');
    let total = 0;
    function parseMoney(v){ v = String(v||'0').replace(/[^0-9,.-]/g,'').replace('.', '').replace(',', '.'); return Number(v||0); }
    function fmt(v){ return Number(v||0).toLocaleString('pt-BR',{style:'currency',currency:'BRL'}); }
    function recalc(){ total = 0; itens.querySelectorAll('.item-row').forEach(row => total += Number(row.dataset.total || 0)); totalLabel.textContent = fmt(total); }
    select.addEventListener('change', () => {
        const opt = select.selectedOptions[0]; if(!opt) return;
        preco.value = Number(opt.dataset.preco || 0).toLocaleString('pt-BR',{minimumFractionDigits:2, maximumFractionDigits:2});
        comissao.value = Number(opt.dataset.comissao || 0).toLocaleString('pt-BR',{minimumFractionDigits:2, maximumFractionDigits:2});
    });
    add.addEventListener('click', () => {
        const opt = select.selectedOptions[0];
        if(!opt || !opt.dataset.id){ alert('Selecione um item.'); return; }
        const quantidade = Math.max(1, parseInt(qtd.value || '1', 10));
        const valor = parseMoney(preco.value);
        const perc = parseMoney(comissao.value);
        const subtotal = quantidade * valor;
        const row = document.createElement('div');
        row.className = 'item-row';
        row.dataset.total = subtotal.toFixed(2);
        row.innerHTML = `
            <div><strong>${opt.dataset.nome}</strong><br><small>${opt.dataset.tipo === 'servico' ? 'Serviço' : 'Produto'}</small></div>
            <div>Qtd: <strong>${quantidade}</strong></div>
            <div>${fmt(valor)}</div>
            <div><strong>${fmt(subtotal)}</strong></div>
            <button class="btn btn-danger btn-sm" type="button">Remover</button>
            <input type="hidden" name="tipo[]" value="${opt.dataset.tipo}">
            <input type="hidden" name="item_id[]" value="${opt.dataset.id}">
            <input type="hidden" name="descricao[]" value="${opt.dataset.nome.replace(/"/g,'&quot;')}">
            <input type="hidden" name="quantidade[]" value="${quantidade}">
            <input type="hidden" name="preco_unit[]" value="${valor.toFixed(2)}">
            <input type="hidden" name="comissao_percentual[]" value="${perc.toFixed(2)}">
        `;
        row.querySelector('button').addEventListener('click', () => { row.remove(); recalc(); });
        itens.appendChild(row);
        recalc();
    });
    document.getElementById('form-atendimento').addEventListener('submit', (ev) => { if(!itens.querySelector('.item-row')){ ev.preventDefault(); alert('Adicione pelo menos um serviço ou produto.'); } });
    <?php if(!empty($agendamento['servico_id'])): ?>
    const auto = select.querySelector('option[value="servico:<?= (int)$agendamento['servico_id'] ?>"]');
    if(auto){ select.value = auto.value; select.dispatchEvent(new Event('change')); add.click(); }
    <?php endif; ?>
})();
</script>
<?php render_footer(); ?>
