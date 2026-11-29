<?php
declare(strict_types=1);
session_start();

function load_env(string $path): void {
    if (!is_file($path)) return;
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
        [$key, $value] = explode('=', $line, 2);
        if (!array_key_exists(trim($key), $_ENV)) $_ENV[trim($key)] = trim(trim($value), "\"'");
    }
}
load_env(dirname(__DIR__) . '/.env');
function envv(string $key, string $default = ''): string { return (string)($_ENV[$key] ?? getenv($key) ?: $default); }
define('DB_HOST', envv('DB_HOST', '127.0.0.1'));
define('DB_NAME', envv('DB_NAME', 'student'));
define('DB_USER', envv('DB_USER', 'root'));
define('DB_PASS', envv('DB_PASS', ''));
define('MAX_FILE_MB', max(1, (int)envv('MAX_FILE_MB', '5')));
define('MAX_FILES', max(1, (int)envv('MAX_FILES', '5')));
define('SLIDE_SECONDS', max(2, (int)envv('SLIDE_SECONDS', '5')));
define('ADMIN_PASSWORD', envv('ADMIN_PASSWORD', 'change-this-password'));
function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function flash(string $key, ?string $value = null): ?string {
    if ($value !== null) { $_SESSION['flash'][$key] = $value; return null; }
    $result = $_SESSION['flash'][$key] ?? null; unset($_SESSION['flash'][$key]); return $result;
}
function redirect(string $path): never { header('Location: ' . $path); exit; }
function csrf_field(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}
function verify_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403); exit('Invalid request token.');
    }
}
function admin_logged_in(): bool { return !empty($_SESSION['admin']); }
