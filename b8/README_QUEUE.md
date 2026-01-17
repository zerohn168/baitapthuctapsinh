# 🚀 Laravel Queue Email System - README

## 📌 Mô Tả

Hệ thống gửi email chào mừng người dùng asynchronously bằng **Laravel Queue** và **Database Driver**.

Khi user đăng ký, email chào mừng sẽ được **dispatch vào queue** thay vì gửi ngay. Queue worker sẽ xử lý gửi email sau đó.

### Ưu Điểm

✅ Không block request HTTP  
✅ Hỗ trợ Retry tự động (nếu gửi email thất bại)  
✅ Ghi log toàn bộ quá trình gửi  
✅ Dễ debug với database query  
✅ Hỗ trợ delayed execution

## 🎯 Yêu Cầu

-   PHP >= 8.1
-   Laravel 11.x
-   MySQL/MariaDB
-   SMTP Server (Mailtrap, Gmail, SendGrid, AWS SES, etc.)

## ⚡ Quick Start (5 Bước)

### 1️⃣ Chạy Migrations

```bash
php artisan migrate
```

Tạo bảng `jobs` và `email_logs`

### 2️⃣ Cấu Hình .env

```env
QUEUE_CONNECTION=database
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@app.local
MAIL_FROM_NAME="My App"
```

### 3️⃣ Chạy Queue Worker

```bash
php artisan queue:work
```

Worker sẽ poll database và xử lý job

### 4️⃣ Test Đăng Ký

Truy cập `http://localhost/register` và đăng ký tài khoản mới

### 5️⃣ Kiểm Tra Email Logs

```bash
php artisan email:logs
```

## 📁 Cấu Trúc File

```
app/
├── Jobs/SendWelcomeEmailJob.php          ← Main job class
├── Mail/WelcomeEmail.php                  ← Email template
├── Models/EmailLog.php                    ← Log model
├── Http/Controllers/Auth/RegisterController.php
├── Console/Commands/CheckEmailLogs.php   ← Check logs command
├── Events/WelcomeEmailSent.php
└── Listeners/UpdateEmailLogStatus.php

database/
├── migrations/...create_jobs_table.php    ← Queue storage
└── migrations/...create_email_logs_table.php ← Email tracking

resources/views/
├── auth/register.blade.php                ← Registration form
└── emails/welcome.blade.php               ← Email template

routes/
└── web.php (thêm routes /register)

config/
├── queue.php (QUEUE_CONNECTION=database)
└── mail.php (MAIL_MAILER=smtp)
```

## 🔄 Luồng Hoạt Động Chi Tiết

```
User điền form đăng ký
    ↓ POST /register
RegisterController::store()
    ├ Validate input
    ├ Tạo User
    └ Dispatch SendWelcomeEmailJob::dispatch($user)
        ↓ Lưu vào bảng jobs
Queue Worker (php artisan queue:work)
    ├ Poll bảng jobs mỗi 5s
    ├ Lấy job
    └ Gọi SendWelcomeEmailJob::handle()
        ├ Tạo EmailLog (status=pending)
        ├ Gửi email qua SMTP
        ├ Update EmailLog (status=sent)
        └ Log success

[Nếu lỗi]
    ├ Cập nhật EmailLog (error_message)
    ├ Retry: attempts < 3
    └ Failed: attempts >= 3 → status=failed
```

## 📊 Database Schema

### jobs (Queue Storage)

```sql
CREATE TABLE jobs (
    id BIGINT PRIMARY KEY,
    queue VARCHAR(255),
    payload LONGTEXT,
    attempts TINYINT UNSIGNED,
    reserved_at INT UNSIGNED,
    available_at INT UNSIGNED,
    created_at INT UNSIGNED
);
```

### email_logs (Email Tracking)

```sql
CREATE TABLE email_logs (
    id BIGINT PRIMARY KEY,
    user_id BIGINT UNSIGNED,
    recipient_email VARCHAR(255),
    subject VARCHAR(255),
    body LONGTEXT,
    status ENUM('pending', 'sent', 'failed'),
    error_message TEXT,
    queue_job_id VARCHAR(255),
    retry_count INT DEFAULT 0,
    sent_at TIMESTAMP NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);
```

## 🛠️ Artisan Commands

```bash
# Queue Worker
php artisan queue:work                 # Chạy worker (blocking)
php artisan queue:work --once          # Process 1 job rồi thoát
php artisan queue:work --timeout=300   # Timeout 5 phút

# Email Logs (Custom)
php artisan email:logs                 # Tất cả logs
php artisan email:logs --status=sent   # Chỉ sent logs
php artisan email:logs --status=failed # Chỉ failed logs

# Queue Management
php artisan queue:flush                # Xóa toàn bộ jobs
php artisan queue:failed               # Xem failed jobs
php artisan queue:retry all            # Retry tất cả failed jobs
php artisan queue:failed:flush         # Xóa tất cả failed jobs
```

## 📋 Job Configuration

### SendWelcomeEmailJob.php

```php
public int $tries = 3;          // Retry tối đa 3 lần (4 lần tổng)
public int $timeout = 300;      // Timeout 5 phút
public int $backoff = 60;       // Chờ 60s trước mỗi retry
```

## 🔧 Cấu Hình SMTP Providers

### Mailtrap (Testing)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
```

### Gmail

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
```

### SendGrid

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=SG.xxxxxxxxxxxxx
MAIL_ENCRYPTION=tls
```

### AWS SES

```env
MAIL_MAILER=smtp
MAIL_HOST=email-smtp.us-east-1.amazonaws.com
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
```

## 🐛 Troubleshooting

### Email Không Gửi Được

```bash
# 1. Kiểm tra queue worker
ps aux | grep "queue:work"  # Linux/Mac
tasklist | find "php"      # Windows

# 2. Kiểm tra bảng jobs
SELECT COUNT(*) FROM jobs;

# 3. Kiểm tra SMTP config
php artisan tinker
>>> Mail::raw('Test', function($message) { $message->to('test@example.com'); });

# 4. Xem logs
tail -f storage/logs/laravel.log

# 5. Kiểm tra email_logs
SELECT * FROM email_logs ORDER BY created_at DESC;
```

### Job Stuck (Tidak Diproses)

```bash
# Kiểm tra reserved_at
SELECT * FROM jobs WHERE reserved_at IS NOT NULL;

# Flush queue nếu cần
php artisan queue:flush

# Restart worker
php artisan queue:work --once
```

### SMTP Authentication Error

```
Expected response code 250 but got code "535"

Giải pháp:
- Check MAIL_USERNAME, MAIL_PASSWORD đúng
- Check MAIL_ENCRYPTION (tls/ssl)
- Check MAIL_PORT phù hợp với encryption
- Test SMTP credentials với tool khác
```

## 📚 Tài Liệu Chi Tiết

Đọc thêm:

-   **QUEUE_GUIDE.md** - Hướng dẫn sử dụng chi tiết
-   **API_REFERENCE.md** - Tài liệu API đầy đủ
-   **PROJECT_STRUCTURE.md** - Chi tiết cấu trúc project
-   **USAGE_EXAMPLES.php** - 10 ví dụ sử dụng

## 🎓 Học Tập

### Các Khái Niệm Quan Trọng

1. **Asynchronous Processing**: Job không block HTTP request
2. **Queue Driver**: Database driver lưu job vào table `jobs`
3. **Job Payload**: Dữ liệu job được serialize thành JSON
4. **Worker Process**: Lấy job từ queue và xử lý
5. **Retry Logic**: Tự động retry nếu exception
6. **Email Logging**: Ghi log toàn bộ quá trình

### Best Practices

✅ Luôn serialize IDs thay vì toàn bộ object  
✅ Có proper error handling trong Job::handle()  
✅ Set timeout và retry phù hợp  
✅ Ghi log detailed cho debugging  
✅ Cleanup old logs định kỳ  
✅ Monitor queue size và worker health  
✅ Sử dụng Redis cho high-volume production

## 🚀 Production Deployment

### Chạy Queue Worker như Service

#### Systemd (Linux)

```ini
[Unit]
Description=Laravel Queue Worker
After=network.target

[Service]
Type=simple
ExecStart=/usr/bin/php /var/www/app/artisan queue:work --queue=default
Restart=always
RestartSec=10

[Install]
WantedBy=multi-user.target
```

#### Supervisor

```ini
[program:laravel-queue-work]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/app/artisan queue:work
autostart=true
autorestart=true
numprocs=4
redirect_stderr=true
stdout_logfile=/var/log/laravel-queue-work.log
```

### Monitoring

```bash
# Check queue size
SELECT COUNT(*) FROM jobs;

# Check failed jobs
SELECT COUNT(*) FROM email_logs WHERE status='failed';

# Monitor with Horizon (optional)
php artisan horizon
```

## 📈 Performance Tips

1. **Multiple Workers**: Chạy multiple queue worker processes
2. **Redis Driver**: Sử dụng Redis thay vì Database cho high-volume
3. **Batch Processing**: Dispatch multiple jobs một lúc
4. **Database Indexing**: Index bảng jobs (queue, available_at)
5. **Log Cleanup**: Delete old logs định kỳ để tiết kiệm disk

## 📞 Support & Issues

Nếu gặp vấn đề:

1. Đọc **QUEUE_GUIDE.md** (Troubleshooting section)
2. Kiểm tra logs: `tail -f storage/logs/laravel.log`
3. Chạy migrations: `php artisan migrate`
4. Verify SMTP credentials
5. Restart queue worker

## 📄 License

MIT License - Tự do sử dụng, sửa, phân phối

---

**Happy Coding! 🎉**

Bất kỳ câu hỏi nào, hãy tham khảo tài liệu hoặc file USAGE_EXAMPLES.php
