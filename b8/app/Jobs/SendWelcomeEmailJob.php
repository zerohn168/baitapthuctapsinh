<?php

namespace App\Jobs;

use App\Mail\WelcomeEmail;
use App\Models\EmailLog;
use App\Models\User;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendWelcomeEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Số lần retry tối đa
     */
    public int $tries = 3;

    /**
     * Thời gian timeout cho job (giây)
     */
    public int $timeout = 300;

    /**
     * Delay trước khi retry (giây)
     */
    public int $backoff = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(public User $user)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Tạo bản ghi log email với trạng thái pending
            $emailLog = EmailLog::create([
                'user_id' => $this->user->id,
                'recipient_email' => $this->user->email,
                'subject' => 'Chào mừng ' . $this->user->name . ' đến với ứng dụng của chúng tôi!',
                'body' => view('emails.welcome', ['user' => $this->user])->render(),
                'status' => 'pending',
                'queue_job_id' => $this->job?->getJobId(),
                'retry_count' => 0,
            ]);

            // Gửi email
            Mail::to($this->user->email)->send(new WelcomeEmail($this->user));

            // Cập nhật trạng thái email log thành sent
            $emailLog->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);

            // Log thành công
            Log::info('Email chào mừng gửi thành công', [
                'user_id' => $this->user->id,
                'email' => $this->user->email,
                'email_log_id' => $emailLog->id,
            ]);

        } catch (Exception $e) {
            // Cập nhật lỗi vào database
            $emailLog = EmailLog::where('user_id', $this->user->id)
                ->where('status', 'pending')
                ->where('queue_job_id', $this->job?->getJobId())
                ->first();

            if ($emailLog) {
                $emailLog->update([
                    'error_message' => $e->getMessage(),
                    'retry_count' => $this->attempts(),
                ]);

                // Nếu vượt quá số lần retry, đánh dấu là failed
                if ($this->attempts() >= $this->tries) {
                    $emailLog->update(['status' => 'failed']);
                }
            }

            // Log lỗi
            Log::error('Lỗi gửi email chào mừng', [
                'user_id' => $this->user->id,
                'email' => $this->user->email,
                'error' => $e->getMessage(),
                'attempt' => $this->attempts(),
            ]);

            // Re-throw exception để Laravel Queue xử lý retry
            throw $e;
        }
    }

    /**
     * Handle một job failure
     */
    public function failed(Exception $exception): void
    {
        // Ghi log khi job thất bại hoàn toàn
        Log::critical('Job gửi email chào mừng thất bại hoàn toàn', [
            'user_id' => $this->user->id,
            'email' => $this->user->email,
            'error' => $exception->getMessage(),
        ]);

        // Cập nhật EmailLog với trạng thái failed
        EmailLog::where('user_id', $this->user->id)
            ->where('status', '!=', 'sent')
            ->latest()
            ->first()
            ?->update([
                'status' => 'failed',
                'error_message' => 'Job thất bại sau ' . $this->tries . ' lần retry: ' . $exception->getMessage(),
            ]);
    }
}
