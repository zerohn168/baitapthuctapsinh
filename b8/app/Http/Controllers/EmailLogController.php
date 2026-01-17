<?php

namespace App\Http\Controllers;

use App\Models\EmailLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EmailLogController extends Controller
{
    /**
     * Display a listing of the email logs.
     */
    public function index(Request $request): View
    {
        $query = EmailLog::with('user')->orderBy('created_at', 'desc');
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        
        // Search by email
        if ($request->filled('search')) {
            $query->where('recipient_email', 'like', '%' . $request->search . '%');
        }
        
        $emailLogs = $query->paginate(15)->withQueryString();
        
        // Statistics
        $stats = [
            'total' => EmailLog::count(),
            'sent' => EmailLog::where('status', 'sent')->count(),
            'pending' => EmailLog::where('status', 'pending')->count(),
            'failed' => EmailLog::where('status', 'failed')->count(),
        ];
        
        // Queue jobs info
        $queueJobs = DB::table('jobs')->count();
        
        // Failed jobs - handle if table doesn't exist
        $failedJobs = 0;
        try {
            $failedJobs = DB::table('failed_jobs')->count();
        } catch (\Exception $e) {
            // Table doesn't exist yet
        }
        
        return view('email-logs.index', [
            'emailLogs' => $emailLogs,
            'stats' => $stats,
            'queueJobs' => $queueJobs,
            'failedJobs' => $failedJobs,
        ]);
    }

    /**
     * Display a specific email log.
     */
    public function show(EmailLog $emailLog): View
    {
        $emailLog->load('user');
        
        return view('email-logs.show', [
            'emailLog' => $emailLog,
        ]);
    }
    
    /**
     * Display queue dashboard
     */
    public function dashboard(): View
    {
        // Statistics
        $stats = [
            'total' => EmailLog::count(),
            'sent' => EmailLog::where('status', 'sent')->count(),
            'pending' => EmailLog::where('status', 'pending')->count(),
            'failed' => EmailLog::where('status', 'failed')->count(),
        ];
        
        // Queue jobs
        $queueJobs = DB::table('jobs')->orderBy('created_at', 'desc')->limit(10)->get();
        
        // Failed jobs - handle if table doesn't exist
        $failedJobs = [];
        try {
            $failedJobs = DB::table('failed_jobs')->orderBy('failed_at', 'desc')->limit(10)->get();
        } catch (\Exception $e) {
            // Table doesn't exist yet
        }
        
        // Recent email logs
        $recentLogs = EmailLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Daily stats for chart (last 7 days)
        $dailyStats = EmailLog::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as sent"),
                DB::raw("SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed")
            )
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();
        
        return view('email-logs.dashboard', [
            'stats' => $stats,
            'queueJobs' => $queueJobs,
            'failedJobs' => $failedJobs,
            'recentLogs' => $recentLogs,
            'dailyStats' => $dailyStats,
        ]);
    }
}
