<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Test Chat - {{ $user->name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .messages {
            height: 400px;
            overflow-y: auto;
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 15px;
            background: #fafafa;
            border-radius: 8px;
        }
        .message {
            margin: 10px 0;
            padding: 10px;
            border-radius: 8px;
        }
        .message.sent {
            background: #667eea;
            color: white;
            text-align: right;
            margin-left: 80px;
        }
        .message.received {
            background: white;
            border: 1px solid #ddd;
            margin-right: 80px;
        }
        .input-group {
            display: flex;
            gap: 10px;
        }
        input {
            flex: 1;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }
        button {
            padding: 12px 25px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover { background: #5568d3; }
        button:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .info {
            background: #e7f5ff;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        .error {
            background: #ffe7e7;
            color: #c00;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            display: none;
        }
        .success {
            background: #e7ffe7;
            color: #060;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }
        .meta {
            font-size: 11px;
            opacity: 0.7;
            margin-top: 5px;
        }
        .refresh-btn {
            background: #28a745;
            margin-left: 10px;
            padding: 8px 15px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>💬 Test Chat (Simple Mode)</h2>
            <p>User: {{ $user->name }} ({{ $user->role }})</p>
            <p style="font-size: 12px; opacity: 0.8;">Conversation ID: {{ $conversation->id }}</p>
        </div>

        <div class="info">
            <strong>📝 Hướng dẫn test:</strong><br>
            1. Mở trình duyệt khác (hoặc Incognito)<br>
            2. Đăng nhập với user khác (admin hoặc customer)<br>
            3. Gửi tin nhắn và nhấn "Làm mới" để xem tin nhắn mới
        </div>

        <div id="error" class="error"></div>

        <div class="messages" id="messagesContainer">
            @forelse($messages as $message)
                <div class="message {{ $message->user_id == $user->id ? 'sent' : 'received' }}">
                    @if($message->user_id != $user->id)
                        <strong>{{ $message->user->name }}:</strong><br>
                    @endif
                    {{ $message->content }}
                    <div class="meta">{{ $message->created_at->format('H:i:s') }}</div>
                </div>
            @empty
                <div style="text-align: center; color: #999; padding: 40px;">
                    Chưa có tin nhắn. Hãy gửi tin nhắn đầu tiên!
                </div>
            @endforelse
        </div>

        <div class="input-group">
            <input 
                type="text" 
                id="messageInput" 
                placeholder="Nhập tin nhắn..."
                maxlength="1000"
            >
            <button onclick="sendMessage()">Gửi</button>
            <button class="refresh-btn" onclick="location.reload()">🔄 Làm mới</button>
        </div>
    </div>

    <script>
        const conversationId = {{ $conversation->id }};
        const currentUserId = {{ $user->id }};
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const messageInput = document.getElementById('messageInput');
        const messagesContainer = document.getElementById('messagesContainer');
        const errorDiv = document.getElementById('error');

        async function sendMessage() {
            const content = messageInput.value.trim();
            if (!content) {
                showError('Vui lòng nhập tin nhắn!');
                return;
            }

            console.log('=== SENDING MESSAGE ===');
            console.log('Content:', content);
            console.log('Conversation ID:', conversationId);
            console.log('CSRF Token:', csrfToken);

            const sendButton = event.target;
            sendButton.disabled = true;
            sendButton.textContent = 'Đang gửi...';

            try {
                const url = `/chat/send/${conversationId}`;
                console.log('URL:', url);

                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ content })
                });

                console.log('Response Status:', response.status);
                console.log('Response Headers:', [...response.headers.entries()]);

                const data = await response.json();
                console.log('Response Data:', data);

                if (response.ok && data.success) {
                    console.log('✅ SUCCESS');
                    messageInput.value = '';
                    
                    // Add message to UI immediately
                    const messageDiv = document.createElement('div');
                    messageDiv.className = 'message sent';
                    messageDiv.innerHTML = `
                        ${content}
                        <div class="meta">Vừa xong</div>
                    `;
                    messagesContainer.appendChild(messageDiv);
                    messagesContainer.scrollTop = messagesContainer.scrollHeight;
                    
                    hideError();
                } else {
                    console.log('❌ FAILED');
                    showError('Lỗi: ' + (data.message || 'Không thể gửi tin nhắn'));
                }
            } catch (error) {
                console.error('❌ EXCEPTION:', error);
                showError('Lỗi kết nối: ' + error.message);
            } finally {
                sendButton.disabled = false;
                sendButton.textContent = 'Gửi';
            }
        }

        function showError(message) {
            errorDiv.textContent = '❌ ' + message;
            errorDiv.style.display = 'block';
        }

        function hideError() {
            errorDiv.style.display = 'none';
        }

        messageInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });

        // Auto scroll to bottom
        messagesContainer.scrollTop = messagesContainer.scrollHeight;

        console.log('=== CHAT TEST PAGE READY ===');
        console.log('Conversation ID:', conversationId);
        console.log('Current User ID:', currentUserId);
    </script>
</body>
</html>
