<?php
// app/Support/helpers.php

/**
 * Escape output để tránh XSS
 */
function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect về path khác và dừng script
 */
function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

/**
 * Lưu flash message (chỉ tồn tại 1 request)
 */
function flash_set(string $key, mixed $value): void
{
    $_SESSION['_flash'][$key] = $value;
}

/**
 * Lấy và xóa flash message
 */
function flash_get(string $key, mixed $default = null): mixed
{
    $value = $_SESSION['_flash'][$key] ?? $default;
    unset($_SESSION['_flash'][$key]);
    return $value;
}

/**
 * Kiểm tra user đã đăng nhập chưa
 */
function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Yêu cầu đăng nhập - nếu chưa thì redirect về /login
 */
function require_login(): void
{
    if (!is_logged_in()) {
        flash_set('error', 'Vui lòng đăng nhập để truy cập trang này.');
        redirect('/login');
    }
}

/**
 * Kiểm tra idle timeout - nếu quá 15 phút thì logout sạch
 */
function check_session_timeout(): void
{
    $idleLimit = 15*60; // 15 phút (demo: đổi thành 60 để test nhanh)

    if (!isset($_SESSION['user_id'])) {
        return;
    }

    $last = $_SESSION['last_activity_at'] ?? time();
    if (time() - $last > $idleLimit) {
       unset($_SESSION['user_id']);
        unset($_SESSION['user_role']); 
        $_SESSION['timeout_triggered'] = true;
        flash_set('error', 'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.');
        redirect('/login');
    }

    $_SESSION['last_activity_at'] = time();
}

/**
 * Kiểm tra ngữ cảnh session qua User-Agent (bảo vệ cơ bản)
 */
function check_session_context(): void
{
    if (!isset($_SESSION['user_id'])) {
        return;
    }

    $currentAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    $savedAgent   = $_SESSION['user_agent'] ?? '';

    if ($savedAgent !== '' && $savedAgent !== $currentAgent) {
        logout_clean();
        $_SESSION = [];
        flash_set('error', 'Phiên có dấu hiệu bất thường. Vui lòng đăng nhập lại.');
        redirect('/login');
    }
}

/**
 * Logout sạch: xóa session data, destroy session, xóa cookie phiên
 */
function logout_clean(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

/**
 * Render view thông qua layout
 */
function view(string $viewName, array $data = []): void
{
    extract($data);
    $view = $viewName;
    require __DIR__ . '/../../views/layout.php';
}

/**
 * Lấy đường dẫn đến file view
 */
function view_path(string $viewName): string
{
    return __DIR__ . '/../../views/' . $viewName . '.php';
}
