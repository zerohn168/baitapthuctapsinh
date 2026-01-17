# Laravel Queue + Mail - Practical Examples

## 📋 Quick Start

### 1. Tạo User và Dispatch Job

```bash
# Terminal 1: Chạy Queue Worker
php artisan queue:work

# Terminal 2: Chạy lệnh
php artisan tinker

# Tạo user mới
>>> $user = User::create([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'password' => bcrypt('password123'),
]);

# Job sẽ tự động dispatch từ RegisterController
# Hoặc dispatch thủ công
>>> dispatch(new App\Jobs\SendWelcomeEmailJob($user));

# Kiểm tra queue
>>> DB::table('jobs')->count();  // Xem số job
```

---

## 🧪 Testing Scenarios

### Scenario 1: Gửi Email Thành Công ✅

```bash
# Terminal 1: Start Queue Worker
php artisan queue:work

# Terminal 2: Register User
php artisan tinker
>>> User::create(['name' => 'Test User', 'email' => 'test@example.com', 'password' => bcrypt('123')]);

# Kết quả:
# - Job được xử lý
# - Email gửi thành công
# - EmailLog status = 'sent'
# - sent_at = current timestamp
```

**Kiểm tra kết quả:**

```bash
php artisan tinker

# Xem email log
>>> EmailLog::where('status', 'sent')->latest()->first();

# Output:
# EmailLog {
#   id: 1,
#   user_id: 1,
#   recipient_email: "test@example.com",
#   subject: "Chào mừng Test User...",
#   status: "sent",
#   sent_at: "2026-01-14 10:30:45",
#   created_at: "2026-01-14 10:30:44",
# }
```

---

### Scenario 2: Gửi Email Thất Bại - Auto Retry 🔄

Giả sử SMTP server lỗi:

```php
// config/mail.php
'smtp' => [
    'transport' => 'smtp',
    'host' => '192.0.2.1',      // Invalid host
    'port' => 2525,
]
```

**Hành động:**

```
Attempt 1: Fails → Log error → Wait 60s
Attempt 2: Fails → Log error → Wait 60s
Attempt 3: Fails → Log error → Wait 60s
Attempt 4: Fails → Call failed() → status = 'failed'
```

**Xem EmailLog:**

```bash
php artisan tinker

# Xem failed email
>>> EmailLog::where('status', 'failed')->first();

# Output:
# {
#   status: "failed",
#   retry_count: 3,
#   error_message: "Connection timeout...",
# }

# Xem job trong bảng failed_jobs
>>> DB::table('failed_jobs')->get();
```

---

### Scenario 3: Retry Failed Job ✏️

```bash
# Xem failed jobs
php artisan queue:failed

# Output:
# ID  Queue  Class                        Failed At
# 1   default  App\Jobs\SendWelcomeEmail  2026-01-14 10:15:30

# Retry job
php artisan queue:retry 1

# Hoặc retry tất cả
php artisan queue:retry --all

# Xóa failed job
php artisan queue:forget 1
```

---

### Scenario 4: Gửi Email Hàng Loạt (Bulk Send) 📨

```bash
php artisan tinker

# Tạo 100 users
>>> $users = User::factory(100)->create();

# Dispatch job cho tất cả
>>> $users->each(fn($user) => dispatch(new App\Jobs\SendWelcomeEmailJob($user)));

# Chạy queue worker (nó sẽ xử lý tất cả 100 jobs)
# Terminal khác:
$ php artisan queue:work --timeout=300

# Xem progress
>>> EmailLog::count();               # Tổng email
>>> EmailLog::sent()->count();       # Gửi thành công
>>> EmailLog::failed()->count();     # Gửi thất bại
>>> EmailLog::pending()->count();    # Đang chờ
```

---

## 🔧 Configuration Examples

### Config 1: Database Queue (Default)

```php
// .env
QUEUE_CONNECTION=database
DB_QUEUE_CONNECTION=mysql
DB_QUEUE_TABLE=jobs
DB_QUEUE=default
DB_QUEUE_RETRY_AFTER=90

// config/queue.php
'default' => 'database',
'connections' => [
    'database' => [
        'driver' => 'database',
        'connection' => 'mysql',
        'table' => 'jobs',
        'queue' => 'default',
        'retry_after' => 90,
    ]
]
```

**Ưu điểm:** Không cần setup riêng, dùng database hiện tại  
**Nhược điểm:** Chậm hơn Redis khi scale lớn

---

### Config 2: Redis Queue (High Performance)

```php
// .env
QUEUE_CONNECTION=redis
REDIS_QUEUE_CONNECTION=default
REDIS_QUEUE=default
REDIS_QUEUE_RETRY_AFTER=90

// config/queue.php
'default' => 'redis',
'connections' => [
    'redis' => [
        'driver' => 'redis',
        'connection' => 'default',
        'queue' => 'default',
        'retry_after' => 90,
        'block_for' => null,
    ]
]

// config/database.php
'redis' => [
    'client' => 'phpredis',
    'default' => [
        'host' => env('REDIS_HOST', '127.0.0.1'),
        'password' => env('REDIS_PASSWORD', null),
        'port' => env('REDIS_PORT', 6379),
        'database' => env('REDIS_CACHE_DB', 1),
    ]
]
```

**Lưu ý:** Cần cài Redis server:

```bash
# Ubuntu
sudo apt-get install redis-server

# macOS
brew install redis

# Windows: Tải từ https://github.com/microsoftarchive/redis/releases
```

---

### Config 3: Multiple Queues

```php
// .env
QUEUE_CONNECTION=redis

// config/queue.php
'connections' => [
    'redis' => [
        'driver' => 'redis',
        'connection' => 'default',
        'queue' => 'default',
        'retry_after' => 90,
    ]
]

// Dispatch to specific queue
dispatch(new SendWelcomeEmailJob($user))->onQueue('emails');
dispatch(new ProcessPaymentJob($order))->onQueue('payments');

// Run worker for specific queue
php artisan queue:work --queue=emails,payments --timeout=300
```

---

### Config 4: Job with Exponential Backoff

```php
// app/Jobs/SendWelcomeEmailJob.php

class SendWelcomeEmailJob implements ShouldQueue
{
    public int $tries = 5;

    // Exponential backoff: 10s, 30s, 90s, 270s, 810s
    public $backoff = [10, 30, 90, 270, 810];

    public function handle()
    {
        // Job logic
    }

    // Hoặc sử dụng method
    public function backoff()
    {
        return [10, 30, 90, 270, 810];
    }

    // Hoặc dynamic calculation
    public function backoff()
    {
        return (2 ** ($this->attempts() - 1)) * 10; // 10s, 20s, 40s...
    }
}
```

**Backoff Timeline:**

```
Attempt 1: Fails → Wait 10s
Attempt 2: Fails → Wait 30s  (total: 40s)
Attempt 3: Fails → Wait 90s  (total: 130s)
Attempt 4: Fails → Wait 270s (total: 400s)
Attempt 5: Fails → Wait 810s (total: 1210s = 20 mins)
Attempt 6: Failed completely
```

---

## 📊 Monitoring & Debugging

### Monitor Real-Time Logs

```bash
# Linux/Mac
tail -f storage/logs/laravel.log | grep "SendWelcomeEmailJob"

# Windows PowerShell
Get-Content storage/logs/laravel.log -Tail 50 -Wait | Select-String "SendWelcomeEmailJob"
```

**Log Output Example:**

```
[2026-01-14 10:15:30] local.INFO: Email chào mừng gửi thành công {
  "user_id": 1,
  "email": "john@example.com",
  "email_log_id": 1
}

[2026-01-14 10:16:00] local.ERROR: Lỗi gửi email chào mừng {
  "user_id": 2,
  "email": "jane@example.com",
  "error": "Connection timeout",
  "attempt": "1/3"
}
```

---

### Dashboard Query

```bash
php artisan tinker

# Total stats
>>> echo "=== Email Statistics ===";
>>> echo "Total: " . EmailLog::count();
>>> echo "Sent: " . EmailLog::sent()->count();
>>> echo "Failed: " . EmailLog::failed()->count();
>>> echo "Pending: " . EmailLog::pending()->count();
>>> echo "Queue Jobs: " . DB::table('jobs')->count();
>>> echo "Failed Jobs: " . DB::table('failed_jobs')->count();

# Retry rate
>>> $failed = EmailLog::failed()->count();
>>> $total = EmailLog::count();
>>> echo "Failure Rate: " . round(($failed / $total) * 100, 2) . "%";

# Average retry attempts
>>> echo "Avg Retries: " . EmailLog::avg('retry_count');

# Slowest emails
>>> EmailLog::latest('sent_at')->limit(5)->get();

# Failed job reasons
>>> DB::table('email_logs')
   ->where('status', 'failed')
   ->groupBy('error_message')
   ->selectRaw('error_message, count(*) as count')
   ->orderByDesc('count')
   ->get();
```

---

## 🚀 Production Deployment

### Setup with Supervisor

```bash
# Cài Supervisor
sudo apt-get install supervisor

# Tạo config file
sudo nano /etc/supervisor/conf.d/laravel-queue.conf
```

**File: `/etc/supervisor/conf.d/laravel-queue.conf`**

```ini
[program:laravel-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /home/deploy/b8/artisan queue:work database \
    --timeout=300 \
    --tries=3 \
    --max-jobs=1000 \
    --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
numprocs=4
redirect_stderr=true
stdout_logfile=/home/deploy/b8/storage/logs/queue-%(process_num)02d.log
user=www-data
directory=/home/deploy/b8
```

**Quản lý Supervisor:**

```bash
# Reload config
sudo supervisorctl reread
sudo supervisorctl update

# Start workers
sudo supervisorctl start laravel-queue:*

# Check status
sudo supervisorctl status laravel-queue:*

# Stop workers
sudo supervisorctl stop laravel-queue:*

# Restart workers
sudo supervisorctl restart laravel-queue:*

# View logs
tail -f /home/deploy/b8/storage/logs/queue-00.log
```

---

### Setup with Systemd

```bash
# Tạo service file
sudo nano /etc/systemd/system/laravel-queue.service
```

**File: `/etc/systemd/system/laravel-queue.service`**

```ini
[Unit]
Description=Laravel Queue Worker
After=network.target

[Service]
Type=simple
ExecStart=/usr/bin/php /home/deploy/b8/artisan queue:work database \
    --timeout=300 --tries=3
Restart=on-failure
RestartSec=10
KillMode=process
User=www-data
WorkingDirectory=/home/deploy/b8
Environment="PATH=/home/deploy/.composer/vendor/bin:/usr/local/bin:/usr/bin:/bin"

[Install]
WantedBy=multi-user.target
```

**Quản lý Service:**

```bash
# Enable service
sudo systemctl enable laravel-queue.service

# Start service
sudo systemctl start laravel-queue.service

# Check status
sudo systemctl status laravel-queue.service

# View logs
sudo journalctl -u laravel-queue.service -f
```

---

## 🎯 Common Issues & Solutions

### Issue 1: "No application encryption key has been specified"

```bash
# Generate app key
php artisan key:generate

# Check .env
grep APP_KEY .env
```

---

### Issue 2: Job không chạy

```bash
# Kiểm tra QUEUE_CONNECTION
grep QUEUE_CONNECTION .env

# Phải là 'database' hoặc 'redis', KHÔNG phải 'sync'

# Kiểm tra queue worker đang chạy
ps aux | grep "queue:work"

# Start queue:work nếu chưa chạy
php artisan queue:work --timeout=300
```

---

### Issue 3: "Table 'jobs' doesn't exist"

```bash
# Chạy migrations
php artisan migrate

# Hoặc import database.sql
mysql -u root -p database_name < database.sql

# Kiểm tra
php artisan tinker
>>> DB::table('jobs')->count();
```

---

### Issue 4: Email gửi nhưng không thấy

```bash
# Kiểm tra MAIL_MAILER
grep MAIL_MAILER .env

# Nếu 'log', email được ghi vào file log
tail -f storage/logs/laravel.log

# Để thực sự gửi email, cấu hình SMTP
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=587
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
```

---

## 💡 Tips & Best Practices

1. **Luôn log job execution:**

    ```php
    Log::info('Job started', ['job_id' => $this->job->getJobId()]);
    ```

2. **Sử dụng retry with backoff:**

    ```php
    public $backoff = [10, 30, 60, 300, 600];
    ```

3. **Set appropriate timeout:**

    ```php
    // Đủ thời gian để send email + retry
    public int $timeout = 300;  // 5 phút
    ```

4. **Validate input trước dispatch:**

    ```php
    if (!$user->email) {
        throw new InvalidArgumentException('User email required');
    }
    dispatch(new SendWelcomeEmailJob($user));
    ```

5. **Track job progress:**

    ```php
    public function handle()
    {
        Log::info('Processing email for ' . $this->user->email);
        // Do work...
        Log::info('Email sent successfully');
    }
    ```

6. **Handle cleanup in failed():**
    ```php
    public function failed(Exception $e)
    {
        // Notify admin, cleanup temp files, etc
        Mail::to('admin@example.com')->send(new JobFailedAlert($this->user));
    }
    ```

---

**Last Updated:** 2026-01-14  
**Tested On:** Laravel 11.x, PHP 8.3+
