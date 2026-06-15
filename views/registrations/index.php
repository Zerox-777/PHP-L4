<!-- views/registrations/index.php -->
<div class="flex-between" style="margin-bottom:24px">
    <div>
        <h1>📋 Danh sách đăng ký sự kiện</h1>
        <p>Tổng cộng <strong><?= count($items) ?></strong> đăng ký. Refresh trang này không tạo thêm record (PRG đã hoạt động đúng).</p>
    </div>
    <a class="btn primary" href="/registrations/create">+ Đăng ký mới</a>
</div>

<?php if (empty($items)): ?>
    <div class="card text-center">
        <p style="font-size:48px;margin-bottom:8px">📭</p>
        <h2>Chưa có đăng ký nào</h2>
        <p>Hãy là người đầu tiên đăng ký tham gia sự kiện!</p>
        <a class="btn primary" href="/registrations/create">Đăng ký ngay</a>
    </div>
<?php else: ?>
    <div class="card">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Điện thoại</th>
                        <th>Loại sự kiện</th>
                        <th>Ghi chú</th>
                        <th>Thời gian</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_reverse($items) as $item): ?>
                        <tr>
                            <td><code><?= h($item['id']) ?></code></td>
                            <td><strong><?= h($item['full_name']) ?></strong></td>
                            <td><?= h($item['email']) ?></td>
                            <td><?= h($item['phone']) ?></td>
                            <td>
                                <span class="badge <?= h($item['event_type']) ?>">
                                    <?php
                                        $labels = [
                                            'tech'       => '💻 Tech',
                                            'design'     => '🎨 Design',
                                            'startup'    => '🚀 Startup',
                                            'workshop'   => '🛠️ Workshop',
                                            'networking' => '🤝 Networking',
                                        ];
                                        echo h($labels[$item['event_type']] ?? $item['event_type']);
                                    ?>
                                </span>
                            </td>
                            <td class="text-muted"><?= h($item['note'] ?: '—') ?></td>
                            <td class="text-muted" style="white-space:nowrap"><?= h($item['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
