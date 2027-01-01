<?php
if (!defined('STUDYAI_API')) {
    http_response_code(403);
    exit;
}
define('GEMINI_API_KEY', getenv('GEMINI_API_KEY') ?: '');

function studyai_token(): string {
    return getenv('STUDYAI_TOKEN') ?: '';
}
function studyai_user(): string {
    return getenv('STUDYAI_USER') ?: 'admin';
}
function studyai_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('STUDYAI_SESSION');
    session_set_cookie_params([
        'lifetime' => 0, 'path' => '/api/', 'secure' => true,
        'httponly' => true, 'samesite' => 'Strict'
    ]);
    session_start();
}
function studyai_authenticated(): bool {
    $secret = studyai_token();
    return strlen($secret) >= 24
        && isset($_SESSION['studyai_auth'], $_SESSION['studyai_expiry'])
        && is_string($_SESSION['studyai_auth'])
        && $_SESSION['studyai_expiry'] >= time()
        && hash_equals(hash_hmac('sha256', studyai_user(), $secret), $_SESSION['studyai_auth']);
}
function studyai_csrf(): string {
    if (empty($_SESSION['studyai_csrf'])) {
        $_SESSION['studyai_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['studyai_csrf'];
}
function studyai_csrf_ok($value): bool {
    return is_string($value) && isset($_SESSION['studyai_csrf'])
        && hash_equals($_SESSION['studyai_csrf'], $value);
}
