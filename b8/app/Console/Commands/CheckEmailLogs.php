<?php

namespace App\Console\Commands;

use App\Models\EmailLog;
use Illuminate\Console\Command;

class CheckEmailLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:logs {--status=all}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Kiểm tra trạng thái gửi email trong database';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $status = $this->option('status');
        
        $query = EmailLog::query();
        
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        
        $logs = $query->latest()->get();
        
        if ($logs->isEmpty()) {
            $this->info('Không tìm thấy email logs.');
            return self::SUCCESS;
        }
        
        $this->table(
            ['ID', 'User ID', 'Email', 'Subject', 'Status', 'Retry', 'Sent At', 'Created At'],
            $logs->map(fn ($log) => [
                $log->id,
                $log->user_id,
                $log->recipient_email,
                substr($log->subject, 0, 30) . '...',
                strtoupper($log->status),
                $log->retry_count,
                $log->sent_at?->format('Y-m-d H:i:s') ?? 'N/A',
                $log->created_at->format('Y-m-d H:i:s'),
            ])->toArray()
        );
        
        $this->newLine();
        $this->info('Tổng kết:');
        $this->info('Sent: ' . EmailLog::sent()->count());
        $this->info('Failed: ' . EmailLog::failed()->count());
        $this->info('Pending: ' . EmailLog::pending()->count());
        
        return self::SUCCESS;
    }
}
