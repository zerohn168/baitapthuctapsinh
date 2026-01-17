<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xem Tin Nhắn Đã Lưu - Database</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        h1 { margin-bottom: 20px; color: #333; }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-card h3 {
            font-size: 2em;
            color: #667eea;
            margin-bottom: 10px;
        }
        .stat-card p { color: #666; }
        .table-section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .table-section h2 {
            margin-bottom: 15px;
            color: #333;
            font-size: 1.3em;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #ddd;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        tr:hover { background: #f9f9f9; }
        .empty {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.85em;
            font-weight: 600;
        }
        .badge-admin { background: #e3f2fd; color: #1976d2; }
        .badge-customer { background: #f3e5f5; color: #7b1fa2; }
        .badge-open { background: #e8f5e9; color: #2e7d32; }
        .badge-closed { background: #ffebee; color: #c62828; }
        .content-preview {
            max-width: 400px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .text-muted { color: #999; font-size: 0.9em; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 Dashboard - Tin Nhắn Lưu Trong Database</h1>

        <div class="stats">
            <div class="stat-card">
                <h3>{{ $messageCount }}</h3>
                <p>Tổng tin nhắn</p>
            </div>
            <div class="stat-card">
                <h3>{{ $conversationCount }}</h3>
                <p>Cuộc hội thoại</p>
            </div>
            <div class="stat-card">
                <h3>{{ $userCount }}</h3>
                <p>Người dùng</p>
            </div>
            <div class="stat-card">
                <h3>{{ $openCount }}</h3>
                <p>Hội thoại mở</p>
            </div>
        </div>

        <!-- Tin nhắn -->
        <div class="table-section">
            <h2>💬 Danh sách tin nhắn ({{ $messageCount }})</h2>
            @if($messages->isEmpty())
                <div class="empty">
                    Chưa có tin nhắn nào. Hãy gửi tin nhắn trong chat!
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cuộc hội thoại</th>
                            <th>Người gửi</th>
                            <th>Nội dung</th>
                            <th>Đã đọc</th>
                            <th>Thời gian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($messages as $message)
                            <tr>
                                <td>#{{ $message->id }}</td>
                                <td>#{{ $message->conversation_id }}</td>
                                <td>
                                    <strong>{{ $message->user->name }}</strong>
                                    <br>
                                    <span class="badge {{ $message->user->role === 'admin' ? 'badge-admin' : 'badge-customer' }}">
                                        {{ $message->user->role === 'admin' ? '👨‍💼 Admin' : '👤 Khách' }}
                                    </span>
                                </td>
                                <td class="content-preview">{{ $message->content }}</td>
                                <td>
                                    @if($message->is_read)
                                        <span style="color: #4caf50; font-weight: bold;">✓ Đã đọc</span>
                                    @else
                                        <span style="color: #ff9800; font-weight: bold;">✗ Chưa đọc</span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ $message->created_at->format('d/m/Y H:i:s') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <!-- Cuộc hội thoại -->
        <div class="table-section">
            <h2>💼 Danh sách cuộc hội thoại ({{ $conversationCount }})</h2>
            @if($conversations->isEmpty())
                <div class="empty">
                    Chưa có cuộc hội thoại nào.
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Khách hàng</th>
                            <th>Admin</th>
                            <th>Trạng thái</th>
                            <th>Tin nhắn</th>
                            <th>Ngày tạo</th>
                            <th>Cập nhật</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($conversations as $conv)
                            <tr>
                                <td>#{{ $conv->id }}</td>
                                <td><strong>{{ $conv->customer->name }}</strong><br><span class="text-muted">{{ $conv->customer->email }}</span></td>
                                <td>
                                    @if($conv->admin)
                                        <strong>{{ $conv->admin->name }}</strong>
                                    @else
                                        <span class="text-muted">Chưa có</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $conv->status === 'open' ? 'badge-open' : 'badge-closed' }}">
                                        {{ $conv->status === 'open' ? '🟢 Mở' : '🔴 Đóng' }}
                                    </span>
                                </td>
                                <td>{{ $conv->messages_count }}</td>
                                <td class="text-muted">{{ $conv->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-muted">{{ $conv->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <!-- Users -->
        <div class="table-section">
            <h2>👥 Danh sách người dùng ({{ $userCount }})</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Đăng ký</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>#{{ $user->id }}</td>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td class="text-muted">{{ $user->email }}</td>
                            <td>
                                <span class="badge {{ $user->role === 'admin' ? 'badge-admin' : 'badge-customer' }}">
                                    {{ $user->role === 'admin' ? '👨‍💼 Admin' : '👤 Khách' }}
                                </span>
                            </td>
                            <td class="text-muted">{{ $user->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="text-align: center; margin-top: 30px; color: #666;">
            <p>Database: <strong>SQLite</strong></p>
            <p>Tất cả tin nhắn được tự động lưu vào database khi gửi</p>
            <p><a href="/" style="color: #667eea; text-decoration: none;">← Quay lại</a></p>
        </div>
    </div>
</body>
</html>
