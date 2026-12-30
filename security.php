<?php

const APP_SESSION_TIMEOUT = 1800;

function app_start_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.use_trans_sid', '0');
        $secure = isset($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off';
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    $lastActivity = (int)($_SESSION['last_activity'] ?? 0);
    if ($lastActivity > 0 && time() - $lastActivity > APP_SESSION_TIMEOUT) {
        $_SESSION = [];
        session_regenerate_id(true);
    }
    $_SESSION['last_activity'] = time();
}

function app_csrf_token(): string
{
    app_start_session();
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function app_verify_csrf(?string $token = null): bool
{
    app_start_session();
    if ($token === null) {
        $token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
            ? $_POST['csrf_token']
            : '';
    }
    $expected = $_SESSION['csrf_token'] ?? '';
    return is_string($expected) && $expected !== '' && $token !== '' && hash_equals($expected, $token);
}

function app_require_csrf(): void
{
    if (!app_verify_csrf()) {
        http_response_code(403);
        exit('Your request expired. Refresh the page and try again.');
    }
}

function app_is_authenticated(): bool
{
    app_start_session();
    return isset($_SESSION['id'], $_SESSION['nivel'])
        && (int)$_SESSION['id'] > 0
        && in_array($_SESSION['nivel'], ['admin', 'normal'], true);
}

function app_require_admin(): void
{
    if (!app_is_authenticated() || ($_SESSION['nivel'] ?? '') !== 'admin') {
        header('Location: index.php');
        exit;
    }
}

function app_require_user(): void
{
    if (!app_is_authenticated() || ($_SESSION['nivel'] ?? '') !== 'normal') {
        header('Location: ../admin/index.php');
        exit;
    }
}
