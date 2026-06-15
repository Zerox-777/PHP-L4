<?php
// app/Controllers/AuthController.php
namespace App\Controllers;

class AuthController
{
    /**
     * Danh sách user demo (trong thực tế lưu database)
     */
    private array $users;

    public function __construct()
    {
        $this->users = [
            'admin@eventportal.com' => [
                'id'            => 1,
                'name'          => 'Nguyễn Văn Admin',
                'role'          => 'admin',
                'password_hash' => password_hash('Admin@123', PASSWORD_DEFAULT),
            ],
        ];
    }

    // ─── GET /login ───────────────────────────────────────────────────────────

    public function login(): void
    {
        // Nếu đã đăng nhập thì chuyển về dashboard
        if (is_logged_in()) {
            redirect('/dashboard');
        }

        view('auth/login', [
            'view'   => 'auth/login',
            'old'    => flash_get('old', []),
            'errors' => flash_get('errors', []),
        ]);
    }

    // ─── POST /login ──────────────────────────────────────────────────────────

    public function handleLogin(): void
    {
        $email    = trim($_POST['email']    ?? '');
        $password = $_POST['password']      ?? '';
        $remember = ($_POST['remember_me']  ?? '') === '1';

        $errors = [];

        // Validate input
        if ($email === '') {
            $errors['email'] = 'Vui lòng nhập địa chỉ email.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không đúng định dạng.';
        }

        if ($password === '') {
            $errors['password'] = 'Vui lòng nhập mật khẩu.';
        }

        // Verify credentials (chỉ check nếu format đúng)
        $user = $this->users[$email] ?? null;
        if (empty($errors) && (!$user || !password_verify($password, $user['password_hash']))) {
            $errors['password'] = 'Email hoặc mật khẩu không chính xác.';
        }

        // Nếu có lỗi → redirect về login với flash
        if (!empty($errors)) {
            flash_set('errors', $errors);
            flash_set('old', ['email' => $email]);
            redirect('/login');
        }

        // ─── Login thành công ────────────────────────────────────────────────
        // QUAN TRỌNG: Phải gọi session_regenerate_id(true) sau khi xác thực thành công
        // để chống Session Fixation Attack
        session_regenerate_id(true);

        $_SESSION['user_id']          = $user['id'];
        $_SESSION['user_name']        = $user['name'];
        $_SESSION['role']             = $user['role'];
        $_SESSION['login_at']         = time();
        $_SESSION['last_activity_at'] = time();
        $_SESSION['user_agent']       = $_SERVER['HTTP_USER_AGENT'] ?? '';

        if ($remember) {
            // Lab04: chỉ giải thích rủi ro, không lưu password trong cookie
            // Nếu muốn triển khai thật: dùng token ngẫu nhiên, lưu hash token ở server
            flash_set('info', 'Remember me: Lab04 chỉ thảo luận rủi ro. Không lưu password trong cookie.');
        }

        flash_set('success', 'Đăng nhập thành công! Session ID đã được regenerate để chống Session Fixation.');
        redirect('/dashboard');
    }

    // ─── POST /logout ─────────────────────────────────────────────────────────

    public function logout(): void
    {
        // Logout sạch: xóa data, destroy session, xóa cookie
        logout_clean();

        // Tạo session mới chỉ để chứa flash message
        session_start();
        flash_set('success', 'Đăng xuất thành công. Phiên cũ đã được xóa hoàn toàn.');
        redirect('/login');
    }
}
