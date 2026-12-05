<?php

if (defined('APP_BOOTSTRAP')) {
    return;
}
define('APP_BOOTSTRAP', true);

function app_load_env(): array
{
    static $vars = null;

    if ($vars !== null) {
        return $vars;
    }

    $vars = [];
    $ruta = __DIR__ . '/../.env';

    if (!is_readable($ruta)) {
        return $vars;
    }

    foreach (file($ruta, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linea) {
        $linea = trim($linea);

        if ($linea === '' || $linea[0] === '#' || strpos($linea, '=') === false) {
            continue;
        }

        [$clave, $valor] = explode('=', $linea, 2);
        $vars[trim($clave)] = trim($valor, " \t\"'");
    }

    return $vars;
}

function app_env(string $clave, $default = null)
{
    $vars = app_load_env();

    return $vars[$clave] ?? $default;
}

function app_bool($valor): bool
{
    return filter_var($valor, FILTER_VALIDATE_BOOLEAN);
}

if (!defined('APP_DEBUG')) {
    define('APP_DEBUG', app_bool(app_env('APP_DEBUG', 'false')));
}

if (!defined('APP_ENV')) {
    define('APP_ENV', app_env('APP_ENV', 'production'));
}

error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('display_startup_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');

set_exception_handler(function (Throwable $ex): void {
    error_log('Excepción no controlada: ' . $ex->getMessage());

    if (!headers_sent()) {
        http_response_code(500);
    }

    if (APP_DEBUG) {
        echo '<pre>' . htmlspecialchars((string) $ex, ENT_QUOTES, 'UTF-8') . '</pre>';
    } else {
        echo 'Error interno del servidor.';
    }
});

function app_is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') == 443);
}

function app_session_start(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $secure = app_is_https();

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    ini_set('session.cookie_secure', $secure ? '1' : '0');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

if (PHP_SAPI !== 'cli') {
    app_session_start();
}

function app_base_path(): string
{
    static $base = null;

    if ($base !== null) {
        return $base;
    }

    $documentRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
    $projectRoot = str_replace('\\', '/', realpath(dirname(__DIR__)) ?: '');

    if ($documentRoot !== '' && $projectRoot !== '' && strpos($projectRoot, $documentRoot) === 0) {
        $base = rtrim(substr($projectRoot, strlen($documentRoot)), '/');
    } else {
        $base = '';
    }

    return $base;
}

if (!defined('BASE_URL')) {
    define('BASE_URL', app_base_path());
}

function app_url(string $ruta = ''): string
{
    return app_base_path() . '/' . ltrim($ruta, '/');
}

function redirect(string $ruta): void
{
    header('Location: ' . app_url($ruta));
    exit();
}

function e($valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

function json_response(array $datos, int $codigo = 200): void
{
    http_response_code($codigo);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit();
}

function app_is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function require_post(): void
{
    if (!app_is_post()) {
        http_response_code(405);
        header('Allow: POST');
        exit('Método no permitido.');
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_validate(?string $token): bool
{
    return is_string($token)
        && $token !== ''
        && isset($_SESSION['_csrf'])
        && hash_equals($_SESSION['_csrf'], $token);
}

function csrf_token_from_request(): ?string
{
    return $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
}

function csrf_require(): void
{
    if (!csrf_validate(csrf_token_from_request())) {
        http_response_code(419);
        exit('Token CSRF inválido o expirado.');
    }
}

function current_patient_id(): ?int
{
    return isset($_SESSION['usuario_id']) ? (int) $_SESSION['usuario_id'] : null;
}

function current_doctor_id(): ?int
{
    return isset($_SESSION['doctor_id']) ? (int) $_SESSION['doctor_id'] : null;
}

function is_patient(): bool
{
    return current_patient_id() !== null;
}

function is_doctor(): bool
{
    return current_doctor_id() !== null;
}

function require_login(): void
{
    if (!is_patient() && !is_doctor()) {
        redirect('views/users/login_register.php');
    }
}

function require_patient(): void
{
    if (!is_patient()) {
        redirect('views/users/login_register.php');
    }
}

function require_doctor(): void
{
    if (!is_doctor()) {
        redirect('views/doctor/login.php');
    }
}

function require_admin(): void
{
    http_response_code(403);
    exit('Acceso denegado.');
}
