# Laravel Queue + Mail Nâng Cao - Guide Hoàn Chỉnh

## 📋 Mục tiêu

-   ✅ Sử dụng queue driver (Database/Redis)
-   ✅ Gửi email hàng loạt không timeout
-   ✅ Hiểu job retry, timeout, backoff
-   ✅ Log trạng thái email (pending/sent/failed)
-   ✅ Xử lý lỗi và retry tự động

---

## 🏗️ Kiến Trúc Hệ Thống

```
User Registration
      ↓
RegisterController::store()
      ↓
Create User in DB
      ↓
Dispatch SendWelcomeEmailJob
      ↓
Queue Storage (Database/Redis)
      ↓
queue:work (Process Job)
      ↓
SendWelcomeEmailJob::handle()
      ↓
Create EmailLog (pending)
      ↓
Send Email via Mail::send()
      ↓
Update EmailLog (sent/failed)
      ↓
Log to Laravel Log
```

---

## 🔧 Cấu Hình (Config)

### 1. `.env` - Cấu Hình Queue Driver

```env
# ===== QUEUE CONFIGURATION =====
# Driver: sync | database | redis | sqs | beanstalkd
QUEUE_CONNECTION=database

# Nếu dùng Database Queue
DB_QUEUE_CONNECTION=mysql
DB_QUEUE_TABLE=jobs
DB_QUEUE=default
DB_QUEUE_RETRY_AFTER=90

# Nếu dùng Redis Queue
REDIS_QUEUE_CONNECTION=default
REDIS_QUEUE=default
REDIS_QUEUE_RETRY_AFTER=90

# ===== MAIL CONFIGURATION =====
MAIL_MAILER=log              # log | smtp | mailgun | ses
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="Laravel Queue App"
```

**Lưu ý:**

-   `QUEUE_CONNECTION=database` sẽ sử dụng bảng `jobs`
-   `QUEUE_CONNECTION=redis` cần cài Redis server
-   Thay `MAIL_MAILER=log` thành `smtp` để gửi thực tế

### 2. `config/queue.php` - Đã Cấu Hình Sẵn

```php
'default' => env('QUEUE_CONNECTION', 'database'),

'connections' => [
    'database' => [
        'driver' => 'database',
        'connection' => env('DB_QUEUE_CONNECTION'),
        'table' => env('DB_QUEUE_TABLE', 'jobs'),
        'queue' => env('DB_QUEUE', 'default'),
        'retry_after' => (int) env('DB_QUEUE_RETRY_AFTER', 90),
        'after_commit' => false,
    ],
    'redis' => [
        'driver' => 'redis',
        'connection' => env('REDIS_QUEUE_CONNECTION', 'default'),
        'queue' => env('REDIS_QUEUE', 'default'),
        'retry_after' => (int) env('REDIS_QUEUE_RETRY_AFTER', 90),
        'after_commit' => false,
    ],
]
```

---

## 📨 Job - SendWelcomeEmailJob

File: `app/Jobs/SendWelcomeEmailJob.php`

```php
class SendWelcomeEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // ===== JOB CONFIGURATION =====
    public int $tries = 3;           // Số lần retry tối đa
    public int $timeout = 300;       // Timeout: 300 giây (5 phút)
    public int $backoff = 60;        // Delay giữa retry: 60 giây

    // ===== CONSTRUCTOR =====
    public function __construct(public User $user) {}

    // ===== HANDLE METHOD =====
    public function handle(): void
    {
        try {
            // 1️⃣ Tạo EmailLog (pending)
            $emailLog = EmailLog::create([
                'user_id' => $this->user->id,
                'recipient_email' => $this->user->email,
                'subject' => 'Chào mừng ' . $this->user->name,
                'body' => view('emails.welcome', ['user' => $this->user])->render(),
                'status' => 'pending',
                'queue_job_id' => $this->job?->getJobId(),
                'retry_count' => 0,
            ]);

            // 2️⃣ Gửi Email
            Mail::to($this->user->email)->send(new WelcomeEmail($this->user));

            // 3️⃣ Update EmailLog (sent)
            $emailLog->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);

            // 4️⃣ Log thành công
            Log::info('Email chào mừng gửi thành công', [
                'user_id' => $this->user->id,
                'email' => $this->user->email,
            ]);

        } catch (Exception $e) {
            // ❌ XỬ LÝ LỖI
            $emailLog = EmailLog::where('user_id', $this->user->id)
                ->where('status', 'pending')
                ->first();

            if ($emailLog) {
                $emailLog->update([
                    'error_message' => $e->getMessage(),
                    'retry_count' => $this->attempts(),
                ]);

                // Nếu vượt max retry
                if ($this->attempts() >= $this->tries) {
                    $emailLog->update(['status' => 'failed']);
                }
            }

            Log::error('Lỗi gửi email', [
                'error' => $e->getMessage(),
                'attempt' => $this->attempts() . '/' . $this->tries,
            ]);

            throw $e; // Re-throw để Laravel xử lý retry
        }
    }

    // ===== FAILED METHOD - Gọi khi job thất bại hoàn toàn =====
    public function failed(Exception $exception): void
    {
        Log::critical('Job gửi email thất bại hoàn toàn', [
            'user_id' => $this->user->id,
            'error' => $exception->getMessage(),
        ]);

        EmailLog::where('user_id', $this->user->id)
            ->latest()
            ->first()
            ?->update([
                'status' => 'failed',
                'error_message' => 'Thất bại sau ' . $this->tries . ' lần',
            ]);
    }
}
```

**Giải Thích Job Properties:**

| Property      | Mô Tả                            | Ví Dụ                                   |
| ------------- | -------------------------------- | --------------------------------------- |
| `$tries`      | Số lần retry tối đa              | 3 = thử 1 lần + retry 3 lần = 4 tổng    |
| `$timeout`    | Thời gian tối đa job chạy (giây) | 300 = 5 phút                            |
| `$backoff`    | Delay giữa các retry (giây)      | 60 = chờ 1 phút trước retry             |
| `$retryUntil` | Thời điểm dừng retry             | `now()->addDay()` = retry tối đa 1 ngày |

---

## 🗄️ Database Schema

### Bảng: `jobs` (Queue Storage)

```sql
CREATE TABLE jobs (
    id bigint unsigned primary key auto_increment,
    queue varchar(255) not null,
    payload longtext not null,
    attempts tinyint unsigned not null,
    reserved_at int unsigned null,
    available_at int unsigned not null,
    created_at int unsigned not null,
    key jobs_queue_index (queue)
);
```

**Lưu ý:**

-   Laravel tự động tạo bảng này từ migration
-   Chứa serialized job payload (data + metadata)
-   Khi `php artisan queue:work` chạy, nó lấy job từ đây

### Bảng: `email_logs` (Tracking)

```sql
CREATE TABLE email_logs (
    id bigint unsigned primary key auto_increment,
    user_id bigint unsigned,
    recipient_email varchar(255) not null,
    subject varchar(255) not null,
    body longtext,
    status enum('pending','sent','failed') default 'pending',
    error_message text,
    queue_job_id varchar(255),
    retry_count int default 0,
    sent_at timestamp null,
    created_at timestamp,
    updated_at timestamp,
    key email_logs_status_created_at_index (status, created_at),
    foreign key (user_id) references users(id) on delete set null
);
```

**Trạng thái:**

-   `pending` = Job đang chờ hoặc đang xử lý
-   `sent` = Email gửi thành công ✅
-   `failed` = Email gửi thất bại ❌

---

## 📝 Controller - RegisterController

File: `app/Http/Controllers/Auth/RegisterController.php`

```php
public function store(Request $request): RedirectResponse
{
    // 1️⃣ Validate Input
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'unique:users'],
        'password' => ['required', 'confirmed', 'min:8'],
    ]);

    // 2️⃣ Create User
    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
    ]);

    // 3️⃣ Dispatch Job (Push vào Queue) ⭐
    SendWelcomeEmailJob::dispatch($user);
    // Tương đương:
    // dispatch(new SendWelcomeEmailJob($user));
    // Bus::dispatch(new SendWelcomeEmailJob($user));

    // 4️⃣ Login User
    Auth::login($user);

    return redirect(route('home'));
}
```

**Các cách dispatch job:**

```php
// Cách 1: Static Method
SendWelcomeEmailJob::dispatch($user);

// Cách 2: helper function
dispatch(new SendWelcomeEmailJob($user));

// Cách 3: Bus Facade
Bus::dispatch(new SendWelcomeEmailJob($user));

// Cách 4: Dispatch with Delay
SendWelcomeEmailJob::dispatch($user)->delay(now()->addMinutes(5));

// Cách 5: Dispatch to Queue
SendWelcomeEmailJob::dispatch($user)->onQueue('emails');
```

---

## 📬 Mail - WelcomeEmail

File: `app/Mail/WelcomeEmail.php`

```php
class WelcomeEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public User $user) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Chào mừng ' . $this->user->name . '!',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.welcome',
            with: ['user' => $this->user],
        );
    }
}
```

---

## ▶️ Chạy Queue Worker

### 1. Chạy Queue Worker (Đơn Process)

```bash
php artisan queue:work
```

**Output:**

```
2026-01-14 10:00:00 [*] Waiting for jobs on the [default] queue...
2026-01-14 10:00:05 [*] Processing App\Jobs\SendWelcomeEmailJob (id: 1)
2026-01-14 10:00:06 [✓] Job App\Jobs\SendWelcomeEmailJob succeeded (id: 1)
```

### 2. Chạy với Multiple Workers

```bash
# Worker 1
php artisan queue:work --queue=default

# Worker 2 (Terminal khác)
php artisan queue:work --queue=default

# Hoặc chạy nhiều workers cùng lúc
php artisan queue:work --timeout=300 --tries=3 --max-jobs=1000
```

### 3. Chạy Queue Worker với Supervisor (Production)

**File: `/etc/supervisor/conf.d/laravel-queue.conf`**

```ini
[program:laravel-queue]
process_name=%(program_name)s_%(process_num)02d
command=php /home/user/b8/artisan queue:work database --timeout=300 --tries=3
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
numprocs=4
redirect_stderr=true
stdout_logfile=/home/user/b8/storage/logs/queue.log
```

**Khởi động Supervisor:**

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start laravel-queue:*
sudo supervisorctl status laravel-queue:*
```

### 4. Chạy Failed Jobs

```bash
# Xem failed jobs
php artisan queue:failed

# Retry failed job (id: 1)
php artisan queue:retry 1

# Retry tất cả failed jobs
php artisan queue:retry --all

# Xóa failed job
php artisan queue:forget 1
```

---

## 📊 Monitoring Queue

### 1. Xem Queue Status

```bash
# Kiểm tra số job đang chờ
php artisan queue:status

# Output:
# default: 5 pending, 2 failed
```

### 2. Xem Failed Jobs

```bash
php artisan queue:failed
```

**Output:**

```
ID  Queue  Class                                  Failed At
1   default  App\Jobs\SendWelcomeEmailJob         2026-01-14 10:15:30
2   default  App\Jobs\SendWelcomeEmailJob         2026-01-14 10:20:45
```

### 3. Xem Email Logs từ Database

**Artisan Tinker:**

```bash
php artisan tinker

# Xem tất cả email logs
>>> EmailLog::all();

# Xem email pending
>>> EmailLog::pending()->get();

# Xem email sent
>>> EmailLog::sent()->get();

# Xem email failed
>>> EmailLog::failed()->get();

# Xem email của user cụ thể
>>> EmailLog::where('user_id', 1)->get();

# Xem số lượng
>>> EmailLog::where('status', 'pending')->count();
```

### 4. Xem Logs trong File

```bash
# Linux/Mac
tail -f storage/logs/laravel.log

# Windows PowerShell
Get-Content storage/logs/laravel.log -Tail 50 -Wait
```

---

## 🚀 Testing Queue Locally

### 1. Register User từ Form

1. Truy cập: `http://localhost:8000/register`
2. Nhập dữ liệu và submit
3. Kiểm tra database: Job được tạo trong bảng `jobs`

### 2. Chạy Queue Worker

```bash
# Terminal 1: Start Queue Worker
php artisan queue:work

# Terminal 2: Monitor logs
tail -f storage/logs/laravel.log
```

### 3. Kiểm Tra EmailLog

```bash
php artisan tinker

# Xem email logs
>>> EmailLog::latest()->first();

# Kết quả: status = 'sent' (nếu thành công)
```

---

## 🔄 Job Retry Logic

### Cách Hoạt Động

```
┌─────────────────────────────────────────────┐
│  Job Attempt 1 (tries=1)                    │
│  ❌ Exception → throw                       │
│  retry_count++ → update EmailLog            │
└─────────────────────────────────────────────┘
                    ↓ (delay: 60s)
┌─────────────────────────────────────────────┐
│  Job Attempt 2 (tries=2)                    │
│  ❌ Exception → throw                       │
│  retry_count++ → update EmailLog            │
└─────────────────────────────────────────────┘
                    ↓ (delay: 60s)
┌─────────────────────────────────────────────┐
│  Job Attempt 3 (tries=3)                    │
│  ❌ Exception → throw                       │
│  retry_count++ → update EmailLog            │
└─────────────────────────────────────────────┘
                    ↓ (delay: 60s)
┌─────────────────────────────────────────────┐
│  Job Attempt 4 (MAX RETRIES REACHED)        │
│  ❌ Call failed() → Update status = failed  │
│  Job di chuyển sang bảng failed_jobs        │
└─────────────────────────────────────────────┘
```

### Lưu Ý:

```php
// tries = 3 → tổng cộng 4 lần cố gắng (1 lần ban đầu + 3 retry)
public int $tries = 3;

// Hoặc sử dụng retryUntil() để retry cho đến một thời điểm
public function retryUntil()
{
    return now()->addDay(); // Retry tối đa 1 ngày
}
```

---

## ⚙️ Config Chi Tiết

### Queue Driver Comparison

| Feature          | Database | Redis                 | Sync          |
| ---------------- | -------- | --------------------- | ------------- |
| Lưu trữ          | Database | Memory                | Không         |
| Speed            | Chậm     | Nhanh                 | Nhanh nhất    |
| Persistent       | ✅       | ❌ (nếu không backup) | ❌            |
| Production Ready | ✅       | ✅                    | ❌ (dev only) |
| Setup            | Dễ       | Cần Redis server      | Không cần     |

### Timeout & Retry

```php
// Job Properties
public int $timeout = 300;      // Job tối đa 5 phút
public int $tries = 3;           // Retry 3 lần
public $backoff = 60;            // Chờ 60s trước retry

// Hoặc backoff array (khác nhau mỗi lần)
public $backoff = [10, 30, 60];  // 1st: 10s, 2nd: 30s, 3rd: 60s

// Điều chỉnh retry_after từ queue config
// config/queue.php: 'retry_after' => 90,  // Laravel sẽ retry lại job nếu failed
```

---

## 🐛 Troubleshooting

### 1. Job không chạy

```bash
# Kiểm tra QUEUE_CONNECTION
grep QUEUE_CONNECTION .env

# Phải là 'database' hoặc 'redis'
# Nếu 'sync' sẽ chạy ngay lập tức (không queue)

# Kiểm tra queue:work đang chạy
php artisan queue:work
```

### 2. Email không gửi

```bash
# Kiểm tra MAIL_MAILER
grep MAIL_MAILER .env

# Log file trở thành file text, không phải email
# Đổi thành MAIL_MAILER=smtp với dữ liệu thực

# Hoặc xem log file
tail -f storage/logs/laravel.log
```

### 3. Job bị stuck

```bash
# Xem job bị lock (processing nhưng crash)
php artisan queue:failed

# Restart queue:work
# Hoặc xóa failed job
php artisan queue:forget {id}
```

### 4. Email_logs bảng không tồn tại

```bash
# Chạy migrations
php artisan migrate

# Nếu vẫn lỗi, import database.sql
mysql -u root -p database_name < database.sql
```

---

## 📚 File Liên Quan

```
d:\xamcc\htdocs\b8\
├── app/
│   ├── Jobs/
│   │   └── SendWelcomeEmailJob.php      ⭐ Job chính
│   ├── Mail/
│   │   └── WelcomeEmail.php             ⭐ Mail template
│   ├── Models/
│   │   └── EmailLog.php                 ⭐ Model tracking
│   ├── Listeners/
│   │   └── UpdateEmailLogStatus.php     (Optional event listener)
│   └── Http/Controllers/Auth/
│       └── RegisterController.php        ⭐ Dispatch job
├── resources/views/
│   ├── auth/
│   │   └── register.blade.php           ⭐ Form đăng ký
│   └── emails/
│       └── welcome.blade.php            ⭐ Email template
├── config/
│   ├── queue.php                        ⭐ Queue config
│   └── mail.php                         ⭐ Mail config
├── database/
│   ├── migrations/
│   │   └── *_create_jobs_table.php      ⭐ Jobs table
│   └── seeders/
│       └── DatabaseSeeder.php
├── .env                                 ⭐ Environment config
├── database.sql                         ⭐ SQL schema
└── storage/logs/
    └── laravel.log                      ⭐ Logs
```

---

## 📞 Support & Debug

### Enable Debug Mode

```php
// config/queue.php
'connections' => [
    'database' => [
        'driver' => 'database',
        'connection' => env('DB_QUEUE_CONNECTION'),
        'table' => env('DB_QUEUE_TABLE', 'jobs'),
        'queue' => env('DB_QUEUE', 'default'),
        'retry_after' => (int) env('DB_QUEUE_RETRY_AFTER', 90),
        'after_commit' => false,
    ],
]

// app/Jobs/SendWelcomeEmailJob.php
Log::debug('Job started', ['user_id' => $this->user->id]);
Log::debug('Email sent', ['status' => 'success']);
Log::error('Job failed', ['error' => $e->getMessage()]);
```

### Xem Chi Tiết Job Queue

```bash
# Xem tất cả job trong queue
php artisan queue:monitor

# Chạy queue:work với verbose output
php artisan queue:work --verbose

# Chạy job cụ thể
php artisan queue:retry {uuid}
```

---

## ✅ Checklist Hoàn Thiện

-   [x] SendWelcomeEmailJob tạo
-   [x] Queue database driver cấu hình
-   [x] Email template tạo
-   [x] RegisterController dispatch job
-   [x] EmailLog model & migration
-   [x] Retry logic & error handling
-   [x] Failed job handling
-   [x] Logging đầy đủ
-   [x] Guide & documentation

**Status:** ✅ READY FOR PRODUCTION

---

## 🎯 Next Steps

1. **Test locally:**

    ```bash
    php artisan queue:work
    ```

2. **Register user:** http://localhost:8000/register

3. **Check email logs:**

    ```bash
    php artisan tinker
    >>> EmailLog::latest()->first();
    ```

4. **Monitor logs:**

    ```bash
    tail -f storage/logs/laravel.log
    ```

5. **Deploy:**
    - Cấu hình Supervisor để chạy queue worker
    - Đổi mail config thành SMTP thực
    - Setup Redis nếu scale lớn

---

**Created:** 2026-01-14  
**Laravel Version:** 11.x  
**Queue Driver:** Database / Redis  
**Status:** ✅ Production Ready
