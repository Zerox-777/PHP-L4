<?php
// app/Controllers/RegistrationController.php
namespace App\Controllers;

class RegistrationController
{
    /**
     * Danh sách loại sự kiện hợp lệ (in-list validation)
     */
    private array $allowedEventTypes = ['tech', 'design', 'startup', 'workshop', 'networking'];

    // ─── GET /registrations ───────────────────────────────────────────────────

    public function index(): void
    {
        view('registrations/index', [
            'view'  => 'registrations/index',
            'items' => $this->loadRegistrations(),
        ]);
    }

    // ─── GET /registrations/create ────────────────────────────────────────────

    public function create(): void
    {
        $old    = flash_get('old', []);
        $errors = flash_get('errors', []);

        view('registrations/create', [
            'view'              => 'registrations/create',
            'old'               => $old,
            'errors'            => $errors,
            'allowedEventTypes' => $this->allowedEventTypes,
        ]);
    }

    // ─── POST /registrations ──────────────────────────────────────────────────

    public function store(): void
    {
        // 1. Đọc input an toàn từ $_POST, trim dữ liệu
        $data = [
            'full_name'  => trim($_POST['full_name']  ?? ''),
            'email'      => trim($_POST['email']      ?? ''),
            'phone'      => trim($_POST['phone']      ?? ''),
            'event_type' => trim($_POST['event_type'] ?? ''),
            'note'       => trim($_POST['note']       ?? ''),
            'website'    => trim($_POST['website']    ?? ''), // honeypot field
        ];

        // 2. Validate (bao gồm anti-spam)
        $errors = $this->validate($data);

        // 3. Nếu có lỗi → flash errors + old input → redirect về form (PRG)
        if (!empty($errors)) {
            flash_set('errors', $errors);
            flash_set('old', [
                'full_name'  => $data['full_name'],
                'email'      => $data['email'],
                'phone'      => $data['phone'],
                'event_type' => $data['event_type'],
                'note'       => $data['note'],
            ]);
            redirect('/registrations/create');
        }

        // 4. Lưu vào JSON
        $this->saveRegistration($data);

        // 5. Ghi timestamp để rate limit
        $_SESSION['last_registration_submit_at'] = time();

        // 6. Flash success → redirect về danh sách (PRG pattern)
        flash_set('success', 'Đăng ký sự kiện thành công! PRG đã redirect về trang danh sách.');
        redirect('/registrations');
    }

    // ─── Validation ───────────────────────────────────────────────────────────

    private function validate(array $data): array
    {
        $errors = [];

        // --- Anti-spam: Honeypot ---
        if ($data['website'] !== '') {
            $errors['_global'] = 'Yêu cầu bị từ chối do phát hiện hành vi giống bot.';
            return $errors; // dừng sớm, không validate tiếp
        }

        // --- Anti-spam: Rate limit (5 giây) ---
        $lastSubmit = $_SESSION['last_registration_submit_at'] ?? 0;
        if ($lastSubmit && (time() - $lastSubmit) < 5) {
            $errors['_global'] = 'Bạn gửi quá nhanh. Vui lòng thử lại sau vài giây.';
            return $errors;
        }

        // --- Required + Length: full_name ---
        if ($data['full_name'] === '') {
            $errors['full_name'] = 'Vui lòng nhập họ tên.';
        } elseif (mb_strlen($data['full_name']) < 2) {
            $errors['full_name'] = 'Họ tên phải có ít nhất 2 ký tự.';
        } elseif (mb_strlen($data['full_name']) > 100) {
            $errors['full_name'] = 'Họ tên không được vượt quá 100 ký tự.';
        }

        // --- Required + Email format ---
        if ($data['email'] === '') {
            $errors['email'] = 'Vui lòng nhập địa chỉ email.';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không đúng định dạng (ví dụ: name@example.com).';
        }

        // --- Required + Phone pattern ---
        if ($data['phone'] === '') {
            $errors['phone'] = 'Vui lòng nhập số điện thoại.';
        } elseif (!preg_match('/^[0-9+\-\s]{9,15}$/', $data['phone'])) {
            $errors['phone'] = 'Số điện thoại chỉ gồm chữ số, +, - hoặc khoảng trắng, dài 9–15 ký tự.';
        }

        // --- Required + In-list: event_type ---
        if ($data['event_type'] === '') {
            $errors['event_type'] = 'Vui lòng chọn loại sự kiện.';
        } elseif (!in_array($data['event_type'], $this->allowedEventTypes, true)) {
            $errors['event_type'] = 'Loại sự kiện không hợp lệ.';
        }

        // --- Optional + Length: note ---
        if ($data['note'] !== '' && mb_strlen($data['note']) > 500) {
            $errors['note'] = 'Ghi chú không được vượt quá 500 ký tự.';
        }

        return $errors;
    }

    // ─── JSON Storage ─────────────────────────────────────────────────────────

    private function storageFile(): string
    {
        return __DIR__ . '/../../storage/registrations.json';
    }

    private function loadRegistrations(): array
    {
        $json = file_get_contents($this->storageFile());
        return json_decode($json, true) ?: [];
    }

    private function saveRegistration(array $data): void
    {
        $items  = $this->loadRegistrations();
        $items[] = [
            'id'         => 'EVT' . str_pad((string)(count($items) + 1), 4, '0', STR_PAD_LEFT),
            'full_name'  => $data['full_name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'],
            'event_type' => $data['event_type'],
            'note'       => $data['note'],
            'created_at' => date('Y-m-d H:i:s'),
        ];

        file_put_contents(
            $this->storageFile(),
            json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}
