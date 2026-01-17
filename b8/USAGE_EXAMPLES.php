<?php

/**
 * FILE: USAGE_EXAMPLES.php
 * 
 * Tập hợp các ví dụ sử dụng hệ thống Queue Email
 */

namespace App\Examples;

use App\Jobs\SendWelcomeEmailJob;
use App\Models\User;
use App\Models\EmailLog;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;

class UsageExamples
{
    /**
     * ========================================
     * 1. DISPATCH JOB - CÁCH GỬI EMAIL
     * ========================================
     */
    
    public function example_dispatch_job()
    {
        // Cách 1: Basic dispatch
        $user = User::find(1);
        SendWelcomeEmailJob::dispatch($user);
        
        // Cách 2: Dispatch ngay khi tạo user (trong RegisterController)
        $user = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
        ]);
        
        SendWelcomeEmailJob::dispatch($user);
        
        // Cách 3: Delay - Email sẽ được gửi sau 5 phút
        SendWelcomeEmailJob::dispatch($user)->delay(now()->addMinutes(5));
        
        // Cách 4: Specific queue
        SendWelcomeEmailJob::dispatch($user)->onQueue('emails');
        
        // Cách 5: Chain multiple jobs
        SendWelcomeEmailJob::dispatch($user)
            ->chain([
                // Thêm job khác nếu cần
            ]);
    }
    
    /**
     * ========================================
     * 2. QUERY EMAIL LOGS
     * ========================================
     */
    
    public function example_query_email_logs()
    {
        // Lấy tất cả logs gửi thành công
        $sentEmails = EmailLog::sent()->get();
        
        // Lấy logs thất bại
        $failedEmails = EmailLog::failed()->get();
        
        // Lấy logs đang chờ
        $pendingEmails = EmailLog::pending()->get();
        
        // Lấy logs của user cụ thể
        $userLogs = EmailLog::where('user_id', 1)
            ->latest()
            ->get();
        
        // Lấy logs từ 7 ngày qua
        $recentLogs = EmailLog::where('created_at', '>=', now()->subDays(7))
            ->latest()
            ->paginate(15);
        
        // Lấy logs chưa gửi với retry > 2
        $problemLogs = EmailLog::where('status', '!=', 'sent')
            ->where('retry_count', '>', 2)
            ->get();
        
        // Thống kê
        $stats = [
            'sent' => EmailLog::sent()->count(),
            'failed' => EmailLog::failed()->count(),
            'pending' => EmailLog::pending()->count(),
        ];
    }
    
    /**
     * ========================================
     * 3. MANUAL EMAIL SENDING (không queue)
     * ========================================
     */
    
    public function example_manual_send()
    {
        $user = User::find(1);
        
        // Cách 1: Send immediately
        Mail::to($user->email)->send(new WelcomeEmail($user));
        
        // Cách 2: With CC/BCC
        Mail::to($user->email)
            ->cc('admin@app.local')
            ->bcc('log@app.local')
            ->send(new WelcomeEmail($user));
        
        // Cách 3: Queue (vào mail queue, bukan job queue)
        Mail::to($user->email)->queue(new WelcomeEmail($user));
        
        // Cách 4: Delayed queue
        Mail::to($user->email)
            ->later(now()->addMinutes(5), new WelcomeEmail($user));
    }
    
    /**
     * ========================================
     * 4. HANDLE EMAIL LOG CREATION
     * ========================================
     */
    
    public function example_manage_email_logs()
    {
        $user = User::find(1);
        
        // Tạo log record
        $log = EmailLog::create([
            'user_id' => $user->id,
            'recipient_email' => $user->email,
            'subject' => 'Welcome to our app!',
            'body' => 'Email body here',
            'status' => 'pending',
            'queue_job_id' => 'job-123',
        ]);
        
        // Cập nhật thành sent
        $log->update([
            'status' => 'sent',
            'sent_at' => now(),
        ]);
        
        // Cập nhật thành failed
        $log->update([
            'status' => 'failed',
            'error_message' => 'SMTP connection timeout',
            'retry_count' => 3,
        ]);
        
        // Delete logs cũ hơn 30 ngày
        EmailLog::where('created_at', '<', now()->subDays(30))
            ->delete();
    }
    
    /**
     * ========================================
     * 5. JOB CONFIGURATION
     * ========================================
     */
    
    public function example_job_config()
    {
        // Trong SendWelcomeEmailJob class:
        
        // Số lần retry
        // public int $tries = 3;  // 1 lần ban đầu + 3 retry = 4 lần tổng
        
        // Timeout cho job
        // public int $timeout = 300;  // 5 phút
        
        // Delay giữa retries
        // public int $backoff = 60;  // 60 giây
        
        // Nếu muốn override, có thể sửa config/queue.php:
        // 'retry_after' => (int) env('DB_QUEUE_RETRY_AFTER', 90),
    }
    
    /**
     * ========================================
     * 6. BULK OPERATIONS
     * ========================================
     */
    
    public function example_bulk_operations()
    {
        // Dispatch emails cho tất cả users
        $users = User::all();
        
        foreach ($users as $user) {
            SendWelcomeEmailJob::dispatch($user);
        }
        
        // Hoặc sử dụng batch (Laravel 8+)
        // Bus::batch($users->map(fn ($user) => new SendWelcomeEmailJob($user)))
        //     ->dispatch();
        
        // Update status cho multiple logs
        EmailLog::where('created_at', '<', now()->subDays(7))
            ->where('status', 'pending')
            ->update(['status' => 'failed', 'error_message' => 'Timeout']);
        
        // Delete old failed logs
        EmailLog::failed()
            ->where('created_at', '<', now()->subDays(90))
            ->delete();
    }
    
    /**
     * ========================================
     * 7. ERROR HANDLING & LOGGING
     * ========================================
     */
    
    public function example_error_handling()
    {
        use Illuminate\Support\Facades\Log;
        
        // Dalam SendWelcomeEmailJob::handle():
        
        try {
            // ... send email ...
            Log::info('Email sent successfully', [
                'user_id' => $this->user->id,
                'email' => $this->user->email,
            ]);
        } catch (\Exception $e) {
            Log::error('Email send failed', [
                'user_id' => $this->user->id,
                'email' => $this->user->email,
                'error' => $e->getMessage(),
                'attempt' => $this->attempts(),
            ]);
            
            throw $e;  // Trigger retry
        }
        
        // View logs
        // tail -f storage/logs/laravel.log
    }
    
    /**
     * ========================================
     * 8. ARTISAN COMMANDS
     * ========================================
     */
    
    public function example_artisan_commands()
    {
        // Commands to run in terminal:
        
        /*
        // Run queue worker
        php artisan queue:work
        
        // Check email logs
        php artisan email:logs
        php artisan email:logs --status=sent
        php artisan email:logs --status=failed
        php artisan email:logs --status=pending
        
        // View all jobs in queue
        php artisan queue:monitor
        
        // Flush queue (delete all pending jobs)
        php artisan queue:flush
        
        // View failed jobs
        php artisan queue:failed
        
        // Retry a failed job
        php artisan queue:retry <job-id>
        
        // Clear all failed jobs
        php artisan queue:failed:flush
        
        // Run database migrations
        php artisan migrate
        */
    }
    
    /**
     * ========================================
     * 9. QUEUE WORKER VARIATIONS
     * ========================================
     */
    
    public function example_queue_workers()
    {
        /*
        // Basic worker (blocks until stopped)
        php artisan queue:work
        
        // Process one job then exit
        php artisan queue:work --once
        
        // Specific queue
        php artisan queue:work --queue=emails
        
        // Max attempts
        php artisan queue:work --max-attempts=5
        
        // Timeout
        php artisan queue:work --timeout=300
        
        // Delay between iterations
        php artisan queue:work --delay=0
        
        // Sleep when no jobs
        php artisan queue:work --sleep=3
        
        // Memory limit
        php artisan queue:work --memory=128
        
        // Stop after N seconds
        php artisan queue:work --stop-after=3600
        */
    }
    
    /**
     * ========================================
     * 10. MONITORING & MAINTENANCE
     * ========================================
     */
    
    public function example_monitoring()
    {
        // Daily cleanup of old logs (add to Kernel.php)
        // $schedule->command('email:cleanup --days=90')->daily();
        
        // Check for stuck jobs
        $stuckJobs = \DB::table('jobs')
            ->where('reserved_at', '<', now()->subHours(1))
            ->where('reserved_at', '!=', null)
            ->get();
        
        // Check for excessive retries
        $problematicLogs = EmailLog::where('retry_count', '>=', 3)
            ->where('status', '!=', 'sent')
            ->get();
        
        // Email statistics
        $yesterday = now()->subDay()->startOfDay();
        $stats = [
            'sent_yesterday' => EmailLog::sent()->where('sent_at', '>=', $yesterday)->count(),
            'failed_yesterday' => EmailLog::failed()->where('updated_at', '>=', $yesterday)->count(),
            'pending' => EmailLog::pending()->count(),
        ];
    }
}

/**
 * ========================================
 * DATABASE QUERIES
 * ========================================
 */

/*

-- Check queue status
SELECT COUNT(*) FROM jobs;

-- Check failed emails
SELECT id, recipient_email, error_message, retry_count 
FROM email_logs 
WHERE status = 'failed' 
ORDER BY created_at DESC;

-- Check pending emails (stuck)
SELECT id, recipient_email, queue_job_id, retry_count 
FROM email_logs 
WHERE status = 'pending' AND created_at < DATE_SUB(NOW(), INTERVAL 1 HOUR);

-- Statistics
SELECT status, COUNT(*) as total, 
       COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 1 DAY) THEN 1 END) as today
FROM email_logs 
GROUP BY status;

-- Cleanup old logs
DELETE FROM email_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 90 DAY);

*/
