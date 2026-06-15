<!-- views/auth/login.php -->
<div style="max-width:460px;margin:0 auto">
    <div style="text-align:center;margin-bottom:28px">
        <span style="font-size:56px">🔑</span>
        <h1 style="margin-top:8px">Đăng nhập hệ thống</h1>
        <p>Tài khoản demo: <strong>admin@eventportal.com</strong> / <strong>Admin@123</strong></p>
    </div>

    <form method="post" action="/login" class="card">

        <!-- Email -->
        <div class="form-group">
            <label for="email">Địa chỉ Email</label>
            <input
                type="text"
                id="email"
                name="email"
                value="<?= h($old['email'] ?? '') ?>"
                placeholder="admin@eventportal.com"
                class="<?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
                autocomplete="email"
                autofocus
            >
            <?php if (!empty($errors['email'])): ?>
                <div class="error-text">⚠️ <?= h($errors['email']) ?></div>
            <?php endif; ?>
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password">Mật khẩu</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="••••••••"
                class="<?= !empty($errors['password']) ? 'is-invalid' : '' ?>"
                autocomplete="current-password"
            >
            <?php if (!empty($errors['password'])): ?>
                <div class="error-text">⚠️ <?= h($errors['password']) ?></div>
            <?php endif; ?>
        </div>

        <!-- Remember Me – chỉ để thảo luận rủi ro, không lưu password -->
        <div class="checkbox-group" style="margin-bottom:8px">
            <input type="checkbox" id="remember_me" name="remember_me" value="1">
            <label for="remember_me">Ghi nhớ đăng nhập</label>
        </div>
        <p class="text-muted" style="margin-bottom:18px;font-size:13px">
            ⚠️ <strong>Portal chỉ giới thiệu rủi ro.</strong> Tuyệt đối không lưu password trong cookie.
            Muốn làm đúng: cần token ngẫu nhiên, lưu hash token ở server, có cơ chế thu hồi.
        </p>

        <hr style="margin-bottom:18px">

        <button class="btn primary" type="submit" style="width:100%">🔑 Đăng nhập</button>

        <p class="text-muted text-center mt-4">
            <a href="/">← Về trang chủ</a>
        </p>
    </form>

    <div class="card" style="background:#fafafa;font-size:13px">
        <h3>🔒 Kỹ thuật bảo mật đang áp dụng</h3>
        <ul style="padding-left:20px;color:var(--muted);line-height:2">
            <li>Session cookie: HttpOnly, SameSite=Lax, Secure (khi HTTPS)</li>
            <li><code>session_regenerate_id(true)</code> sau login thành công</li>
            <li>Lưu login_at, last_activity_at, user_agent vào session</li>
            <li>Idle timeout 15 phút (demo: 60 giây để test)</li>
            <li>POST /logout → logout sạch (xóa data + destroy + cookie)</li>
        </ul>
    </div>
</div>
