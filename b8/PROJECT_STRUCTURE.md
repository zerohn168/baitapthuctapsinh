# 📦 Cấu Trúc Project - Laravel Queue Email System

## 📁 Thư mục và File Tạo Mới

```
project_root/
├── app/
│   ├── Console/
│   │   └── Commands/
│   │       └── CheckEmailLogs.php ✨ [NEW]
│   │
│   ├── Events/
│   │   └── WelcomeEmailSent.php ✨ [NEW]
│   │
│   ├── Http/
│   │   └── Controllers/
│   │       └── Auth/
│   │           └── RegisterController.php ✨ [UPDATED]
│   │
│   ├── Jobs/
│   │   └── SendWelcomeEmailJob.php ✨ [NEW]
│   │
│   ├── Listeners/
│   │   └── UpdateEmailLogStatus.php ✨ [NEW]
│   │
│   ├── Mail/
│   │   └── WelcomeEmail.php ✨ [NEW]
│   │
│   └── Models/
│       ├── User.php ✨ [UPDATED]
│       └── EmailLog.php ✨ [NEW]
│
├── config/
│   ├── queue.php ✓ (đã có QUEUE_CONNECTION=database)
│   └── mail.php ✨ [UPDATED]
│
├── database/
│   └── migrations/
│       ├── 0001_01_01_000003_create_jobs_table.php ✨ [NEW]
│       └── 0001_01_01_000004_create_email_logs_table.php ✨ [NEW]
│
├── resources/
│   └── views/
│       ├── auth/
│       │   └── register.blade.php ✨ [NEW]
│       └── emails/
│           └── welcome.blade.php ✨ [NEW]
│
├── routes/
│   └── web.php ✨ [UPDATED]
│
├── storage/
│   └── logs/
│       └── laravel.log (error logs)
│
├── .env ✨ [MANUAL CONFIG REQUIRED]
├── QUEUE_GUIDE.md ✨ [NEW] - Hướng dẫn chi tiết
├── API_REFERENCE.md ✨ [NEW] - Tài liệu API
├── USAGE_EXAMPLES.php ✨ [NEW] - Ví dụ sử dụng
└── .env.example.queue ✨ [NEW] - Template cấu hình
```

## 🔧 File Cần Cấu Hình Thủ Công

### 1. `.env` - Environment Variables

```env
# Database Queue
QUEUE_CONNECTION=database

# SMTP Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io           # THAY ĐỔI: SMTP server của bạn
MAIL_PORT=465                         # THAY ĐỔI: Port (thường 465 hoặc 587)
MAIL_USERNAME=your-username           # THAY ĐỔI: Username SMTP
MAIL_PASSWORD=your-password           # THAY ĐỔI: Password SMTP
MAIL_ENCRYPTION=tls                   # hoặc ssl (tùy SMTP server)
MAIL_FROM_ADDRESS=noreply@app.local   # THAY ĐỔI: Email sender
MAIL_FROM_NAME="Ứng Dụng Laravel"      # THAY ĐỔI: Tên ứng dụng
```

## 📋 Danh Sách File Tạo Mới (9 file)

| No. | File                                                 | Type         | Mô Tả                      |
| --- | ---------------------------------------------------- | ------------ | -------------------------- |
| 1   | `app/Jobs/SendWelcomeEmailJob.php`                   | PHP Class    | Job xử lý gửi email        |
| 2   | `app/Mail/WelcomeEmail.php`                          | PHP Mailable | Email template class       |
| 3   | `app/Models/EmailLog.php`                            | PHP Model    | Model ghi log email        |
| 4   | `app/Console/Commands/CheckEmailLogs.php`            | PHP Command  | Artisan command check logs |
| 5   | `app/Events/WelcomeEmailSent.php`                    | PHP Event    | Event gửi email            |
| 6   | `app/Listeners/UpdateEmailLogStatus.php`             | PHP Listener | Listener event             |
| 7   | `database/migrations/...create_jobs_table.php`       | Migration    | Bảng jobs                  |
| 8   | `database/migrations/...create_email_logs_table.php` | Migration    | Bảng email_logs            |
| 9   | `resources/views/auth/register.blade.php`            | Blade View   | Form đăng ký               |
| 10  | `resources/views/emails/welcome.blade.php`           | Blade View   | Email template             |

## 📝 File Cập Nhật (3 file)

| File                                               | Thay Đổi                               |
| -------------------------------------------------- | -------------------------------------- |
| `app/Models/User.php`                              | Thêm relationship hasMany('emailLogs') |
| `app/Http/Controllers/Auth/RegisterController.php` | Dispatch SendWelcomeEmailJob           |
| `config/mail.php`                                  | Sử dụng SMTP thay vì log               |
| `routes/web.php`                                   | Thêm routes register                   |

## 📚 File Tài Liệu (3 file)

| File                 | Nội Dung                                                      |
| -------------------- | ------------------------------------------------------------- |
| `QUEUE_GUIDE.md`     | Hướng dẫn sử dụng chi tiết (setup, commands, troubleshooting) |
| `API_REFERENCE.md`   | Tài liệu API đầy đủ (classes, methods, queries)               |
| `USAGE_EXAMPLES.php` | 10 ví dụ sử dụng thực tế                                      |

## 🚀 Các Bước Triển Khai

### Step 1: Chạy Migrations

```bash
php artisan migrate
```

Tạo 2 bảng: `jobs` và `email_logs`

### Step 2: Cấu Hình .env

Sửa file `.env` với SMTP credentials

### Step 3: Chạy Queue Worker

```bash
php artisan queue:work
```

### Step 4: Test Đăng Ký User

1. Truy cập: `http://localhost/register`
2. Điền form và submit
3. Job được dispatch vào queue
4. Queue worker tự động xử lý
5. Email log được tạo/cập nhật

### Step 5: Kiểm Tra Email Logs

```bash
php artisan email:logs
```

## 🔗 Luồng Tương Tác Giữa Các File

```
routes/web.php
    ↓
app/Http/Controllers/Auth/RegisterController.php (create form, handle registration)
    ├── Tạo User model
    └── Dispatch SendWelcomeEmailJob (Job được lưu vào bảng jobs)

[User nhấn submit form]
    ↓
routes/web.php → POST /register
    ↓
RegisterController::store()
    ├── User::create() → Lưu vào users table
    ├── SendWelcomeEmailJob::dispatch($user) → Thêm job vào jobs table
    ├── EmailLog::create() [trong Job::handle()] → Tạo pending log
    └── return redirect /home

[Queue Worker chạy: php artisan queue:work]
    ↓
Polling jobs table mỗi 5 giây
    ↓
Tìm job (SendWelcomeEmailJob)
    ├── Deserialize job
    └── Gọi Job::handle()

Job::handle() [app/Jobs/SendWelcomeEmailJob.php]
    ├── Tạo EmailLog record (status=pending)
    ├── Mail::to()->send(WelcomeEmail) [app/Mail/WelcomeEmail.php]
    │   ├── Gọi view: resources/views/emails/welcome.blade.php
    │   └── Gửi via SMTP (config/mail.php)
    ├── Update EmailLog (status=sent)
    └── Log success

[Nếu Exception]
    ├── Cập nhật EmailLog (error_message, retry_count)
    ├── Nếu attempts < tries: Retry (delay 60s)
    └── Nếu attempts >= tries: Mark failed, gọi Job::failed()

Job::failed() [khi retry >= tries]
    ├── Log critical error
    └── Update EmailLog (status=failed)

[Kiểm tra logs]
    ↓
php artisan email:logs [app/Console/Commands/CheckEmailLogs.php]
    ↓
Query EmailLog model [app/Models/EmailLog.php]
    └── Hiển thị bảng results
```

## 📊 Bảng Dữ Liệu

### Table: jobs (Queue Storage)

```sql
id | queue  | payload | attempts | reserved_at | available_at | created_at
---|--------|---------|----------|-------------|--------------|----------
```

### Table: email_logs (Email Tracking)

```sql
id | user_id | recipient_email | subject | body | status | error_message | retry_count | sent_at | created_at | updated_at
---|---------|-----------------|---------|------|--------|---------------|------------|---------|------------|----------
```

### Table: users

```sql
id | name | email | password | created_at | updated_at
---|------|-------|----------|------------|----------
```

## 🎯 Quick Reference

```bash
# Cài đặt
php artisan migrate

# Chạy queue worker
php artisan queue:work

# Kiểm tra email logs
php artisan email:logs --status=sent

# Clear queue
php artisan queue:flush

# View failed jobs
php artisan queue:failed

# Cleanup old logs (custom)
# php artisan email:cleanup --days=90
```

## ✅ Validation Checklist

-   [ ] Migrations chạy thành công
-   [ ] .env cấu hình đúng
-   [ ] Queue worker đang chạy
-   [ ] Form đăng ký hoạt động
-   [ ] Job được dispatch vào queue
-   [ ] Email được gửi thành công
-   [ ] Email logs được tạo
-   [ ] `php artisan email:logs` hoạt động

## 🔐 Security Notes

1. **Sensitive Data:** Password, token không được lưu trong job payload
2. **User Serialization:** Job chỉ lưu user_id, không lưu password
3. **Email Logs:** Bảng email_logs có user_id FK constraint
4. **SMTP Credentials:** Luôn dùng environment variables, không hardcode
5. **Validation:** Form validation ngặt trong RegisterController

## 📞 Support Files

-   **QUEUE_GUIDE.md** - Đọc khi có vấn đề setup hoặc troubleshooting
-   **API_REFERENCE.md** - Tham khảo khi cần biết chi tiết API
-   **USAGE_EXAMPLES.php** - Xem ví dụ khi muốn extend functionality
