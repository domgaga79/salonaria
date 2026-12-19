<?php
// Credenciais publicas de exemplo: somente no ambiente de demonstracao.
$bacuriDemo = getenv('BACURI_DEMO') === '1';
$demoEmail = $bacuriDemo ? 'admin@bacuridigital.com' : '';
$demoPass = $bacuriDemo ? '123456' : '';
require __DIR__ . '/../app/init.php';

if (current_user()) {
    redirect('dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = trim($_POST['email'] ?? '');
    $senha = (string)($_POST['senha'] ?? '');

    if (login_attempt($email, $senha)) {
        redirect('dashboard.php');
    }
    $error = 'E-mail ou senha inválidos.';
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar · <?= e(APP_NAME) ?></title>
    <meta name="theme-color" content="#151211">
    <meta name="description" content="<?= e(APP_NAME) ?> - controle de salão, barbearia, agenda, caixa e comissões.">
    <meta property="og:title" content="<?= e(APP_NAME) ?>">
    <meta property="og:description" content="Controle de salão, barbearia, agenda, caixa e comissões.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="<?= e(asset('https://salonaria.bacuridigital.com/assets/img/og-salonaria.png')) ?>?v=<?= e(APP_VERSION) ?>">
    <link rel="icon" type="image/svg+xml" href="<?= e(asset('assets/img/favicon.svg')) ?>?v=<?= e(APP_VERSION) ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('assets/img/favicon-32.png')) ?>?v=<?= e(APP_VERSION) ?>">
    <link rel="apple-touch-icon" href="<?= e(asset('assets/img/apple-touch-icon.png')) ?>?v=<?= e(APP_VERSION) ?>">
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>?v=<?= e(APP_VERSION) ?>">
</head>
<body class="login-page">
    <main class="login-card">
        <div class="login-logo">
            <span class="logo-icon">✂</span>
            <div>
                <strong>Salonaria Express</strong>
                <small>Controle de salão e barbearia</small>
            </div>
        </div>

        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <?php foreach (flash_get() as $msg): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endforeach; ?>

        <form method="post" class="form-grid">
            <?= csrf_field() ?>
            <div class="form-row">
                <label for="email">E-mail</label>
                <input id="email" type="email" name="email" autocomplete="email" value="<?= e($_POST['email'] ?? $demoEmail) ?>" required>
            </div>
            <div class="form-row">
                <label for="senha">Senha</label>
                <input id="senha" type="password" name="senha" autocomplete="current-password" required value="<?= htmlspecialchars($demoPass, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <button class="btn btn-primary btn-block" type="submit">Entrar no sistema</button>
                <?php if ($bacuriDemo): ?>
            <div style="margin-top:16px;font-size:.85rem;line-height:1.5" role="note">
                <strong>Acesso de demonstração</strong><br>
                E-mail: <code><?= htmlspecialchars($demoEmail, ENT_QUOTES, 'UTF-8') ?></code><br>
                Senha: <code><?= htmlspecialchars($demoPass, ENT_QUOTES, 'UTF-8') ?></code>
            </div>
        <?php endif; ?>
    </form>
    </main>
</body>
</html>
