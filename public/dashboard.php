<?php
require __DIR__ . '/../app/init.php';
require __DIR__ . '/../app/layout.php';
require_login();
$empresaId = current_empresa_id();
$hoje = date('Y-m-d');

$caixa = caixa_aberto($empresaId);
$stats = [
    'agendamentos' => db_one('SELECT COUNT(*) total FROM agendamentos WHERE empresa_id = ? AND data_agendamento = ?', [$empresaId, $hoje])['total'] ?? 0,
    'atendimentos_abertos' => db_one('SELECT COUNT(*) total FROM atendimentos WHERE empresa_id = ? AND status = "em_atendimento"', [$empresaId])['total'] ?? 0,
    'vendas_dia' => db_one('SELECT COALESCE(SUM(valor),0) total FROM pagamentos WHERE empresa_id = ? AND DATE(criado_em) = ?', [$empresaId, $hoje])['total'] ?? 0,
    'clientes' => db_one('SELECT COUNT(*) total FROM clientes WHERE empresa_id = ? AND ativo = 1', [$empresaId])['total'] ?? 0,
];
$agenda = db_all('SELECT a.*, c.nome AS cliente_nome, p.nome AS profissional_nome, s.nome AS servico_nome FROM agendamentos a JOIN clientes c ON c.id = a.cliente_id LEFT JOIN profissionais p ON p.id = a.profissional_id LEFT JOIN servicos s ON s.id = a.servico_id WHERE a.empresa_id = ? AND a.data_agendamento = ? ORDER BY a.hora_inicio ASC LIMIT 8', [$empresaId, $hoje]);
$recentes = db_all('SELECT at.*, c.nome AS cliente_nome, p.nome AS profissional_nome FROM atendimentos at LEFT JOIN clientes c ON c.id = at.cliente_id LEFT JOIN profissionais p ON p.id = at.profissional_id WHERE at.empresa_id = ? ORDER BY at.id DESC LIMIT 6', [$empresaId]);

render_header('Dashboard', 'Resumo operacional de hoje');
?>
<div class="grid grid-3">
    <div class="stat-card"><span>Agenda hoje</span><strong><?= (int)$stats['agendamentos'] ?></strong><small>horários registrados</small></div>
    <div class="stat-card"><span>Em atendimento</span><strong><?= (int)$stats['atendimentos_abertos'] ?></strong><small>comandas abertas</small></div>
    <div class="stat-card"><span>Vendas hoje</span><strong><?= money_br((float)$stats['vendas_dia']) ?></strong><small>pagamentos recebidos</small></div>
    <!-- <div class="stat-card"><span>Caixa</span><strong><?= $caixa ? 'Aberto' : 'Fechado' ?></strong><small><?= $caixa ? 'desde ' . time_br($caixa['aberto_em']) : 'abra para vender' ?></small></div> -->
</div>

<div class="grid grid-2" style="margin-top:16px;">
    <section class="card">
        <div class="card-title">
            <div><h2>Agenda de hoje</h2><p>Próximos atendimentos</p></div>
            <a class="btn btn-light btn-sm" href="agenda.php">Ver agenda</a>
        </div>
        <?php if (!$agenda): ?>
            <div class="empty-state">Nenhum horário agendado para hoje.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Hora</th><th>Cliente</th><th>Serviço</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($agenda as $a): ?>
                        <tr>
                            <td><strong><?= e(substr($a['hora_inicio'], 0, 5)) ?></strong></td>
                            <td><?= e($a['cliente_nome']) ?><br><small><?= e($a['profissional_nome'] ?? '-') ?></small></td>
                            <td><?= e($a['servico_nome'] ?? '-') ?></td>
                            <td><?= status_badge($a['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="card">
        <div class="card-title">
            <div><h2>Atendimentos recentes</h2><p>Últimas comandas</p></div>
            <a class="btn btn-gold btn-sm" href="novo_atendimento.php">Novo atendimento</a>
        </div>
        <?php if (!$recentes): ?>
            <div class="empty-state">Nenhum atendimento registrado.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Cliente</th><th>Total</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($recentes as $r): ?>
                        <tr>
                            <td><?= e($r['cliente_nome'] ?? 'Cliente avulso') ?><br><small><?= e($r['profissional_nome'] ?? '-') ?></small></td>
                            <td><strong><?= money_br((float)$r['valor_total']) ?></strong></td>
                            <td><?= status_badge($r['status']) ?></td>
                            <td><a class="btn btn-light btn-sm" href="atendimento_ver.php?id=<?= (int)$r['id'] ?>">Abrir</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<div class="grid grid-3" style="margin-top:16px;">
    <a href="clientes.php" class="card"><h3>👥 Clientes</h3><p>Cadastre e consulte histórico.</p></a>
    <a href="caixa.php" class="card"><h3>💰 Caixa</h3><p>Abra, movimente e feche o caixa.</p></a>
    <a href="relatorios.php" class="card"><h3>📈 Relatórios</h3><p>Vendas, comissão e formas de pagamento.</p></a>
</div>
<?php render_footer(); ?>
