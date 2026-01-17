<?php

namespace App\Listeners;

use App\Events\WelcomeEmailSent;
use App\Models\EmailLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class UpdateEmailLogStatus implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
    }

    /**
     * Handle the event.
     */
    public function handle(WelcomeEmailSent $event): void
    {
        // Cập nhật email log
        EmailLog::where('user_id', $event->user->id)
            ->where('status', 'pending')
            ->latest()
            ->first()
            ?->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);
    }
}
