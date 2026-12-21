<?php

declare(strict_types=1);

function active_nav(string $file): string
{
    $current = basename($_SERVER['SCRIPT_NAME'] ?? '');
    return $current === $file ? 'active' : '';
}

function render_header(string $title, string $section = ''): void
{
    $user = current_user();
    $empresa = $user['empresa_nome'] ?? APP_NAME;
    $caixa = is_logged_in() ? caixa_aberto() : null;
    ?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= e($title) ?> · <?= e(APP_NAME) ?></title>
    <meta name="theme-color" content="#070b14">
    <meta name="description" content="<?= e(APP_NAME) ?> - controle de salão, barbearia, agenda, caixa e comissões.">
    <meta property="og:title" content="<?= e($title) ?> · <?= e(APP_NAME) ?>">
    <meta property="og:description" content="Controle de salão, barbearia, agenda, caixa e comissões.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="<?= e(asset('https://salonaria.bacuridigital.com/assets/img/og-salonaria.png')) ?>?v=<?= e(APP_VERSION) ?>-visual1">
    <link rel="icon" type="image/svg+xml" href="<?= e(asset('assets/img/favicon.svg')) ?>?v=<?= e(APP_VERSION) ?>-visual1">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('assets/img/favicon-32.png')) ?>?v=<?= e(APP_VERSION) ?>-visual1">
    <link rel="apple-touch-icon" href="<?= e(asset('assets/img/apple-touch-icon.png')) ?>?v=<?= e(APP_VERSION) ?>-visual1">
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>?v=<?= e(APP_VERSION) ?>-visual1">
<link rel="stylesheet" href="<?= e(asset('assets/css/theme-v3.css')) ?>?v=3">
<script src="<?= e(asset('assets/js/theme-v3.js')) ?>?v=3"></script>
</head>
<body>
<?php if ($user): ?>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <div class="brand-box">
            <a href="dashboard.php" class="brand-mark" aria-label="Salonaria Express">
                <span class="brand-icon">✂️</span>
                <span>
                    <strong>Salonaria</strong>
                    <small>Express</small>
                </span>
            </a>
            <button class="sidebar-close" type="button" data-close-menu>×</button>
        </div>

        <nav class="nav-menu">
            <a class="<?= active_nav('dashboard.php') ?>" href="dashboard.php"><span>📊</span> Dashboard</a>
            <?php if (user_can('agenda') || user_can('agenda_view')): ?><a class="<?= active_nav('agenda.php') ?>" href="agenda.php"><span>📅</span> Agenda</a><?php endif; ?>
            <?php if (user_can('clientes')): ?><a class="<?= active_nav('clientes.php') ?>" href="clientes.php"><span>👥</span> Clientes</a><?php endif; ?>
            <?php if (user_can('profissionais') || user_can('profissionais_view')): ?><a class="<?= active_nav('profissionais.php') ?>" href="profissionais.php"><span>💈</span> Profissionais</a><?php endif; ?>
            <?php if (user_can('servicos') || user_can('servicos_view')): ?><a class="<?= active_nav('servicos.php') ?>" href="servicos.php"><span>✨</span> Serviços</a><?php endif; ?>
            <?php if (user_can('produtos') || user_can('produtos_view')): ?><a class="<?= active_nav('produtos.php') ?>" href="produtos.php"><span>🧴</span> Produtos</a><?php endif; ?>
            <?php if (user_can('atendimentos') || user_can('atendimentos_view')): ?><a class="<?= active_nav('atendimentos.php') ?><?= active_nav('novo_atendimento.php') ?>" href="atendimentos.php"><span>🧾</span> Atendimentos</a><?php endif; ?>
            <?php if (user_can('caixa')): ?><a class="<?= active_nav('caixa.php') ?>" href="caixa.php"><span>💰</span> Caixa</a><?php endif; ?>
            <?php if (user_can('relatorios') || user_can('relatorios_view')): ?><a class="<?= active_nav('relatorios.php') ?>" href="relatorios.php"><span>📈</span> Relatórios</a><?php endif; ?>
            <?php if (($user['perfil'] ?? '') === 'admin'): ?><a class="<?= active_nav('usuarios.php') ?>" href="usuarios.php"><span>🔐</span> Usuários</a><?php endif; ?>
        </nav>

        <div class="sidebar-footer">
            <a href="logout.php" class="logout-button" data-confirm="Deseja realmente sair do sistema?">Sair</a>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <button class="menu-toggle" type="button" data-open-menu>☰</button>
            <div>
                <h1><?= e($title) ?></h1>
                <p><?= e($section ?: $empresa) ?></p>
            </div>
            <div class="topbar-actions"><button type="button" class="bacuri-theme-toggle"
id="bacuri-theme-toggle" aria-pressed="false"
aria-label="Alternar tema claro e escuro">☾ Escuro</button>
                <div class="user-pill">
                    <span><?= e(substr($user['nome'] ?? 'U', 0, 1)) ?></span>
                    <div>
                        <strong><?= e($user['nome'] ?? '') ?></strong>
                        <small><?= e($user['perfil'] ?? '') ?></small>
                    </div>
                </div>
                <a href="caixa.php" class="cash-status-pill <?= $caixa ? 'is-open' : 'is-closed' ?>" title="Ir para o caixa">
                    <span class="cash-dot"></span>
                    <div>
                        <strong>Caixa <?= $caixa ? 'aberto' : 'fechado' ?></strong>
                        <small><?= $caixa ? 'desde ' . time_br($caixa['aberto_em'] ?? '') : 'sem caixa aberto' ?></small>
                    </div>
                </a>
                <!-- <a href="logout.php" class="btn btn-light logout-top" data-confirm="Deseja realmente sair do sistema?">🚪 Deslogar</a> -->
            </div>
        </header><?php if (($user['perfil'] ?? '') === 'demo'): ?>
<div class="bacuri-demo-notice" role="status">Ambiente demonstrativo · Dados fictícios · Somente consulta</div>
<?php endif; ?>

        <?php foreach (flash_get() as $msg): ?>
            <div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div>
        <?php endforeach; ?>
<?php else: ?>
<?php foreach (flash_get() as $msg): ?>
    <div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div>
<?php endforeach; ?>
<?php endif; ?>
    <?php
}

function render_footer(): void
{
    if (current_user()): ?>
    </main>
</div>
<div class="mobile-bottom-nav">
    <a href="dashboard.php" class="<?= active_nav('dashboard.php') ?>">📊<span>Início</span></a>
    <a href="agenda.php" class="<?= active_nav('agenda.php') ?>">📅<span>Agenda</span></a>
    <a href="novo_atendimento.php" class="<?= active_nav('novo_atendimento.php') ?>">➕<span>Novo</span></a>
    <a href="caixa.php" class="<?= active_nav('caixa.php') ?>">💰<span>Caixa</span></a>
    <a href="logout.php" data-confirm="Deseja realmente sair do sistema?">🚪<span>Sair</span></a>
</div>
<?php endif; ?>
<script src="<?= e(asset('assets/js/app.js')) ?>?v=<?= e(APP_VERSION) ?>-visual1"></script>
</body>
</html>
<?php
}
