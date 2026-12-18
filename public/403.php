<?php
require_once __DIR__ . '/../app/init.php';
require_once __DIR__ . '/../app/layout.php';
render_header('Acesso negado', 'Você não tem permissão para esta área');
?>
<div class="card">
    <h2>Acesso negado</h2>
    <p>Seu usuário não possui permissão para acessar esta funcionalidade.</p>
    <div class="actions">
        <a href="dashboard.php" class="btn btn-primary">Voltar ao dashboard</a>
    </div>
</div>
<?php render_footer(); ?>
