# 🚀 Advanced Usage - Laravel Queue Email System

## 📌 Phần này dành cho những bạn muốn mở rộng hoặc tùy chỉnh hệ thống

---

## 1. Gửi Email Batch (Hàng Loạt)

### Scenario: Gửi email chào mừng cho tất cả user cùng một lúc

```php
<?php

namespace App\Http\Controllers;

use App\Jobs\SendWelcomeEmailJob;
use App\Models\User;
use Illuminate\Support\Facades\Bus;

class BulkEmailController extends Controller
{
    /**
     * Gửi email cho tất cả users
     */
    public function sendWelcomeToAllUsers()
    {
        $users = User::whereNull('email_sent_at')->get();

        // Cách 1: Loop dispatch (đơn giản)
        foreach ($users as $user) {
            SendWelcomeEmailJob::dispatch($user);
        }

        // Cách 2: Batch (Laravel 8+) - Tốt hơn
        $jobs = $users->map(fn ($user) => new SendWelcomeEmailJob($user));

        Bus::batch($jobs)
            ->then(function ($batch) {
                // Tất cả jobs xong
                Log::info('Batch email completed', [
                    'total' => $batch->totalJobs,
                ]);
            })
            ->catch(function ($batch, $e) {
                // Xử lý error
                Log::error('Batch failed', ['error' => $e->getMessage()]);
            })
            ->finally(function ($batch) {
                // Luôn chạy
                Log::info('Batch finished');
            })
            ->dispatch();

        return response()->json(['message' => 'Batch job dispatched']);
    }
}
```

---

## 2. Email với Delay (Gửi Sau)

### Scenario: Gửi email sau 1 giờ hoặc lúc mốc thời gian

```php
use App\Jobs\SendWelcomeEmailJob;

// Gửi sau 1 giờ
SendWelcomeEmailJob::dispatch($user)
    ->delay(now()->addHours(1));

// Gửi vào lúc 9h sáng ngày hôm sau
SendWelcomeEmailJob::dispatch($user)
    ->delay(now()->addDay()->setHour(9)->setMinute(0));

// Gửi sau X phút
SendWelcomeEmailJob::dispatch($user)
    ->delay(now()->addMinutes(30));
```

---

## 3. Email Theo Queue Khác Nhau

### Scenario: Gửi email "urgent" và "normal" vào queue khác nhau

```php
// File: config/queue.php
'connections' => [
    'database' => [
        'driver' => 'database',
        'table' => 'jobs',
        'queue' => 'default',  // Default queue
        'retry_after' => 90,
    ],
],

// Dispatch vào queue khác nhau
SendWelcomeEmailJob::dispatch($user)->onQueue('emails');      // Queue: emails
SendWelcomeEmailJob::dispatch($user)->onQueue('urgent');      // Queue: urgent
SendWelcomeEmailJob::dispatch($user)->onQueue('default');     // Default queue

// Chạy worker cho queue cụ thể
php artisan queue:work --queue=urgent
php artisan queue:work --queue=emails
php artisan queue:work --queue=default
```

---

## 4. Chain Jobs (Job Liên Tiếp)

### Scenario: Gửi email welcome, sau đó gửi email xác nhận email

```php
<?php

namespace App\Jobs;

use App\Mail\WelcomeEmail;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class VerifyEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public User $user)
    {
    }

    public function handle(): void
    {
        // Gửi email xác nhận
        Mail::to($this->user->email)->send(new VerifyEmailMailable($this->user));
    }
}

// Dispatch chained jobs
SendWelcomeEmailJob::dispatch($user)
    ->chain([
        new VerifyEmailJob($user),  // Chạy sau SendWelcomeEmailJob
        new SendNewsletterJob($user), // Chạy sau VerifyEmailJob
    ]);
```

---

## 5. Dynamic Retry & Timeout

### Scenario: Một số job cần retry nhiều hơn, timeout lâu hơn

```php
<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;

class ImportantEmailJob implements ShouldQueue
{
    // Retry 5 lần (thay vì 3)
    public int $tries = 5;

    // Timeout 10 phút
    public int $timeout = 600;

    // Exponential backoff: 60s, 120s, 240s, ...
    public array $backoff = [60, 120, 240, 480];

    public function handle(): void
    {
        // ... implementation
    }
}
```

---

## 6. Custom Exception Handling

### Scenario: Retry chỉ các loại exception cụ thể

```php
<?php

namespace App\Jobs;

use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Transport\TransportException;

class CustomRetryJob implements ShouldQueue
{
    public function handle(): void
    {
        try {
            // Send email
        } catch (TransportException $e) {
            // SMTP error - should retry
            $this->release(delay: 60);  // Retry sau 60s
        } catch (Exception $e) {
            // Other error - don't retry
            $this->fail($e);
        }
    }
}
```

---

## 7. Email with Attachments

### Scenario: Gửi email có file đính kèm

```php
<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class WelcomeWithAttachmentEmail extends Mailable
{
    public function __construct(public User $user)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Welcome!');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.welcome');
    }

    public function attachments(): array
    {
        return [
            Attachment::fromPath(storage_path('app/welcome-guide.pdf'))
                ->as('Welcome Guide.pdf'),

            Attachment::fromPath(storage_path('app/terms.pdf'))
                ->as('Terms & Conditions.pdf'),
        ];
    }
}
```

---

## 8. Monitoring Queue dengan Horizon (Optional)

### Setup Laravel Horizon (Real-time Queue Monitoring)

```bash
# Install Horizon
composer require laravel/horizon

# Publish config
php artisan horizon:install

# Run Horizon
php artisan horizon

# Access: http://localhost/horizon
```

---

## 9. Conditional Email Sending

### Scenario: Gửi email chỉ nếu user tick "Accept Emails"

```php
<?php

namespace App\Http\Controllers\Auth;

use App\Jobs\SendWelcomeEmailJob;
use App\Models\User;

class RegisterController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed',
            'accept_emails' => 'boolean',  // Checkbox
        ]);

        $user = User::create($validated);

        // Gửi email chỉ nếu accept_emails = true
        if ($validated['accept_emails'] ?? false) {
            SendWelcomeEmailJob::dispatch($user);
        }

        return redirect('/home');
    }
}
```

---

## 10. Retry Failed Jobs Automatically

### Scenario: Tự động retry failed jobs theo lịch trình

```php
<?php

namespace App\Console\Commands;

use App\Models\EmailLog;
use Illuminate\Console\Command;

class RetryFailedEmails extends Command
{
    protected $signature = 'email:retry-failed';

    public function handle()
    {
        // Lấy failed emails cần retry (retry_count < 3)
        $failedEmails = EmailLog::failed()
            ->where('retry_count', '<', 3)
            ->where('updated_at', '<', now()->subHours(1))
            ->get();

        foreach ($failedEmails as $log) {
            $user = $log->user;
            SendWelcomeEmailJob::dispatch($user);

            $log->update(['retry_count' => $log->retry_count + 1]);
        }

        $this->info("Retrying {$failedEmails->count()} failed emails");
    }
}

// Kernel.php - Schedule nó
$schedule->command('email:retry-failed')->hourly();
```

---

## 11. Rate Limiting (Giới Hạn Gửi)

### Scenario: Giới hạn gửi email (VD: Max 100/phút)

```php
<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\RateLimiter;

class RateLimitedEmailJob implements ShouldQueue
{
    public function handle(): void
    {
        // Limit: 100 emails per minute
        if (!RateLimiter::attempt('send-emails', $perMinute = 100, $callback = null)) {
            // Rate limit exceeded - delay retry
            $this->release(delay: 60);
            return;
        }

        // Send email
    }
}
```

---

## 12. Custom Email Notification

### Scenario: Sử dụng Laravel Notifications thay vì Mailable

```php
<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public User $user)
    {
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Welcome!')
            ->line('Thank you for joining!')
            ->action('Get Started', url('/'));
    }
}

// Usage
$user->notify(new WelcomeNotification($user));  // Auto-queued
```

---

## 13. Testing Queue Jobs

### Scenario: Test bahwa job dispatch bekerja

```php
<?php

namespace Tests\Feature;

use App\Jobs\SendWelcomeEmailJob;
use App\Models\User;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    public function test_registration_dispatches_email_job()
    {
        Queue::fake();  // Fake the queue

        $response = $this->post('/register', [
            'name' => 'John',
            'email' => 'john@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        // Assert job dispatched
        Queue::assertPushed(SendWelcomeEmailJob::class);

        // Assert job dispatched with correct user
        Queue::assertPushed(SendWelcomeEmailJob::class, function ($job) {
            return $job->user->email === 'john@example.com';
        });
    }
}
```

---

## 14. Database Cleanup Strategy

### Scenario: Auto-delete old email logs

```php
<?php

namespace App\Console\Commands;

use App\Models\EmailLog;
use Illuminate\Console\Command;

class CleanupEmailLogs extends Command
{
    protected $signature = 'email:cleanup {--days=90}';

    public function handle()
    {
        $days = $this->option('days');
        $cutoff = now()->subDays($days);

        $count = EmailLog::where('created_at', '<', $cutoff)->delete();

        $this->info("Deleted $count old email logs");
    }
}

// Schedule nó
// Kernel.php
$schedule->command('email:cleanup --days=90')->monthly();
```

---

## 15. Email Analytics & Reporting

### Scenario: Báo cáo thống kê gửi email

```php
<?php

namespace App\Services;

use App\Models\EmailLog;

class EmailAnalyticsService
{
    /**
     * Get email statistics
     */
    public function getStats($period = 'daily')
    {
        $query = EmailLog::query();

        if ($period === 'daily') {
            $query->whereDate('created_at', now()->toDateString());
        } elseif ($period === 'weekly') {
            $query->whereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek(),
            ]);
        } elseif ($period === 'monthly') {
            $query->whereMonth('created_at', now()->month);
        }

        return [
            'total' => $query->count(),
            'sent' => (clone $query)->where('status', 'sent')->count(),
            'failed' => (clone $query)->where('status', 'failed')->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'success_rate' => round(
                ((clone $query)->where('status', 'sent')->count() / $query->count()) * 100,
                2
            ) . '%',
        ];
    }

    /**
     * Get failed emails for review
     */
    public function getFailedEmails($limit = 20)
    {
        return EmailLog::failed()
            ->with('user')
            ->latest()
            ->limit($limit)
            ->get();
    }
}

// Usage
$analytics = new EmailAnalyticsService();
$stats = $analytics->getStats('daily');  // Today's stats
```

---

## 🎯 Best Practices Tóm Tắt

1. **Luôn serialize IDs**, không lưu toàn bộ object
2. **Set proper timeout** để tránh job hang
3. **Handle exceptions** và ghi log chi tiết
4. **Cleanup old logs** định kỳ (disk space)
5. **Monitor queue size** để detect issues
6. **Use delayed queue** cho non-urgent emails
7. **Test thoroughly** trước production
8. **Use Redis** cho high-volume production
9. **Setup monitoring** (Horizon, custom dashboard)
10. **Have alerting** khi queue stuck hoặc emails failed

---

## 📞 Need Help?

Tham khảo:

-   **QUEUE_GUIDE.md** - Hướng dẫn cơ bản
-   **API_REFERENCE.md** - Tài liệu API chi tiết
-   **USAGE_EXAMPLES.php** - Ví dụ từng tính năng
