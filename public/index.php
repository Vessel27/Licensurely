<?php

define('APP_ROOT', dirname(__DIR__));
set_exception_handler(static function (Throwable $exception): void {
    error_log((string) $exception);
    http_response_code(500);
    $errorCode = 500;
    require APP_ROOT . '/public/error.php';
});

$GLOBALS['config'] = require APP_ROOT . '/config/config.php';

if ($GLOBALS['config']['environment'] === 'development') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL);
}

session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
session_start();

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $path = APP_ROOT . '/app/' . str_replace('\\', DIRECTORY_SEPARATOR, substr($class, strlen($prefix))) . '.php';
    if (is_file($path)) {
        require $path;
    }
});

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path): string
{
    return ($GLOBALS['config']['base_url'] ?? '') . $path;
}

function redirect(string $path): never
{
    header('Location: ' . url($path), true, 303);
    exit;
}

function csrf_field(): string
{
    if (empty($_SESSION['_token'])) {
        $_SESSION['_token'] = bin2hex(random_bytes(32));
    }

    return '<input type="hidden" name="_token" value="' . e($_SESSION['_token']) . '">';
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function category_label(string $category): string
{
    return match ($category) {
        'gen_ed' => 'General Education',
        'prof_ed' => 'Professional Education',
        'major' => 'Major',
        default => 'Subject',
    };
}

$routes = new App\Core\Router();
$routes->get('/', [App\Controllers\DashboardController::class, 'home']);
$routes->get('/login', [App\Controllers\AuthController::class, 'login']);
$routes->post('/login', [App\Controllers\AuthController::class, 'authenticate']);
$routes->get('/register', [App\Controllers\AuthController::class, 'register']);
$routes->post('/register', [App\Controllers\AuthController::class, 'createAccount']);
$routes->post('/logout', [App\Controllers\AuthController::class, 'logout']);
$routes->get('/dashboard', [App\Controllers\DashboardController::class, 'dashboard']);
$routes->get('/review/start', [App\Controllers\ReviewController::class, 'start']);
$routes->post('/review/submit', [App\Controllers\ReviewController::class, 'submit']);
$routes->get('/admin', [App\Controllers\AdminController::class, 'dashboard']);
$routes->get('/admin/content', [App\Controllers\AdminController::class, 'index']);
$routes->get('/admin/progress', [App\Controllers\AdminController::class, 'progress']);
$routes->get('/admin/reports', [App\Controllers\AdminController::class, 'reports']);
$routes->post('/admin/course', [App\Controllers\AdminController::class, 'addCourse']);
$routes->post('/admin/subject', [App\Controllers\AdminController::class, 'addSubject']);
$routes->post('/admin/question', [App\Controllers\AdminController::class, 'addQuestion']);

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$scriptDirectory = rawurldecode(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')));
$scriptDirectory = rtrim($scriptDirectory, '/');
if ($scriptDirectory !== '' && ($path === $scriptDirectory || str_starts_with($path, $scriptDirectory . '/'))) {
    $path = substr($path, strlen($scriptDirectory)) ?: '/';
}

$routes->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', rtrim($path, '/') ?: '/');
