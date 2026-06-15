<!-- views/home.php -->
<div class="flex-between" style="margin-bottom:28px">
    <div>
        <h1>🎪 Mini Event Registration Portal</h1>
        <p style="font-size:16px"> PHP Secure Forms, PRG, Anti-spam &amp; Session Login Flow</p>
    </div>
    <a class="btn primary" href="/registrations/create">+ Đăng ký sự kiện</a>
</div>

<div class="grid-4" style="margin-bottom:28px">
    <div class="feature-card">
        <span class="feature-icon">🔒</span>
        <h3>Secure Form</h3>
        <p class="mb-0">GET/POST đúng role, đọc input an toàn qua $_POST + trim(), escape output bằng h().</p>
    </div>
    <div class="feature-card">
        <span class="feature-icon">✅</span>
        <h3>Validation + PRG</h3>
        <p class="mb-0">Server-side validation đầy đủ. POST thành công → Redirect → GET để tránh submit trùng.</p>
    </div>
    <div class="feature-card">
        <span class="feature-icon">🛡️</span>
        <h3>Anti-spam</h3>
        <p class="mb-0">Honeypot field bẫy bot và rate limit 5 giây bằng session để giảm spam cơ bản.</p>
    </div>
    <div class="feature-card">
        <span class="feature-icon">🔑</span>
        <h3>Login / Session</h3>
        <p class="mb-0">Cookie flags (HttpOnly, SameSite), regenerate ID, idle timeout, logout sạch.</p>
    </div>
</div>

<div class="card">
    <h2>📋 Route map của ứng dụng</h2>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Method</th>
                    <th>URL</th>
                    <th>Controller@Action</th>
                    <th>Mô tả</th>
                </tr>
            </thead>
            <tbody>
                <tr><td><span class="badge startup">GET</span></td><td>/</td><td>HomeController@index</td><td>Trang tổng quan</td></tr>
                <tr><td><span class="badge startup">GET</span></td><td>/registrations</td><td>RegistrationController@index</td><td>Danh sách đăng ký + flash</td></tr>
                <tr><td><span class="badge startup">GET</span></td><td>/registrations/create</td><td>RegistrationController@create</td><td>Form đăng ký sự kiện</td></tr>
                <tr><td><span class="badge tech">POST</span></td><td>/registrations</td><td>RegistrationController@store</td><td>Validate + anti-spam + lưu JSON + redirect</td></tr>
                <tr><td><span class="badge startup">GET</span></td><td>/login</td><td>AuthController@login</td><td>Form đăng nhập</td></tr>
                <tr><td><span class="badge tech">POST</span></td><td>/login</td><td>AuthController@handleLogin</td><td>Verify + regenerate session + redirect</td></tr>
                <tr><td><span class="badge tech">POST</span></td><td>/logout</td><td>AuthController@logout</td><td>Logout sạch + redirect</td></tr>
                <tr><td><span class="badge startup">GET</span></td><td>/dashboard</td><td>DashboardController@index</td><td>Chỉ user đã đăng nhập</td></tr>
                <tr><td><span class="badge startup">GET</span></td><td>/session-demo</td><td>DashboardController@sessionDemo</td><td>Debug session JSON</td></tr>
                <tr><td><span class="badge design">ANY</span></td><td>/* không tồn tại</td><td>Router</td><td>404 Not Found</td></tr>
                <tr><td><span class="badge workshop">WRONG</span></td><td>/* method sai</td><td>Router</td><td>405 Method Not Allowed</td></tr>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h2>🚀 Bắt đầu nhanh</h2>
    <p>Tài khoản demo: <strong>admin@eventportal.com</strong> / <strong>Admin@123</strong></p>
    <div class="flex mt-4">
        <a class="btn primary" href="/registrations/create">📝 Đăng ký sự kiện</a>
        <a class="btn secondary" href="/registrations">📋 Xem danh sách</a>
        <a class="btn success" href="/login">🔑 Đăng nhập</a>
    </div>
</div>
