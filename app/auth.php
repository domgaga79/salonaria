<?php

declare(strict_types=1);

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function require_role(array $roles): void
{
    require_login();
    $role = current_user()['perfil'] ?? '';
    if (!in_array($role, $roles, true)) {
        http_response_code(403);
        require PUBLIC_ROOT . '/403.php';
        exit;
    }
}

function user_can(string $permission): bool
{
    $user = current_user();
    if (!$user) return false;
    $role = $user['perfil'] ?? '';

    $matrix = [
        'admin' => ['*'],
        'recepcao' => ['dashboard', 'clientes', 'profissionais_view', 'servicos_view', 'produtos_view', 'agenda', 'atendimentos'],
        'profissional' => ['dashboard', 'agenda', 'atendimentos_view'],
        'caixa' => ['dashboard', 'clientes', 'agenda_view', 'atendimentos', 'caixa', 'relatorios_view'],
        'estoque' => ['dashboard', 'produtos', 'estoque'],
    ];

    $allowed = $matrix[$role] ?? [];
    return in_array('*', $allowed, true) || in_array($permission, $allowed, true);
}

function require_permission(string $permission): void
{
    require_login();
    if (!user_can($permission)) {
        http_response_code(403);
        require PUBLIC_ROOT . '/403.php';
        exit;
    }
}

function login_attempt(string $email, string $password): bool
{
    $email = strtolower(trim($email));
    $user = db_one('SELECT u.*, e.nome AS empresa_nome FROM usuarios u JOIN empresas e ON e.id = u.empresa_id WHERE LOWER(u.email) = ? AND u.ativo = 1 LIMIT 1', [$email]);

    if (!$user || !password_verify($password, $user['senha_hash'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'empresa_id' => (int)$user['empresa_id'],
        'empresa_nome' => $user['empresa_nome'],
        'nome' => $user['nome'],
        'email' => $user['email'],
        'perfil' => $user['perfil'],
    ];

    db_exec('UPDATE usuarios SET ultimo_login_em = NOW() WHERE id = ?', [(int)$user['id']]);
    log_action('login', 'usuarios', (int)$user['id'], 'Login realizado');
    return true;
}

function logout_user(): void
{
    if (current_user()) {
        log_action('logout', 'usuarios', (int)current_user()['id'], 'Logout realizado');
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function log_action(string $acao, ?string $alvo = null, ?int $alvoId = null, ?string $descricao = null): void
{
    try {
        $user = current_user();
        db_exec(
            'INSERT INTO logs (empresa_id, usuario_id, acao, alvo, alvo_id, descricao, ip, user_agent, criado_em) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())',
            [
                (int)($user['empresa_id'] ?? DEFAULT_EMPRESA_ID),
                $user['id'] ?? null,
                $acao,
                $alvo,
                $alvoId,
                $descricao,
                $_SERVER['REMOTE_ADDR'] ?? null,
                substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
            ]
        );
    } catch (Throwable $e) {
        error_log('[Salonaria log] ' . $e->getMessage());
    }
}

function caixa_aberto(?int $empresaId = null): ?array
{
    $empresaId = $empresaId ?: current_empresa_id();
    return db_one('SELECT * FROM caixas WHERE empresa_id = ? AND status = "aberto" ORDER BY id DESC LIMIT 1', [$empresaId]);
}
