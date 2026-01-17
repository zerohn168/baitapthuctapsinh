# Hướng Dẫn Sử Dụng Laravel Queue - Gửi Email Chào Mừng

## 📋 Tổng Quan Luồng Hoạt Động

```
┌─────────────────┐
│  User Register  │
│   (Form)        │
└────────┬────────┘
         │
         ↓
┌─────────────────────────┐
│ RegisterController      │
│ - Validate input        │
│ - Create user           │
│ - Dispatch Job (Queue)  │
└────────┬────────────────┘
         │
         ↓
┌──────────────────────────────────────┐
│ SendWelcomeEmailJob                  │
│ (Được lưu vào table 'jobs')          │
│ Cấu hình:                            │
│ - tries = 3 (retry tối đa 3 lần)     │
│ - timeout = 300 (5 phút)             │
│ - backoff = 60 (delay 60s giữa retry)│
└────────┬─────────────────────────────┘
         │
         ↓
┌──────────────────────────────────────┐
│ php artisan queue:work               │
│ (Worker xử lý job từ queue)          │
└────────┬─────────────────────────────┘
         │
         ├─── Success ──→ Update email_logs (sent)
         │
         ├─── Fail (Retry < 3) ──→ Update email_logs + Retry
         │
         └─── Fail (Retry >= 3) ──→ Update email_logs (failed)
```

## 🚀 Hướng Dẫn Cài Đặt và Sử Dụng

### 1. **Chạy Migrations**

```bash
php artisan migrate
```

Lệnh này sẽ tạo 2 bảng:

-   `jobs` - Lưu trữ các job trong queue
-   `email_logs` - Ghi log toàn bộ quá trình gửi email

### 2. **Cấu Hình Environment (.env)**

Thêm/cập nhật các biến sau vào file `.env`:

```env
# Queue Configuration
QUEUE_CONNECTION=database

# Mail Configuration (SMTP)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io          # Hoặc SMTP server của bạn
MAIL_PORT=465
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@app.local
MAIL_FROM_NAME="Ứng Dụng Laravel"
```

**Một số SMTP Services phổ biến:**

-   Mailtrap: https://mailtrap.io (Testing)
-   Gmail: smtp.gmail.com (Port: 587, Encryption: TLS)
-   SendGrid: smtp.sendgrid.net
-   AWS SES: email-smtp.{region}.amazonaws.com

### 3. **Chạy Queue Worker**

Mở terminal/command prompt và chạy:

```bash
php artisan queue:work
```

**Tùy chọn bổ sung:**

```bash
# Chạy với specific queue
php artisan queue:work --queue=default

# Chạy và dừng lại khi không có job
php artisan queue:work --once

# Chạy với maximum attempts
php artisan queue:work --max-attempts=3

# Chạy với timeout
php artisan queue:work --timeout=300
```

## 📁 Cấu Trúc File Tạo Mới

### **1. Migrations**

#### `database/migrations/0001_01_01_000003_create_jobs_table.php`

-   Tạo bảng `jobs` để lưu trữ các job trong queue
-   Columns: id, queue, payload, attempts, reserved_at, available_at, created_at

#### `database/migrations/0001_01_01_000004_create_email_logs_table.php`

-   Tạo bảng `email_logs` để ghi log gửi email
-   Columns: id, user_id, recipient_email, subject, body, status, error_message, queue_job_id, retry_count, sent_at, timestamps

### **2. Models**

#### `app/Models/EmailLog.php`

-   Model để quản lý email logs
-   Relationships: BelongsTo User
-   Scopes: failed(), sent(), pending()

### **3. Jobs**

#### `app/Jobs/SendWelcomeEmailJob.php`

-   **Implements:** `ShouldQueue` interface
-   **Cấu hình:**
    -   `tries = 3`: Thử gửi tối đa 3 lần
    -   `timeout = 300`: Timeout 5 phút
    -   `backoff = 60`: Chờ 60 giây trước mỗi retry
-   **Methods:**
    -   `handle()`: Xử lý job chính - gửi email và ghi log
    -   `failed()`: Gọi khi job thất bại hoàn toàn (vượt quá tries)

### **4. Mailable**

#### `app/Mail/WelcomeEmail.php`

-   Class gửi email chào mừng
-   Sử dụng view: `emails.welcome`
-   Properties: User $user (serializable)

### **5. Controllers**

#### `app/Http/Controllers/Auth/RegisterController.php`

-   `create()`: Hiển thị form đăng ký
-   `store()`: Xử lý đăng ký
    -   Validate input
    -   Tạo user mới
    -   **Dispatch job vào queue:** `SendWelcomeEmailJob::dispatch($user)`
    -   Login user
    -   Redirect home

### **6. Views**

#### `resources/views/auth/register.blade.php`

-   Form đăng ký responsive
-   Validation error display

#### `resources/views/emails/welcome.blade.php`

-   Email template chào mừng
-   Sử dụng Laravel Mail Component

### **7. Routes**

#### `routes/web.php`

-   `GET /register` → RegisterController@create
-   `POST /register` → RegisterController@store
-   `GET /home` → home view
-   `GET /` → welcome view

### **8. Commands**

#### `app/Console/Commands/CheckEmailLogs.php`

-   Command: `php artisan email:logs`
-   Xem trạng thái email logs
-   Options: `--status=all|sent|failed|pending`
-   Hiển thị bảng thống kê

## 🔄 Chi Tiết Luồng Xử Lý

### **1. Khi User Đăng Ký**

```php
// RegisterController@store
$user = User::create([...]);
SendWelcomeEmailJob::dispatch($user);  // ← Job được thêm vào queue
```

### **2. Job được Lưu vào Database**

```sql
-- Table 'jobs'
INSERT INTO jobs (queue, payload, attempts, available_at, created_at)
VALUES ('default', '...json_payload...', 0, 1705083600, 1705083600);
```

### **3. Queue Worker Lấy Job**

```bash
$ php artisan queue:work
# Worker poll database, lấy job từ bảng 'jobs'
# Deserialize job
# Gọi SendWelcomeEmailJob::handle()
```

### **4. Job Handle - Gửi Email**

```php
// SendWelcomeEmailJob@handle
try {
    // 1. Tạo email_log record với status='pending'
    $emailLog = EmailLog::create([...]);

    // 2. Gửi email thực tế
    Mail::to($this->user->email)->send(new WelcomeEmail($this->user));

    // 3. Cập nhật email_log: status='sent', sent_at=now()
    $emailLog->update(['status' => 'sent', 'sent_at' => now()]);

    // 4. Log thành công
    Log::info('Email gửi thành công...', [...]);
} catch (Exception $e) {
    // Cập nhật error_message, retry_count
    // Nếu attempts >= tries: status = 'failed'
    // Re-throw exception để Laravel retry
    throw $e;
}
```

### **5. Khi Job Failed**

```php
// SendWelcomeEmailJob@failed
// Gọi khi vượt quá số lần retry
// Cập nhật email_log: status = 'failed'
// Log critical error
```

## 📊 Bảng email_logs Chi Tiết

| Column          | Type      | Mô Tả                    |
| --------------- | --------- | ------------------------ |
| id              | BIGINT    | Primary key              |
| user_id         | BIGINT    | Foreign key đến users    |
| recipient_email | VARCHAR   | Email nhận               |
| subject         | VARCHAR   | Tiêu đề email            |
| body            | LONGTEXT  | Nội dung email HTML      |
| status          | ENUM      | pending/sent/failed      |
| error_message   | TEXT      | Chi tiết lỗi (nếu có)    |
| queue_job_id    | VARCHAR   | ID của job trong queue   |
| retry_count     | INT       | Số lần retry             |
| sent_at         | TIMESTAMP | Thời gian gửi thành công |
| created_at      | TIMESTAMP | Lúc tạo record           |
| updated_at      | TIMESTAMP | Cập nhật gần nhất        |

## 🛠️ Commands Hữu Ích

```bash
# Chạy queue worker
php artisan queue:work

# Chạy queue worker chỉ 1 lần
php artisan queue:work --once

# Xem trạng thái email logs
php artisan email:logs

# Xem email logs đã gửi
php artisan email:logs --status=sent

# Xem email logs thất bại
php artisan email:logs --status=failed

# Xem email logs đang chờ
php artisan email:logs --status=pending

# Flush queue (xóa tất cả jobs)
php artisan queue:flush

# Clear failed jobs
php artisan queue:failed:flush

# Retry failed jobs
php artisan queue:retry all
```

## 🐛 Xử Lý Sự Cố

### **1. Email không gửi được**

**Kiểm tra:**

```bash
# 1. Queue worker có đang chạy?
php artisan queue:work

# 2. Có job trong bảng jobs không?
SELECT COUNT(*) FROM jobs;

# 3. Cấu hình SMTP đúng không?
# Check .env: MAIL_MAILER, MAIL_HOST, MAIL_PORT, credentials

# 4. Xem email logs
php artisan email:logs

# 5. Check logs
tail -f storage/logs/laravel.log
```

### **2. Job Retry Không Tự Động**

**Nguyên nhân:**

-   Queue worker không chạy
-   Job được lưu nhưng worker không pick up

**Giải pháp:**

```bash
# Đảm bảo database queue table tồn tại
php artisan migrate

# Restart queue worker
php artisan queue:work
```

### **3. SMTP Error**

**Thường gặp:**

```
Illuminate\Mail\Transport\TransportException:
Expected response code 250 but got code "535"
```

**Giải pháp:**

-   Check MAIL_USERNAME, MAIL_PASSWORD đúng
-   Check MAIL_ENCRYPTION (tls/ssl)
-   Check MAIL_PORT phù hợp
-   Thử test SMTP với Mailtrap

## 📈 Giám Sát và Maintenance

### **Kiểm tra định kỳ:**

```bash
# Mỗi ngày
php artisan email:logs --status=failed
php artisan email:logs --status=pending

# Xóa email logs cũ (ngoài 30 ngày)
# Thêm vào: app/Console/Kernel.php
$schedule->command('email:cleanup')->daily();
```

### **Tạo Cleanup Command:**

```php
// app/Console/Commands/CleanupEmailLogs.php
protected $signature = 'email:cleanup {--days=30}';

public function handle() {
    $days = $this->option('days');
    $count = EmailLog::where('created_at', '<', now()->subDays($days))->delete();
    $this->info("Đã xóa $count email logs cũ");
}
```

## 📝 Ghi Chú Quan Trọng

1. **Database Queue:** Thích hợp cho ứng dụng nhỏ-vừa. Với lượng job lớn, nên sử dụng Redis
2. **Retry Logic:** Job sẽ tự động retry nếu exception được thrown
3. **Serialization:** Chỉ lưu trữ user_id, không lưu toàn bộ object User
4. **Email Logs:** Hữu ích cho auditing, compliance, troubleshooting
5. **Production:** Chạy queue worker như service (systemd, supervisor, etc.)

## 🎯 Bước Tiếp Theo

1. Chạy migrations
2. Cấu hình .env
3. Đăng ký user mới (dispatch job)
4. Chạy `php artisan queue:work`
5. Kiểm tra email logs: `php artisan email:logs`
6. Xem email thực tế (nếu dùng Mailtrap)
