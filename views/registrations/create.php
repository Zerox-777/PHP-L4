<!-- views/registrations/create.php -->
<div class="flex-between" style="margin-bottom:24px">
    <div>
        <h1>📝 Đăng ký tham gia sự kiện</h1>
        <p>Điền đầy đủ thông tin để đăng ký. Form submit đến <code>POST /registrations</code>.</p>
    </div>
    <a class="btn secondary" href="/registrations">← Quay lại</a>
</div>

<?php if (!empty($errors['_global'])): ?>
    <div class="alert error">🚫 <?= h($errors['_global']) ?></div>
<?php endif; ?>

<form method="post" action="/registrations" class="card">

    <div class="grid-2">
        <!-- Họ tên -->
        <div class="form-group">
            <label for="full_name">Họ và tên <span style="color:var(--danger)">*</span></label>
            <input
                type="text"
                id="full_name"
                name="full_name"
                value="<?= h($old['full_name'] ?? '') ?>"
                placeholder="Ví dụ: Nguyễn Văn A"
                class="<?= !empty($errors['full_name']) ? 'is-invalid' : '' ?>"
                autocomplete="name"
            >
            <?php if (!empty($errors['full_name'])): ?>
                <div class="error-text">⚠️ <?= h($errors['full_name']) ?></div>
            <?php endif; ?>
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email">Địa chỉ Email <span style="color:var(--danger)">*</span></label>
            <input
                type="text"
                id="email"
                name="email"
                value="<?= h($old['email'] ?? '') ?>"
                placeholder="Ví dụ: name@example.com"
                class="<?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
                autocomplete="email"
            >
            <?php if (!empty($errors['email'])): ?>
                <div class="error-text">⚠️ <?= h($errors['email']) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid-2">
        <!-- Số điện thoại -->
        <div class="form-group">
            <label for="phone">Số điện thoại <span style="color:var(--danger)">*</span></label>
            <input
                type="text"
                id="phone"
                name="phone"
                value="<?= h($old['phone'] ?? '') ?>"
                placeholder="Ví dụ: 0901234567"
                class="<?= !empty($errors['phone']) ? 'is-invalid' : '' ?>"
                autocomplete="tel"
            >
            <?php if (!empty($errors['phone'])): ?>
                <div class="error-text">⚠️ <?= h($errors['phone']) ?></div>
            <?php endif; ?>
        </div>

        <!-- Loại sự kiện -->
        <div class="form-group">
            <label for="event_type">Loại sự kiện <span style="color:var(--danger)">*</span></label>
            <select
                id="event_type"
                name="event_type"
                class="<?= !empty($errors['event_type']) ? 'is-invalid' : '' ?>"
            >
                <option value="">-- Chọn loại sự kiện --</option>
                <option value="tech"        <?= (($old['event_type'] ?? '') === 'tech')        ? 'selected' : '' ?>>💻 Tech Conference</option>
                <option value="design"      <?= (($old['event_type'] ?? '') === 'design')      ? 'selected' : '' ?>>🎨 Design Summit</option>
                <option value="startup"     <?= (($old['event_type'] ?? '') === 'startup')     ? 'selected' : '' ?>>🚀 Startup Meetup</option>
                <option value="workshop"    <?= (($old['event_type'] ?? '') === 'workshop')    ? 'selected' : '' ?>>🛠️ Workshop thực hành</option>
                <option value="networking"  <?= (($old['event_type'] ?? '') === 'networking')  ? 'selected' : '' ?>>🤝 Networking Event</option>
            </select>
            <?php if (!empty($errors['event_type'])): ?>
                <div class="error-text">⚠️ <?= h($errors['event_type']) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Ghi chú -->
    <div class="form-group">
        <label for="note">Ghi chú / Câu hỏi thêm <span class="text-muted">(tùy chọn, tối đa 500 ký tự)</span></label>
        <textarea
            id="note"
            name="note"
            placeholder="Bạn có câu hỏi hoặc yêu cầu đặc biệt gì không?"
            class="<?= !empty($errors['note']) ? 'is-invalid' : '' ?>"
        ><?= h($old['note'] ?? '') ?></textarea>
        <?php if (!empty($errors['note'])): ?>
            <div class="error-text">⚠️ <?= h($errors['note']) ?></div>
        <?php endif; ?>
    </div>

    <!-- ⚠️ HONEYPOT FIELD – ẩn hoàn toàn, user thật không nhìn thấy và không nhập -->
    <!-- Bot thường tự điền tất cả field → bị chặn nếu field này có dữ liệu -->
    <div class="honeypot" aria-hidden="true">
        <label for="website">Website (để trống)</label>
        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
    </div>

    <hr>

    <div class="flex">
        <button class="btn primary" type="submit">🎟️ Gửi đăng ký</button>
        <a class="btn secondary" href="/registrations">Hủy</a>
        <span class="text-muted">Các trường có dấu <span style="color:var(--danger)">*</span> là bắt buộc</span>
    </div>

</form>

<div class="card" style="background:#fafafa">
    <h3>ℹ️ Lưu ý kỹ thuật</h3>
    <p class="mb-0">Form này áp dụng: server-side validation (required, email format, phone pattern, length, in-list), PRG sau POST thành công, honeypot field chống bot, và rate limit 5 giây chống spam liên tục.</p>
</div>
