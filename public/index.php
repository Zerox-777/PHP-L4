<?php
// public/index.php — Front Controller

require __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\RegistrationController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;

// ─── Cấu hình Session Cookie ───────────────────────────────────────────────
// Phải gọi TRƯỚC session_start()
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

session_name('MINIEVENTSESSID');
session_set_cookie_params([
    'lifetime' => 0,           // cookie tồn tại đến khi đóng trình duyệt
    'path'     => '/',
    'domain'   => '',
    'secure'   => $isHttps,   // local HTTP: false | production HTTPS: true
    'httponly' => true,        // không cho JS đọc cookie
    'samesite' => 'Lax',      // chống CSRF cơ bản
]);
session_start();

// ─── Kiểm tra trạng thái phiên ────────────────────────────────────────────
check_session_timeout();
check_session_context();

// ─── Khai báo Routes ──────────────────────────────────────────────────────
$router = new Router();

$router->get('/',                        [HomeController::class,         'index']);
$router->get('/registrations',           [RegistrationController::class, 'index']);
$router->get('/registrations/create',    [RegistrationController::class, 'create']);
$router->post('/registrations',          [RegistrationController::class, 'store']);
$router->get('/login',                   [AuthController::class,         'login']);
$router->post('/login',                  [AuthController::class,         'handleLogin']);
$router->post('/logout',                 [AuthController::class,         'logout']);
$router->get('/dashboard',               [DashboardController::class,    'index']);
$router->get('/session-demo',            [DashboardController::class,    'sessionDemo']);

// ─── Dispatch ─────────────────────────────────────────────────────────────
$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
);
