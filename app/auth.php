<?php

declare(strict_types=1);

function current_user(): ?array
{
    $user = $_SESSION['user'] ?? null;
    if ($user && ($user['email'] ?? '') === 'demo@salonaria.example') $user['perfil'] = 'demo';
    return $user;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function require_login(): void
{
    salonaria_demo_guard();
    if (!is_logged_in()) {
        redirect('login.php');
    }
    if ((current_user()['perfil'] ?? '') === 'demo' && (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET' || !in_array(basename($_SERVER['SCRIPT_NAME'] ?? ''), ['dashboard.php','clientes.php','profissionais.php','servicos.php','produtos.php','agenda.php','atendimentos.php','atendimento_ver.php','caixa.php','relatorios.php','imprimir_fechamento.php'], true))) {
        http_response_code(403); exit('Demonstração: somente consulta.');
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
        'demo' => ['dashboard','clientes','profissionais_view','servicos_view','produtos_view','agenda_view','atendimentos_view','caixa','relatorios_view'],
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

function demo_login(): bool {
    $u = db_one("SELECT u.id,u.empresa_id,u.nome,u.email,e.nome empresa_nome FROM usuarios u JOIN empresas e ON e.id=u.empresa_id WHERE u.email=? AND u.empresa_id=1 AND u.perfil='recepcao' AND u.ativo=1 AND e.ativo=1", ['demo@salonaria.example']);
    if (!$u) return false;
    session_regenerate_id(true);
    $_SESSION['user'] = $u + ['perfil'=>'demo'];
    return true;
}


// DEMO_READONLY_V1
function salonaria_demo_guard(): void
{
    $u = current_user();

    if (!$u || ($u['perfil'] ?? '') !== 'demo') return;

    if ((int)$u['empresa_id'] !== 1 ||
        strtolower((string)$u['email']) !== 'demo@salonaria.example') {
        http_response_code(403);
        exit('Sessao demonstrativa invalida.');
    }

    try {
        if (db()->exec('SET SESSION TRANSACTION READ ONLY') === false) {
            throw new RuntimeException('Readonly indisponivel');
        }
    } catch (Throwable $e) {
        http_response_code(503);
        exit('Demonstracao temporariamente indisponivel.');
    }
}
