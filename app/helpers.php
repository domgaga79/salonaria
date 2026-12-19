<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    if (preg_match('/^https?:\/\//i', $path)) {
        header('Location: ' . $path);
        exit;
    }

    $prefix = BASE_URL ?: '';
    if ($prefix && substr($path, 0, 1) === '/') {
        header('Location: ' . $prefix . $path);
    } else {
        header('Location: ' . $path);
    }
    exit;
}

function asset(string $path): string
{
    $path = ltrim($path, '/');
    return BASE_URL ? BASE_URL . '/public/' . $path : $path;
}

function url_public(string $path): string
{
    $path = ltrim($path, '/');
    return BASE_URL ? BASE_URL . '/public/' . $path : $path;
}

function money_br(float|int|null $value): string
{
    return 'R$ ' . number_format((float)$value, 2, ',', '.');
}

function decimal_br(float|int|null $value): string
{
    return number_format((float)$value, 2, ',', '.');
}

function parse_money(mixed $value): float
{
    $value = trim((string)$value);
    if ($value === '') {
        return 0.0;
    }
    $value = str_replace(['R$', ' '], '', $value);
    $value = str_replace('.', '', $value);
    $value = str_replace(',', '.', $value);
    return round((float)$value, 2);
}

function only_digits(string $value): string
{
    return preg_replace('/\D+/', '', $value) ?? '';
}

function date_br(?string $date): string
{
    if (!$date) return '-';
    return date('d/m/Y', strtotime($date));
}

function datetime_br(?string $date): string
{
    if (!$date) return '-';
    return date('d/m/Y H:i', strtotime($date));
}

function time_br(?string $date): string
{
    if (!$date) return '-';
    return date('H:i', strtotime($date));
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function flash_get(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $posted = $_POST['csrf_token'] ?? '';
    $valid = is_string($posted) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'] ?? '', $posted);
    if (!$valid) {
        http_response_code(419);
        exit('Sessão expirada ou token inválido. Volte e tente novamente.');
    }
}

function status_badge(string $status): string
{
    $labels = [
        'ativo' => 'Ativo',
        'inativo' => 'Inativo',
        'agendado' => 'Agendado',
        'confirmado' => 'Confirmado',
        'em_atendimento' => 'Em atendimento',
        'finalizado' => 'Finalizado',
        'cancelado' => 'Cancelado',
        'faltou' => 'Faltou',
        'aberto' => 'Aberto',
        'fechado' => 'Fechado',
        'pago' => 'Pago',
        'pendente' => 'Pendente',
        'servico' => 'Serviço',
        'produto' => 'Produto',
        'entrada' => 'Entrada',
        'saida' => 'Saída',
        'sangria' => 'Sangria',
        'reforco' => 'Reforço',
        'venda' => 'Venda',
    ];
    $class = preg_replace('/[^a-z0-9_-]/i', '', $status);
    return '<span class="badge badge-' . e($class) . '">' . e($labels[$status] ?? ucfirst($status)) . '</span>';
}

function request_date(string $name, ?string $default = null): string
{
    $value = $_GET[$name] ?? $_POST[$name] ?? $default ?? date('Y-m-d');
    return preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$value) ? (string)$value : date('Y-m-d');
}

function current_empresa_id(): int
{
    return (int)($_SESSION['user']['empresa_id'] ?? DEFAULT_EMPRESA_ID);
}
