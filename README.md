# Lab04 – Mini Event Registration Portal

> PHP Secure Forms, PRG, Anti-spam & Session Login Flow  
> Bài toán: **Cổng đăng ký sự kiện nhỏ (Mini Event Registration Portal)**

---

## 🎯 Mô tả bài toán

Một cổng web nhỏ cho phép người dùng đăng ký tham gia các sự kiện (Tech Conference, Design Summit, Startup Meetup, Workshop, Networking). Nhân viên quản trị đăng nhập để xem dashboard và thống kê.

---

## 🚀 Cách chạy project

### Yêu cầu môi trường
- PHP >= 8.1
- Composer

### Cài đặt

```bash
# 1. Clone hoặc giải nén project
cd mini-event-registration-portal

# 2. Cài dependencies
composer install
# hoặc nếu chưa có vendor:
composer dump-autoload

# 3. Đảm bảo storage/ có quyền ghi
chmod 775 storage/
chmod 664 storage/registrations.json

# 4. Chạy server
php -S localhost:8000 -t public

# 5. Mở trình duyệt
open http://localhost:8000
```

### Tài khoản demo
| Email | Password | Role |
|-------|----------|------|
| `admin@eventportal.com` | `Admin@123` | admin |

---

## 📁 Cấu trúc project

```
lab04-event-portal/
├── app/
│   ├── Controllers/
│   │   ├── HomeController.php          # GET /
│   │   ├── RegistrationController.php  # /registrations (index, create, store)
│   │   ├── AuthController.php          # /login, /logout
│   │   └── DashboardController.php     # /dashboard, /session-demo
│   ├── Core/
│   │   └── Router.php                  # Front Router (404/405 support)
│   └── Support/
│       └── helpers.php                 # h(), redirect(), flash_*, session helpers
├── public/
│   ├── index.php                       # Front Controller (entry point)
│   └── assets/
│       └── style.css
├── storage/
│   └── registrations.json             # Lưu dữ liệu đăng ký (không dùng DB)
├── views/
│   ├── layout.php                     # Layout wrapper
│   ├── home.php                       # Trang tổng quan
│   ├── dashboard.php                  # Dashboard (protected)
│   ├── registrations/
│   │   ├── index.php                  # Danh sách đăng ký
│   │   └── create.php                 # Form đăng ký
│   ├── auth/
│   │   └── login.php                  # Form login
│   └── errors/
│       ├── 404.php
│       └── 405.php
└── composer.json
```

---

## 📋 Route Map

| Method | URL | Controller@Action | Mô tả |
|--------|-----|-------------------|-------|
| GET | `/` | HomeController@index | Trang tổng quan |
| GET | `/registrations` | RegistrationController@index | Danh sách đăng ký + flash |
| GET | `/registrations/create` | RegistrationController@create | Form đăng ký |
| POST | `/registrations` | RegistrationController@store | Validate + anti-spam + lưu + redirect |
| GET | `/login` | AuthController@login | Form login |
| POST | `/login` | AuthController@handleLogin | Verify + regenerate + redirect |
| POST | `/logout` | AuthController@logout | Logout sạch + redirect |
| GET | `/dashboard` | DashboardController@index | Chỉ user đã login |
| GET | `/session-demo` | DashboardController@sessionDemo | Debug session JSON |
| ANY | `/*` | Router | 404 Not Found |
| WRONG | route tồn tại | Router | 405 Method Not Allowed |

---

## 🔒 Kỹ thuật bảo mật đã áp dụng

| Nhóm | Kỹ thuật |
|------|----------|
| Input safety | `$_POST` + `trim()`, không tin dữ liệu user |
| Escape output | Mọi output qua `h()` / `htmlspecialchars()` |
| Server-side validation | required, email format, phone pattern, length, in-list |
| Field errors + old input | Flash old/errors sau redirect |
| PRG | POST → redirect → GET (tránh submit trùng) |
| Flash message | `flash_set/flash_get` – hiện 1 lần sau redirect |
| Honeypot | Field `website` ẩn, bot điền vào thì bị chặn |
| Rate limit | Không cho submit thành công 2 lần trong 5 giây |
| Session cookie flags | HttpOnly, SameSite=Lax, Secure (theo môi trường) |
| Login | `session_regenerate_id(true)`, lưu user_id/role/login_at/last_activity_at |
| Dashboard protection | `require_login()` → redirect /login nếu chưa đăng nhập |
| Timeout | Idle timeout 15 phút, logout sạch khi hết hạn |
| Logout sạch | POST /logout: xóa `$_SESSION`, destroy, xóa cookie |
| 404/405 | Router phân biệt URL không tồn tại vs sai method |

---

## 🧪 Test cases (T01–T16)

Xem file báo cáo PDF để có ảnh chụp màn hình từng test case.

---

## 📝 Test nhanh bằng curl

```bash
# T01 - Gửi form đúng
curl -X POST http://localhost:8000/registrations \
  -d "full_name=Test+User&email=test@example.com&phone=0901234567&event_type=tech&note=Hello&website=" \
  -L

# T07 - Honeypot test (website có dữ liệu → bị chặn)
curl -X POST http://localhost:8000/registrations \
  -d "full_name=Bot&email=bot@example.com&phone=0901234567&event_type=tech&website=http://spam.com" \
  -L

# T16 - 404 test
curl -I http://localhost:8000/nonexistent-page

# T16 - 405 test (GET trên route chỉ có POST)
curl -X GET http://localhost:8000/registrations/nonexistent
```

---

## ⚠️ Đổi timeout ngắn để test T15

Trong `app/Support/helpers.php`, đổi dòng:
```php
$idleLimit = 15 * 60; // 15 phút
```
thành:
```php
$idleLimit = 60; // 60 giây để demo nhanh
```