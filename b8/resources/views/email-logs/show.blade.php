<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi Tiết Email #{{ $emailLog->id }}</title>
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
            max-width: 900px;
            margin: 0 auto;
            padding: 30px;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .back-link:hover {
            color: #764ba2;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-bottom: 25px;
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
        
        .status-badge {
            display: inline-block;
            padding: 8px 18px;
            border-radius: 25px;
            font-size: 13px;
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
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .info-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        
        .info-item label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
        
        .info-item .value {
            color: #333;
            font-size: 15px;
            word-break: break-word;
        }
        
        .info-item .value.highlight {
            color: #667eea;
            font-weight: 600;
        }
        
        .email-preview {
            background: #f8f9fa;
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 25px;
            line-height: 1.7;
            color: #333;
        }
        
        .email-preview-header {
            border-bottom: 1px solid #ddd;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        
        .email-preview-header .field {
            display: flex;
            margin-bottom: 8px;
        }
        
        .email-preview-header .field label {
            width: 80px;
            font-weight: 600;
            color: #555;
        }
        
        .email-preview-header .field span {
            color: #333;
        }
        
        .error-box {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            border-left: 4px solid #dc3545;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
        }
        
        .error-box h4 {
            color: #721c24;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .error-box pre {
            background: #fff;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            font-size: 13px;
            color: #721c24;
            white-space: pre-wrap;
            word-wrap: break-word;
        }
        
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #ddd;
        }
        
        .timeline-item {
            position: relative;
            padding-bottom: 20px;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -26px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #667eea;
            border: 2px solid white;
            box-shadow: 0 0 0 2px #667eea;
        }
        
        .timeline-item.success::before { background: #28a745; box-shadow: 0 0 0 2px #28a745; }
        .timeline-item.error::before { background: #dc3545; box-shadow: 0 0 0 2px #dc3545; }
        .timeline-item.pending::before { background: #ffc107; box-shadow: 0 0 0 2px #ffc107; }
        
        .timeline-item h4 {
            color: #333;
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .timeline-item p {
            color: #666;
            font-size: 13px;
        }
        
        .retry-info {
            background: #e9ecef;
            padding: 15px 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .retry-info .icon {
            font-size: 28px;
        }
        
        .retry-info .text h4 {
            color: #333;
            margin-bottom: 3px;
        }
        
        .retry-info .text p {
            color: #666;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>📧 Chi Tiết Email</h1>
        <div class="navbar-links">
            <a href="{{ route('email-logs.dashboard') }}">📊 Dashboard</a>
            <a href="{{ route('email-logs.index') }}">📋 Email Logs</a>
            <a href="{{ route('home') }}">🏠 Trang Chủ</a>
        </div>
    </nav>
    
    <div class="container">
        <a href="{{ route('email-logs.index') }}" class="back-link">← Quay lại danh sách</a>
        
        <!-- Status Card -->
        <div class="card">
            <div class="card-header">
                <h2>📧 Email #{{ $emailLog->id }}</h2>
                <span class="status-badge status-{{ $emailLog->status }}">
                    {{ $emailLog->status == 'sent' ? '✅ Đã gửi' : ($emailLog->status == 'failed' ? '❌ Thất bại' : '⏳ Đang chờ') }}
                </span>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <label>Email Nhận</label>
                        <div class="value highlight">{{ $emailLog->recipient_email }}</div>
                    </div>
                    <div class="info-item">
                        <label>Người Dùng</label>
                        <div class="value">
                            @if($emailLog->user)
                                {{ $emailLog->user->name }}
                            @else
                                <em style="color: #999;">N/A</em>
                            @endif
                        </div>
                    </div>
                    <div class="info-item">
                        <label>Queue Job ID</label>
                        <div class="value">{{ $emailLog->queue_job_id ?? 'N/A' }}</div>
                    </div>
                    <div class="info-item">
                        <label>Số Lần Retry</label>
                        <div class="value">{{ $emailLog->retry_count }} / 3</div>
                    </div>
                </div>
                
                @if($emailLog->retry_count > 0)
                    <div class="retry-info" style="margin-top: 20px;">
                        <div class="icon">🔄</div>
                        <div class="text">
                            <h4>Job đã retry {{ $emailLog->retry_count }} lần</h4>
                            <p>Hệ thống sẽ tự động retry tối đa 3 lần với khoảng cách 60 giây giữa mỗi lần</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Timeline -->
        <div class="card">
            <div class="card-header">
                <h2>⏱️ Timeline</h2>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <h4>📝 Tạo Email Log</h4>
                        <p>{{ $emailLog->created_at->format('d/m/Y H:i:s') }}</p>
                    </div>
                    
                    @if($emailLog->status == 'sent')
                        <div class="timeline-item success">
                            <h4>✅ Gửi Email Thành Công</h4>
                            <p>{{ $emailLog->sent_at ? $emailLog->sent_at->format('d/m/Y H:i:s') : 'N/A' }}</p>
                        </div>
                    @elseif($emailLog->status == 'failed')
                        <div class="timeline-item error">
                            <h4>❌ Gửi Email Thất Bại</h4>
                            <p>Sau {{ $emailLog->retry_count }} lần thử</p>
                        </div>
                    @else
                        <div class="timeline-item pending">
                            <h4>⏳ Đang Chờ Xử Lý</h4>
                            <p>Job đang trong queue</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Email Content -->
        <div class="card">
            <div class="card-header">
                <h2>📄 Nội Dung Email</h2>
            </div>
            <div class="card-body">
                <div class="email-preview">
                    <div class="email-preview-header">
                        <div class="field">
                            <label>To:</label>
                            <span>{{ $emailLog->recipient_email }}</span>
                        </div>
                        <div class="field">
                            <label>Subject:</label>
                            <span>{{ $emailLog->subject }}</span>
                        </div>
                        <div class="field">
                            <label>From:</label>
                            <span>{{ config('mail.from.address') }}</span>
                        </div>
                    </div>
                    <div>
                        {!! $emailLog->body !!}
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Error Message -->
        @if($emailLog->status == 'failed' && $emailLog->error_message)
            <div class="card">
                <div class="card-header" style="background: #f8d7da;">
                    <h2 style="color: #721c24;">⚠️ Thông Tin Lỗi</h2>
                </div>
                <div class="card-body">
                    <div class="error-box">
                        <h4>❌ Chi Tiết Lỗi</h4>
                        <pre>{{ $emailLog->error_message }}</pre>
                    </div>
                </div>
            </div>
        @endif
    </div>
</body>
</html>
