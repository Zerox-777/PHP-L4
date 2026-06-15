<!-- views/dashboard.php -->
<h1>📊 Dashboard</h1>
<p>Trang này chỉ hiển thị khi đã đăng nhập. Truy cập khi chưa login sẽ bị redirect về /login.</p>

<div class="grid-4" style="margin-bottom:24px">
    <div class="stat-box">
        <div class="stat-number"><?= (int)($total ?? 0) ?></div>
        <div class="stat-label">Tổng đăng ký sự kiện</div>
    </div>
    <div class="stat-box" style="background:linear-gradient(135deg,#0ea5e9,#0284c7)">
        <div class="stat-number"><?= h($_SESSION['role'] ?? '—') ?></div>
        <div class="stat-label">Vai trò (Role)</div>
    </div>
    <div class="stat-box" style="background:linear-gradient(135deg,#16a34a,#15803d)">
        <div class="stat-number"><?= date('H:i', $_SESSION['login_at'] ?? time()) ?></div>
        <div class="stat-label">Đăng nhập lúc</div>
    </div>
    <div class="stat-box" style="background:linear-gradient(135deg,#d97706,#b45309)">
        <div class="stat-number"><?= date('H:i', $_SESSION['last_activity_at'] ?? time()) ?></div>
        <div class="stat-label">Hoạt động gần nhất</div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <h2>👤 Thông tin phiên đăng nhập</h2>
        <table class="table">
            <tr><th>User ID</th><td><?= h((string)($_SESSION['user_id'] ?? '—')) ?></td></tr>
            <tr><th>Họ tên</th><td><?= h($_SESSION['user_name'] ?? '—') ?></td></tr>
            <tr><th>Role</th><td><?= h($_SESSION['role'] ?? '—') ?></td></tr>
            <tr><th>Đăng nhập lúc</th><td><?= h(date('Y-m-d H:i:s', $_SESSION['login_at'] ?? time())) ?></td></tr>
            <tr><th>Hoạt động gần nhất</th><td><?= h(date('Y-m-d H:i:s', $_SESSION['last_activity_at'] ?? time())) ?></td></tr>
            <tr><th>Idle timeout</th><td>15 phút (đổi thành 60 giây để test)</td></tr>
        </table>
    </div>

    <div class="card">
        <h2>🔒 Trạng thái bảo mật phiên</h2>
        <table class="table">
            <tr><th>Session Name</th><td><code><?= h(session_name()) ?></code></td></tr>
            <tr><th>HttpOnly Cookie</th><td>✅ Bật</td></tr>
            <tr><th>SameSite</th><td>✅ Lax</td></tr>
            <tr><th>Secure</th><td><?= (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? '✅ Bật (HTTPS)' : '⚠️ Tắt (Local HTTP)' ?></td></tr>
            <tr><th>session_regenerate_id</th><td>✅ Đã gọi khi login</td></tr>
            <tr><th>Logout method</th><td>✅ POST (không phải GET)</td></tr>
        </table>

        <div class="flex mt-4">
            <a class="btn secondary" href="/session-demo">🔍 Debug JSON</a>
            <a class="btn primary" href="/registrations">📋 Xem đăng ký</a>
        </div>
    </div>
</div>

<div class="card" style="background:#fafafa">
    <h3>💡 Giải thích session_regenerate_id(true)</h3>
    <p class="mb-0">
        Trước khi login, session ID tồn tại nhưng chưa đại diện cho bất kỳ user nào.
        Kẻ tấn công có thể dùng kỹ thuật <strong>Session Fixation</strong> để biết trước session ID rồi
        đợi victim login. Sau khi gọi <code>session_regenerate_id(true)</code>, session ID cũ bị hủy
        và session ID mới được tạo — kẻ tấn công mất quyền truy cập.
    </p>
</div>
