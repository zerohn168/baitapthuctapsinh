# API Reference - Laravel Queue Email System

## Job: SendWelcomeEmailJob

### Cấu Hình

```php
public int $tries = 3;          // Số lần retry tối đa
public int $timeout = 300;      // Timeout 5 phút (giây)
public int $backoff = 60;       // Chờ 60s trước mỗi retry
```

### Methods

#### `__construct(User $user)`

-   **Params:** User object (được serialized)
-   **Purpose:** Khởi tạo job với user

```php
SendWelcomeEmailJob::dispatch($user);
```

#### `handle(): void`

-   **Purpose:** Xử lý job chính
-   **Logic:**
    1. Tạo EmailLog record (status=pending)
    2. Gửi email
    3. Cập nhật EmailLog (status=sent)
    4. Ghi log thành công
    5. Nếu exception: cập nhật error, retry hoặc fail

#### `failed(Exception $exception): void`

-   **Triggers:** Khi job vượt quá số lần retry ($tries)
-   **Purpose:** Xử lý failure cuối cùng
-   **Actions:**
    -   Ghi log critical
    -   Cập nhật EmailLog status=failed

### Dispatch Job

```php
// Cách 1: Dispatch ngay
SendWelcomeEmailJob::dispatch($user);

// Cách 2: Delay trước khi queue xử lý (5 phút)
SendWelcomeEmailJob::dispatch($user)->delay(now()->addMinutes(5));

// Cách 3: Specific queue
SendWelcomeEmailJob::dispatch($user)->onQueue('emails');

// Cách 4: Chain
SendWelcomeEmailJob::dispatch($user)
    ->chain([
        new OtherJob($user),
        new AnotherJob($user),
    ]);
```

---

## Mailable: WelcomeEmail

### Properties

```php
public User $user;  // Serializable
```

### Methods

#### `envelope(): Envelope`

```php
return new Envelope(
    subject: 'Chào mừng ' . $this->user->name . ' đến với ứng dụng của chúng tôi!',
);
```

#### `content(): Content`

```php
return new Content(
    view: 'emails.welcome',
    with: ['user' => $this->user],
);
```

### Usage

```php
// Cách 1: Gửi đơn giản
Mail::to($user->email)->send(new WelcomeEmail($user));

// Cách 2: Queue
Mail::to($user->email)->queue(new WelcomeEmail($user));

// Cách 3: Với cc/bcc
Mail::to($user->email)
    ->cc('admin@app.local')
    ->bcc('log@app.local')
    ->send(new WelcomeEmail($user));

// Cách 4: Delayed queue
Mail::to($user->email)
    ->later(now()->addMinutes(5), new WelcomeEmail($user));
```

---

## Model: EmailLog

### Attributes

```php
public $fillable = [
    'user_id',              // FK to users
    'recipient_email',      // Email địa chỉ
    'subject',             // Tiêu đề
    'body',                // Nội dung HTML
    'status',              // pending|sent|failed
    'error_message',       // Chi tiết lỗi
    'queue_job_id',        // ID job trong queue
    'retry_count',         // Số lần retry
    'sent_at',            // Timestamp gửi thành công
];
```

### Relationships

```php
public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}
```

### Scopes

```php
// Lấy email logs thành công
EmailLog::sent()->get();

// Lấy email logs thất bại
EmailLog::failed()->get();

// Lấy email logs đang chờ
EmailLog::pending()->get();

// Kết hợp
EmailLog::where('user_id', $userId)
    ->sent()
    ->latest()
    ->first();
```

### CRUD Operations

```php
// Create
$log = EmailLog::create([
    'user_id' => $user->id,
    'recipient_email' => $user->email,
    'subject' => 'Subject here',
    'status' => 'pending',
]);

// Read
$log = EmailLog::find($id);
$log = EmailLog::where('user_id', $userId)->latest()->first();
$logs = EmailLog::sent()->paginate();

// Update
$log->update(['status' => 'sent', 'sent_at' => now()]);

// Delete
$log->delete();

// Bulk delete
EmailLog::failed()->where('created_at', '<', now()->subDays(30))->delete();
```

---

## Controller: RegisterController

### Routes

```php
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
```

### Methods

#### `create(): View`

-   **Returns:** Registration form view
-   **URL:** GET /register

```php
public function create(): View
{
    return view('auth.register');
}
```

#### `store(Request $request): RedirectResponse`

-   **URL:** POST /register
-   **Validates:**

    -   name: required|string|max:255
    -   email: required|email|unique:users
    -   password: required|confirmed|min:8|...

-   **Process:**
    1. Validate input
    2. Create user
    3. **Dispatch SendWelcomeEmailJob**
    4. Fire Registered event
    5. Login user
    6. Redirect to home

```php
public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([...]);

    $user = User::create([...]);

    SendWelcomeEmailJob::dispatch($user); // ← Job dispatch

    event(new Registered($user));
    Auth::login($user);

    return redirect(route('home'));
}
```

---

## Artisan Commands

### Queue Worker

```bash
# Chạy queue worker (blocking)
php artisan queue:work

# Options
php artisan queue:work --queue=default      # Specific queue
php artisan queue:work --once               # Process 1 job only
php artisan queue:work --max-attempts=3     # Override tries
php artisan queue:work --timeout=300        # Timeout seconds
php artisan queue:work --delay=0            # Delay between iterations
php artisan queue:work --sleep=3            # Sleep when no jobs
```

### Check Email Logs

```bash
# Custom command
php artisan email:logs                      # Tất cả logs
php artisan email:logs --status=sent        # Chỉ sent
php artisan email:logs --status=failed      # Chỉ failed
php artisan email:logs --status=pending     # Chỉ pending
```

### Queue Management

```bash
# Check jobs in queue
SELECT * FROM jobs;

# Flush (remove all jobs)
php artisan queue:flush

# View failed jobs
php artisan queue:failed

# Retry failed job
php artisan queue:retry <job_id>
php artisan queue:retry all

# Remove failed job
php artisan queue:forget <job_id>

# Clear all failed jobs
php artisan queue:failed:flush
```

---

## Database Queries

### Check Queue Status

```sql
-- Count pending jobs
SELECT COUNT(*) as pending FROM jobs;

-- View all jobs
SELECT id, queue, attempts, reserved_at, available_at FROM jobs;

-- Specific user's jobs
SELECT * FROM jobs
WHERE payload LIKE '%user_id":' || USER_ID || '%'
ORDER BY created_at DESC;
```

### Email Logs Queries

```sql
-- Total sent emails
SELECT COUNT(*) FROM email_logs WHERE status = 'sent';

-- Failed emails
SELECT * FROM email_logs WHERE status = 'failed' ORDER BY created_at DESC;

-- Pending emails (không được gửi)
SELECT * FROM email_logs WHERE status = 'pending' ORDER BY created_at DESC;

-- Email thống kê theo status
SELECT status, COUNT(*) as total
FROM email_logs
GROUP BY status;

-- Failed emails cần retry
SELECT * FROM email_logs
WHERE status = 'failed' AND retry_count < 3
ORDER BY created_at DESC;

-- Emails từ user cụ thể
SELECT * FROM email_logs
WHERE user_id = ?
ORDER BY created_at DESC;

-- Emails gửi thất bại cùng với lý do
SELECT id, recipient_email, status, error_message, retry_count
FROM email_logs
WHERE status = 'failed'
ORDER BY created_at DESC;
```

---

## Configuration Files

### config/queue.php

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
],
```

### config/mail.php

```php
'default' => env('MAIL_MAILER', 'smtp'),

'mailers' => [
    'smtp' => [
        'transport' => 'smtp',
        'host' => env('MAIL_HOST'),
        'port' => env('MAIL_PORT'),
        'encryption' => env('MAIL_ENCRYPTION'),
        'username' => env('MAIL_USERNAME'),
        'password' => env('MAIL_PASSWORD'),
    ],
],

'from' => [
    'address' => env('MAIL_FROM_ADDRESS'),
    'name' => env('MAIL_FROM_NAME'),
],
```

### .env Configuration

```env
QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=465
MAIL_USERNAME=xxx
MAIL_PASSWORD=xxx
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@app.local
MAIL_FROM_NAME="App Name"
```

---

## Error Handling & Logging

### Job Exception Handling

```php
// In SendWelcomeEmailJob::handle()
try {
    // Send email
    Mail::to($this->user->email)->send(new WelcomeEmail($this->user));
} catch (Exception $e) {
    // Log error
    Log::error('Email send failed', [
        'user_id' => $this->user->id,
        'error' => $e->getMessage(),
    ]);

    // Re-throw để trigger retry
    throw $e;
}
```

### Log Files

```
storage/logs/laravel.log  # Chứa tất cả logs
```

### View Logs

```bash
# Real-time logs
tail -f storage/logs/laravel.log

# Search errors
grep -i "email" storage/logs/laravel.log
grep "SendWelcomeEmailJob" storage/logs/laravel.log
```

---

## Performance Considerations

1. **Database Queue:**

    - Suitable for: Small to medium applications (<10k jobs/day)
    - Polling interval: ~5 seconds (configurable)

2. **Retry Strategy:**

    - tries=3: Tổng cộng 4 lần (1 lần ban đầu + 3 retry)
    - backoff=60: Chờ 60s giữa các retry

3. **Email Log Cleanup:**

    - Xóa logs cũ định kỳ để tiết kiệm disk space
    - Sử dụng Eloquent truncate hoặc delete()

4. **Queue Optimization:**
    - Nên sử dụng Redis cho production
    - Chạy multiple queue workers
    - Monitor với Horizon (Laravel)
