<?php
/** @var string $view */
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title> Mini Event Registration Portal</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<nav class="navbar">
    <a href="/" class="brand">🎪 <span>Event</span>Portal</a>
    <a href="/">Trang chủ</a>
    <a href="/registrations">Danh sách</a>
    <a href="/registrations/create">Đăng ký</a>
    <a href="/dashboard">Dashboard</a>

    <?php if (is_logged_in()): ?>
        <form method="post" action="/logout" class="inline-form">
            <button type="submit" class="link-button">Đăng xuất (<?= h($_SESSION['user_name'] ?? '') ?>)</button>
        </form>
    <?php else: ?>
        <a href="/login">Đăng nhập</a>
    <?php endif; ?>
</nav>

<main class="container">

    <?php if ($success = flash_get('success')): ?>
        <div class="alert success">✅ <?= h($success) ?></div>
    <?php endif; ?>

    <?php if ($error = flash_get('error')): ?>
        <div class="alert error">❌ <?= h($error) ?></div>
    <?php endif; ?>

    <?php if ($info = flash_get('info')): ?>
        <div class="alert info">ℹ️ <?= h($info) ?></div>
    <?php endif; ?>

    <?php require view_path($view); ?>

</main>
</body>
</html>
