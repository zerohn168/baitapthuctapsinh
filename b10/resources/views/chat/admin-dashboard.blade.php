<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - Quản lý Chat</title>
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

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 25px 30px;
            border-radius: 15px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 30px rgba(30, 60, 114, 0.3);
        }

        .header h1 {
            font-size: 1.8rem;
        }

        .header-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            text-align: center;
        }

        .stat-card h3 {
            font-size: 2.5rem;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-card p {
            color: #666;
            margin-top: 5px;
        }

        .conversations-section {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .section-header {
            background: #f8f9fa;
            padding: 20px 25px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-header h2 {
            font-size: 1.3rem;
            color: #333;
        }

        .refresh-btn {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: transform 0.2s;
        }

        .refresh-btn:hover {
            transform: scale(1.05);
        }

        .conversation-list {
            list-style: none;
        }

        .conversation-item {
            padding: 20px 25px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            gap: 15px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .conversation-item:hover {
            background: #f8f9fa;
        }

        .conversation-item:last-child {
            border-bottom: none;
        }

        .avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .conversation-info {
            flex: 1;
        }

        .conversation-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .conversation-preview {
            color: #666;
            font-size: 0.9rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 400px;
        }

        .conversation-meta {
            text-align: right;
        }

        .conversation-time {
            color: #999;
            font-size: 0.85rem;
            margin-bottom: 5px;
        }

        .unread-badge {
            background: #e74c3c;
            color: white;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-open {
            background: #d4edda;
            color: #155724;
        }

        .status-closed {
            background: #f8d7da;
            color: #721c24;
        }

        .empty-conversations {
            padding: 60px 20px;
            text-align: center;
            color: #999;
        }

        .empty-conversations .icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }

        .chat-btn {
            display: inline-block;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            text-decoration: none;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .chat-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(30, 60, 114, 0.4);
        }

        .connection-indicator {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
        }

        .connection-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #4ade80;
        }

        .connection-dot.disconnected {
            background: #ef4444;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .conversation-preview {
                max-width: 200px;
            }

            .conversation-item {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <div>
                <h1>🎧 Admin Chat Dashboard</h1>
                <p>Quản lý và hỗ trợ khách hàng</p>
            </div>
            <div class="header-info">
                <div class="connection-indicator">
                    <span class="connection-dot" id="connectionDot"></span>
                    <span id="connectionText">Đang kết nối...</span>
                </div>
                <div class="admin-badge">
                    👤 {{ $user->name }}
                </div>
            </div>
        </div>

        <div class="stats-container">
            <div class="stat-card">
                <h3 id="totalConversations">{{ $conversations->count() }}</h3>
                <p>Tổng cuộc hội thoại</p>
            </div>
            <div class="stat-card">
                <h3 id="openConversations">{{ $conversations->where('status', 'open')->count() }}</h3>
                <p>Đang mở</p>
            </div>
            <div class="stat-card">
                <h3 id="closedConversations">{{ $conversations->where('status', 'closed')->count() }}</h3>
                <p>Đã đóng</p>
            </div>
        </div>

        <div class="conversations-section">
            <div class="section-header">
                <h2>📋 Danh sách cuộc hội thoại</h2>
                <button class="refresh-btn" onclick="location.reload()">🔄 Làm mới</button>
            </div>

            <ul class="conversation-list" id="conversationList">
                @forelse($conversations as $conversation)
                    <li class="conversation-item" onclick="window.location.href='/admin/chat/{{ $conversation->id }}'">
                        <div class="avatar">
                            {{ strtoupper(substr($conversation->customer->name, 0, 1)) }}
                        </div>
                        <div class="conversation-info">
                            <div class="conversation-name">
                                {{ $conversation->customer->name }}
                                <span class="status-badge status-{{ $conversation->status }}">
                                    {{ $conversation->status == 'open' ? 'Đang mở' : 'Đã đóng' }}
                                </span>
                            </div>
                            <div class="conversation-preview">
                                {{ $conversation->latestMessage?->content ?? 'Chưa có tin nhắn' }}
                            </div>
                        </div>
                        <div class="conversation-meta">
                            <div class="conversation-time">
                                {{ $conversation->updated_at->diffForHumans() }}
                            </div>
                            <a href="/admin/chat/{{ $conversation->id }}" class="chat-btn">
                                💬 Chat
                            </a>
                        </div>
                    </li>
                @empty
                    <li class="empty-conversations">
                        <div class="icon">📭</div>
                        <h3>Chưa có cuộc hội thoại nào</h3>
                        <p>Khi khách hàng bắt đầu chat, cuộc hội thoại sẽ xuất hiện ở đây.</p>
                    </li>
                @endforelse
            </ul>
        </div>
    </div>

    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.15.3/dist/echo.iife.js"></script>
    <script>
        const connectionDot = document.getElementById('connectionDot');
        const connectionText = document.getElementById('connectionText');

        // Initialize Laravel Echo with Reverb
        window.Echo = new Echo({
            broadcaster: 'reverb',
            key: '{{ env("REVERB_APP_KEY") }}',
            wsHost: '{{ env("REVERB_HOST", "localhost") }}',
            wsPort: {{ env("REVERB_PORT", 8080) }},
            wssPort: {{ env("REVERB_PORT", 8080) }},
            forceTLS: {{ env("REVERB_SCHEME", "http") === "https" ? 'true' : 'false' }},
            enabledTransports: ['ws', 'wss'],
        });

        // Subscribe to admin conversations channel
        window.Echo.private('admin.conversations')
            .listen('.conversation.new', (data) => {
                // Reload page to show new conversation
                location.reload();
            });

        // Connection status handling
        window.Echo.connector.pusher.connection.bind('connected', () => {
            connectionDot.classList.remove('disconnected');
            connectionText.textContent = 'Đã kết nối';
        });

        window.Echo.connector.pusher.connection.bind('disconnected', () => {
            connectionDot.classList.add('disconnected');
            connectionText.textContent = 'Mất kết nối';
        });

        // Auto refresh every 30 seconds
        setInterval(() => {
            location.reload();
        }, 30000);
    </script>
</body>
</html>
