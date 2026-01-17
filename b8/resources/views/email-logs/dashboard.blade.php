<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Queue Dashboard - Laravel Queue System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
        }
        
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar h1 {
            font-size: 24px;
        }
        
        .navbar-links a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            padding: 8px 16px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .navbar-links a:hover,
        .navbar-links a.active {
            background: rgba(255,255,255,0.2);
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px;
        }
        
        .page-title {
            font-size: 28px;
            color: #333;
            margin-bottom: 30px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: transform 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }
        
        .stat-card.total::before { background: #667eea; }
        .stat-card.sent::before { background: #28a745; }
        .stat-card.pending::before { background: #ffc107; }
        .stat-card.failed::before { background: #dc3545; }
        
        .stat-card .icon {
            font-size: 40px;
            margin-bottom: 10px;
        }
        
        .stat-card h3 {
            font-size: 13px;
            color: #666;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .stat-card .number {
            font-size: 36px;
            font-weight: bold;
            color: #333;
        }
        
        .stat-card .percentage {
            font-size: 14px;
            color: #28a745;
            margin-top: 5px;
        }
        
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        
        .card-header {
            background: #f8f9fa;
            padding: 20px 25px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-header h2 {
            font-size: 18px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .card-header .badge {
            background: #667eea;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        
        .card-body {
            padding: 0;
        }
        
        .list-item {
            padding: 15px 25px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.3s;
        }
        
        .list-item:hover {
            background: #f8f9fa;
        }
        
        .list-item:last-child {
            border-bottom: none;
        }
        
        .list-item .info h4 {
            color: #333;
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .list-item .info p {
            color: #999;
            font-size: 12px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-sent { background: #d4edda; color: #155724; }
        .status-failed { background: #f8d7da; color: #721c24; }
        .status-pending { background: #fff3cd; color: #856404; }
        
        .queue-command {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: #00ff88;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
        }
        
        .queue-command h3 {
            color: white;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .queue-command .commands {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 15px;
        }
        
        .queue-command .command-item {
            background: rgba(255,255,255,0.1);
            padding: 15px;
            border-radius: 8px;
        }
        
        .queue-command .command-item label {
            display: block;
            color: #aaa;
            font-size: 12px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        
        .queue-command code {
            font-family: 'Consolas', 'Monaco', monospace;
            font-size: 14px;
            word-break: break-all;
        }
        
        .info-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        
        .info-card h3 {
            color: #333;
            font-size: 16px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .info-card ul {
            list-style: none;
        }
        
        .info-card li {
            padding: 8px 0;
            color: #555;
            font-size: 14px;
            border-bottom: 1px dashed #eee;
        }
        
        .info-card li:last-child {
            border-bottom: none;
        }
        
        .info-card li strong {
            color: #667eea;
        }
        
        .no-data {
            padding: 40px;
            text-align: center;
            color: #999;
        }
        
        .view-all {
            display: block;
            text-align: center;
            padding: 15px;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            background: #f8f9fa;
            transition: background 0.3s;
        }
        
        .view-all:hover {
            background: #eee;
        }
        
        .time-ago {
            font-size: 11px;
            color: #999;
        }
        
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }
            
            .grid-2 {
                grid-template-columns: 1fr;
            }
            
            .queue-command .commands {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>📊 Queue Dashboard</h1>
        <div class="navbar-links">
            <a href="{{ route('email-logs.dashboard') }}" class="active">📊 Dashboard</a>
            <a href="{{ route('email-logs.index') }}">📋 Email Logs</a>
            <a href="{{ route('register') }}">✍️ Đăng Ký</a>
            <a href="{{ route('home') }}">🏠 Trang Chủ</a>
        </div>
    </nav>
    
    <div class="container">
        <h2 class="page-title">📊 Bảng Điều Khiển Queue & Email</h2>
        
        <!-- Queue Commands -->
        <div class="queue-command">
            <h3>⚡ Lệnh Queue Worker</h3>
            <div class="commands">
                <div class="command-item">
                    <label>Chạy Queue Worker (Basic)</label>
                    <code>php artisan queue:work</code>
                </div>
                <div class="command-item">
                    <label>Chạy với Retry & Timeout</label>
                    <code>php artisan queue:work --tries=3 --timeout=300</code>
                </div>
                <div class="command-item">
                    <label>Xem Failed Jobs</label>
                    <code>php artisan queue:failed</code>
                </div>
                <div class="command-item">
                    <label>Retry Failed Jobs</label>
                    <code>php artisan queue:retry all</code>
                </div>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card total">
                <div class="icon">📧</div>
                <h3>Tổng Email</h3>
                <div class="number">{{ $stats['total'] }}</div>
            </div>
            <div class="stat-card sent">
                <div class="icon">✅</div>
                <h3>Đã Gửi</h3>
                <div class="number">{{ $stats['sent'] }}</div>
                @if($stats['total'] > 0)
                    <div class="percentage">{{ round($stats['sent'] / $stats['total'] * 100, 1) }}%</div>
                @endif
            </div>
            <div class="stat-card pending">
                <div class="icon">⏳</div>
                <h3>Đang Chờ</h3>
                <div class="number">{{ $stats['pending'] }}</div>
            </div>
            <div class="stat-card failed">
                <div class="icon">❌</div>
                <h3>Thất Bại</h3>
                <div class="number">{{ $stats['failed'] }}</div>
            </div>
        </div>
        
        <!-- Info Cards -->
        <div class="info-cards">
            <div class="info-card">
                <h3>⚙️ Cấu Hình Job</h3>
                <ul>
                    <li><strong>Queue Driver:</strong> database</li>
                    <li><strong>Max Tries:</strong> 3 lần</li>
                    <li><strong>Timeout:</strong> 300 giây (5 phút)</li>
                    <li><strong>Backoff:</strong> 60 giây giữa các retry</li>
                    <li><strong>Retry After:</strong> 90 giây</li>
                </ul>
            </div>
            <div class="info-card">
                <h3>📧 Cấu Hình Mail</h3>
                <ul>
                    <li><strong>Mailer:</strong> {{ config('mail.default') }}</li>
                    <li><strong>Host:</strong> {{ config('mail.mailers.smtp.host', 'N/A') }}</li>
                    <li><strong>Port:</strong> {{ config('mail.mailers.smtp.port', 'N/A') }}</li>
                    <li><strong>From:</strong> {{ config('mail.from.address') }}</li>
                </ul>
            </div>
            <div class="info-card">
                <h3>🔄 Quy Trình</h3>
                <ul>
                    <li>1️⃣ User đăng ký tài khoản</li>
                    <li>2️⃣ Job được push vào queue</li>
                    <li>3️⃣ Queue worker xử lý job</li>
                    <li>4️⃣ Email được gửi đi</li>
                    <li>5️⃣ Log trạng thái vào DB</li>
                </ul>
            </div>
        </div>
        
        <div class="grid-2">
            <!-- Queue Jobs -->
            <div class="card">
                <div class="card-header">
                    <h2>📦 Jobs Trong Queue</h2>
                    <span class="badge">{{ $queueJobs->count() }}</span>
                </div>
                <div class="card-body">
                    @if($queueJobs->count() > 0)
                        @foreach($queueJobs as $job)
                            <div class="list-item">
                                <div class="info">
                                    <h4>Job #{{ $job->id }}</h4>
                                    <p>Queue: {{ $job->queue }} | Attempts: {{ $job->attempts }}</p>
                                </div>
                                <span class="time-ago">
                                    {{ \Carbon\Carbon::createFromTimestamp($job->created_at)->diffForHumans() }}
                                </span>
                            </div>
                        @endforeach
                    @else
                        <div class="no-data">
                            <p>✨ Không có jobs đang chờ xử lý</p>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Failed Jobs -->
            <div class="card">
                <div class="card-header">
                    <h2>💀 Failed Jobs</h2>
                    <span class="badge" style="background: #dc3545;">{{ $failedJobs->count() }}</span>
                </div>
                <div class="card-body">
                    @if($failedJobs->count() > 0)
                        @foreach($failedJobs as $job)
                            <div class="list-item">
                                <div class="info">
                                    <h4>{{ class_basename(json_decode($job->payload)->displayName ?? 'Unknown') }}</h4>
                                    <p>{{ Str::limit($job->exception, 50) }}</p>
                                </div>
                                <span class="time-ago">
                                    {{ \Carbon\Carbon::parse($job->failed_at)->diffForHumans() }}
                                </span>
                            </div>
                        @endforeach
                    @else
                        <div class="no-data">
                            <p>✅ Không có failed jobs</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Recent Email Logs -->
        <div class="card">
            <div class="card-header">
                <h2>📋 Email Logs Gần Đây</h2>
                <span class="badge">{{ $recentLogs->count() }}</span>
            </div>
            <div class="card-body">
                @if($recentLogs->count() > 0)
                    @foreach($recentLogs as $log)
                        <div class="list-item">
                            <div class="info">
                                <h4>{{ $log->recipient_email }}</h4>
                                <p>{{ Str::limit($log->subject, 60) }}</p>
                            </div>
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <span class="status-badge status-{{ $log->status }}">
                                    {{ $log->status == 'sent' ? '✅ Đã gửi' : ($log->status == 'failed' ? '❌ Thất bại' : '⏳ Đang chờ') }}
                                </span>
                                <span class="time-ago">
                                    {{ $log->created_at->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                    <a href="{{ route('email-logs.index') }}" class="view-all">Xem tất cả →</a>
                @else
                    <div class="no-data">
                        <p>📭 Chưa có email logs nào</p>
                        <p style="margin-top: 10px;"><a href="{{ route('register') }}">Đăng ký</a> để tạo email đầu tiên!</p>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Daily Stats Chart (Simple) -->
        @if($dailyStats->count() > 0)
        <div class="card" style="margin-top: 30px;">
            <div class="card-header">
                <h2>📈 Thống Kê 7 Ngày Gần Đây</h2>
            </div>
            <div class="card-body" style="padding: 25px;">
                <div style="display: flex; justify-content: space-around; flex-wrap: wrap; gap: 20px;">
                    @foreach($dailyStats as $stat)
                        <div style="text-align: center; min-width: 100px;">
                            <div style="font-size: 12px; color: #999; margin-bottom: 10px;">
                                {{ \Carbon\Carbon::parse($stat->date)->format('d/m') }}
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 5px;">
                                <div style="background: #28a745; color: white; padding: 8px; border-radius: 5px; font-size: 14px;">
                                    ✅ {{ $stat->sent }}
                                </div>
                                <div style="background: #dc3545; color: white; padding: 8px; border-radius: 5px; font-size: 14px;">
                                    ❌ {{ $stat->failed }}
                                </div>
                            </div>
                            <div style="font-size: 11px; color: #666; margin-top: 5px;">
                                Tổng: {{ $stat->total }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</body>
</html>
