<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hoạt Động Email - Laravel Queue System</title>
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
        
        .navbar-links a:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px;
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
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card.total { border-top: 4px solid #667eea; }
        .stat-card.sent { border-top: 4px solid #28a745; }
        .stat-card.pending { border-top: 4px solid #ffc107; }
        .stat-card.failed { border-top: 4px solid #dc3545; }
        .stat-card.queue { border-top: 4px solid #17a2b8; }
        
        .stat-card .icon {
            font-size: 36px;
            margin-bottom: 10px;
        }
        
        .stat-card h3 {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .stat-card .number {
            font-size: 32px;
            font-weight: bold;
            color: #333;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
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
        }
        
        .card-body {
            padding: 25px;
        }
        
        .filters {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .filter-group label {
            font-size: 12px;
            font-weight: 600;
            color: #555;
            text-transform: uppercase;
        }
        
        .filter-group select,
        .filter-group input {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            min-width: 150px;
        }
        
        .filter-group select:focus,
        .filter-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: #f8f9fa;
        }
        
        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #555;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #eee;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            color: #333;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-sent {
            background: #d4edda;
            color: #155724;
        }
        
        .status-failed {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .action-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .action-link:hover {
            color: #764ba2;
            text-decoration: underline;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            gap: 5px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .pagination a,
        .pagination span {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            text-decoration: none;
            color: #667eea;
            transition: all 0.3s;
        }
        
        .pagination a:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        
        .pagination .active span {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        
        .no-data {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .no-data .icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        
        .queue-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
        }
        
        .queue-info h3 {
            margin-bottom: 15px;
        }
        
        .queue-info code {
            background: rgba(255,255,255,0.2);
            padding: 10px 15px;
            border-radius: 5px;
            display: block;
            font-family: 'Consolas', monospace;
            margin-top: 10px;
        }
        
        .retry-badge {
            background: #6c757d;
            color: white;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 11px;
            margin-left: 5px;
        }
        
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }
            
            .filters {
                flex-direction: column;
            }
            
            .filter-group select,
            .filter-group input {
                width: 100%;
            }
            
            table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>📧 Laravel Queue + Mail System</h1>
        <div class="navbar-links">
            <a href="{{ route('email-logs.dashboard') }}">📊 Dashboard</a>
            <a href="{{ route('email-logs.index') }}">📋 Email Logs</a>
            <a href="{{ route('register') }}">✍️ Đăng Ký</a>
            <a href="{{ route('home') }}">🏠 Trang Chủ</a>
        </div>
    </nav>
    
    <div class="container">
        <!-- Queue Info Banner -->
        <div class="queue-info">
            <h3>⚡ Hệ Thống Queue</h3>
            <p>Queue Driver: <strong>database</strong> | Để xử lý queue, chạy lệnh:</p>
            <code>php artisan queue:work --tries=3 --timeout=300</code>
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
            <div class="stat-card queue">
                <div class="icon">📦</div>
                <h3>Jobs Trong Queue</h3>
                <div class="number">{{ $queueJobs }}</div>
            </div>
            <div class="stat-card failed">
                <div class="icon">💀</div>
                <h3>Failed Jobs</h3>
                <div class="number">{{ $failedJobs }}</div>
            </div>
        </div>
        
        <!-- Filters -->
        <div class="card">
            <div class="card-header">
                <h2>🔍 Bộ Lọc</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('email-logs.index') }}" method="GET" class="filters">
                    <div class="filter-group">
                        <label>Trạng thái</label>
                        <select name="status">
                            <option value="">Tất cả</option>
                            <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Đã gửi</option>
                            <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Thất bại</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Đang chờ</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Từ ngày</label>
                        <input type="date" name="from_date" value="{{ request('from_date') }}">
                    </div>
                    <div class="filter-group">
                        <label>Đến ngày</label>
                        <input type="date" name="to_date" value="{{ request('to_date') }}">
                    </div>
                    <div class="filter-group">
                        <label>Tìm kiếm email</label>
                        <input type="text" name="search" placeholder="Nhập email..." value="{{ request('search') }}">
                    </div>
                    <button type="submit" class="btn btn-primary">🔍 Lọc</button>
                    <a href="{{ route('email-logs.index') }}" class="btn btn-secondary">🔄 Reset</a>
                </form>
            </div>
        </div>
        
        <!-- Email Logs Table -->
        <div class="card">
            <div class="card-header">
                <h2>📋 Danh Sách Email Logs</h2>
                <span>Tổng: {{ $emailLogs->total() }} bản ghi</span>
            </div>
            <div class="card-body" style="padding: 0;">
                @if($emailLogs->count() > 0)
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Người Nhận</th>
                                <th>Chủ Đề</th>
                                <th>Trạng Thái</th>
                                <th>Retry</th>
                                <th>Thời Gian Tạo</th>
                                <th>Thời Gian Gửi</th>
                                <th>Hành Động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($emailLogs as $log)
                                <tr>
                                    <td><strong>#{{ $log->id }}</strong></td>
                                    <td>
                                        <div>{{ $log->recipient_email }}</div>
                                        @if($log->user)
                                            <small style="color: #999;">{{ $log->user->name }}</small>
                                        @endif
                                    </td>
                                    <td>{{ Str::limit($log->subject, 40) }}</td>
                                    <td>
                                        <span class="status-badge status-{{ $log->status }}">
                                            {{ 
                                                $log->status == 'sent' ? '✅ Đã gửi' : 
                                                ($log->status == 'failed' ? '❌ Thất bại' : '⏳ Đang chờ')
                                            }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($log->retry_count > 0)
                                            <span class="retry-badge">{{ $log->retry_count }} lần</span>
                                        @else
                                            <span style="color: #999;">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                                    <td>
                                        @if($log->sent_at)
                                            {{ $log->sent_at->format('d/m/Y H:i:s') }}
                                        @else
                                            <span style="color: #999;">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('email-logs.show', $log) }}" class="action-link">Xem chi tiết →</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    <div style="padding: 20px;">
                        {{ $emailLogs->links() }}
                    </div>
                @else
                    <div class="no-data">
                        <div class="icon">📭</div>
                        <h3>Chưa có hoạt động email nào</h3>
                        <p style="margin-top: 10px;">Đăng ký tài khoản mới để tạo email chào mừng đầu tiên!</p>
                        <a href="{{ route('register') }}" class="btn btn-primary" style="margin-top: 20px;">✍️ Đăng Ký Ngay</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
