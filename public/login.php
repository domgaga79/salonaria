<?php
require __DIR__ . '/../app/init.php';

if (current_user()) {
    redirect('dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (isset($_POST['demo'])) {
        if (demo_login()) redirect('dashboard.php');
        $error = 'Demonstração indisponível.';
    } else {
    $email = trim($_POST['email'] ?? '');
    $senha = (string)($_POST['senha'] ?? '');

    if (login_attempt($email, $senha)) {
        redirect('dashboard.php');
    }
    $error = 'E-mail ou senha inválidos.';
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar · <?= e(APP_NAME) ?></title>
    <meta name="theme-color" content="#070b14">
    <meta name="description" content="<?= e(APP_NAME) ?> - controle de salão, barbearia, agenda, caixa e comissões.">
    <meta property="og:title" content="<?= e(APP_NAME) ?>">
    <meta property="og:description" content="Controle de salão, barbearia, agenda, caixa e comissões.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="<?= e(asset('https://salonaria.bacuridigital.com/assets/img/og-salonaria.png')) ?>?v=<?= e(APP_VERSION) ?>-visual1">
    <link rel="icon" type="image/svg+xml" href="<?= e(asset('assets/img/favicon.svg')) ?>?v=<?= e(APP_VERSION) ?>-visual1">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('assets/img/favicon-32.png')) ?>?v=<?= e(APP_VERSION) ?>-visual1">
    <link rel="apple-touch-icon" href="<?= e(asset('assets/img/apple-touch-icon.png')) ?>?v=<?= e(APP_VERSION) ?>-visual1">
    <link rel="stylesheet" href="<?= e(asset('assets/css/app.css')) ?>?v=<?= e(APP_VERSION) ?>-visual1">
</head>
<body class="login-page">
    <main class="login-card">
        <div class="login-logo">
            <span class="logo-icon">✂️</span>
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
                <input id="email" type="email" name="email" autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="form-row">
                <label for="senha">Senha</label>
                <input id="senha" type="password" name="senha" autocomplete="current-password" required>
            </div>
            <button class="btn btn-primary btn-block" type="submit">Entrar no sistema</button>
        </form>


    <form method="post" class="form-grid" style="margin-top:16px">
<?= csrf_field() ?>
<button class="btn btn-primary btn-block" id="btn-demo" name="demo" value="1" type="submit">Experimentar demonstração</button>
<small>Acesso imediato com dados fictícios (somente consulta).</small>
</form>
</main>
<?php if (($_GET['demo'] ?? '') === '1' &&
    in_array($_SERVER['HTTP_SEC_FETCH_SITE'] ?? '', ['same-origin','same-site','none'], true)): ?>
<script>
const demoButton = document.getElementById('btn-demo');
if (demoButton) demoButton.click();
</script>
<?php endif; ?>
</body>
</html>
