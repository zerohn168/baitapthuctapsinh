<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chat với {{ $conversation->customer->name }} - Admin</title>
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
            display: flex;
            flex-direction: column;
        }

        .chat-header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .back-btn {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            transition: background 0.2s;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .customer-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .customer-name {
            font-size: 1.1rem;
            font-weight: 600;
        }

        .customer-email {
            font-size: 0.85rem;
            opacity: 0.8;
        }

        .header-actions {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: transform 0.2s;
        }

        .action-btn:hover {
            transform: scale(1.05);
        }

        .close-btn {
            background: #e74c3c;
            color: white;
        }

        .status-indicator {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 15px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            font-size: 0.85rem;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: #4ade80;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .chat-container {
            flex: 1;
            max-width: 900px;
            width: 100%;
            margin: 20px auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .chat-messages {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: #f8f9fa;
            min-height: 400px;
            max-height: 60vh;
        }

        .message {
            display: flex;
            margin-bottom: 15px;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message.sent {
            justify-content: flex-end;
        }

        .message.received {
            justify-content: flex-start;
        }

        .message-content {
            max-width: 65%;
            padding: 12px 18px;
            border-radius: 18px;
            word-wrap: break-word;
        }

        .message.sent .message-content {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            border-bottom-right-radius: 5px;
        }

        .message.received .message-content {
            background: white;
            color: #333;
            border-bottom-left-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .message-info {
            font-size: 0.7rem;
            margin-top: 5px;
            opacity: 0.7;
        }

        .message.sent .message-info {
            text-align: right;
        }

        .message-sender {
            font-weight: 600;
            font-size: 0.75rem;
            margin-bottom: 3px;
            color: #667eea;
        }

        .chat-input-container {
            padding: 20px;
            background: white;
            border-top: 1px solid #eee;
        }

        .chat-input-wrapper {
            display: flex;
            gap: 10px;
        }

        #messageInput {
            flex: 1;
            padding: 15px 20px;
            border: 2px solid #e9ecef;
            border-radius: 25px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.3s;
        }

        #messageInput:focus {
            border-color: #1e3c72;
        }

        #sendBtn {
            padding: 15px 30px;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        #sendBtn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(30, 60, 114, 0.4);
        }

        #sendBtn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .empty-chat {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .typing-indicator {
            display: none;
            padding: 10px 15px;
            background: #e9ecef;
            border-radius: 18px;
            margin-bottom: 15px;
            width: fit-content;
        }

        .typing-indicator span {
            display: inline-block;
            width: 8px;
            height: 8px;
            background: #999;
            border-radius: 50%;
            margin-right: 3px;
            animation: typing 1s infinite;
        }

        .typing-indicator span:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-indicator span:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typing {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .quick-replies {
            padding: 10px 20px;
            background: #f8f9fa;
            border-bottom: 1px solid #eee;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .quick-reply-btn {
            padding: 8px 15px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.2s;
        }

        .quick-reply-btn:hover {
            background: #1e3c72;
            color: white;
            border-color: #1e3c72;
        }

        .connection-status {
            text-align: center;
            padding: 8px;
            font-size: 0.85rem;
            display: none;
        }

        .connection-status.disconnected {
            background: #f8d7da;
            color: #721c24;
            display: block;
        }

        @media (max-width: 768px) {
            .chat-header {
                flex-direction: column;
                gap: 15px;
            }

            .header-left {
                flex-direction: column;
                align-items: flex-start;
            }

            .chat-container {
                margin: 10px;
                border-radius: 10px;
            }

            .message-content {
                max-width: 85%;
            }
        }
    </style>
</head>
<body>
    <div class="chat-header">
        <div class="header-left">
            <a href="/admin/chat" class="back-btn">← Quay lại</a>
            <div class="customer-info">
                <div class="avatar">
                    {{ strtoupper(substr($conversation->customer->name, 0, 1)) }}
                </div>
                <div>
                    <div class="customer-name">{{ $conversation->customer->name }}</div>
                    <div class="customer-email">{{ $conversation->customer->email }}</div>
                </div>
            </div>
        </div>
        <div class="header-actions">
            <div class="status-indicator">
                <span class="status-dot"></span>
                <span>Trực tuyến</span>
            </div>
            @if($conversation->status == 'open')
                <button class="action-btn close-btn" onclick="closeConversation()">
                    ✕ Đóng cuộc trò chuyện
                </button>
            @endif
        </div>
    </div>

    <div class="connection-status" id="connectionStatus">
        Đang kết nối lại...
    </div>

    <div class="chat-container">
        <div class="quick-replies">
            <button class="quick-reply-btn" onclick="sendQuickReply('Xin chào! Tôi có thể giúp gì cho bạn?')">
                👋 Chào hỏi
            </button>
            <button class="quick-reply-btn" onclick="sendQuickReply('Vui lòng chờ trong giây lát, tôi sẽ kiểm tra ngay.')">
                ⏳ Xin chờ
            </button>
            <button class="quick-reply-btn" onclick="sendQuickReply('Cảm ơn bạn đã liên hệ với chúng tôi!')">
                🙏 Cảm ơn
            </button>
            <button class="quick-reply-btn" onclick="sendQuickReply('Bạn có cần hỗ trợ thêm gì không?')">
                ❓ Hỗ trợ thêm
            </button>
        </div>

        <div class="chat-messages" id="chatMessages">
            @if($messages->isEmpty())
                <div class="empty-chat" id="emptyChat">
                    <div style="font-size: 4rem;">💬</div>
                    <p>Chưa có tin nhắn nào. Hãy bắt đầu cuộc trò chuyện!</p>
                </div>
            @else
                @foreach($messages as $message)
                    <div class="message {{ $message->user_id == $user->id ? 'sent' : 'received' }}">
                        <div class="message-content">
                            @if($message->user_id != $user->id)
                                <div class="message-sender">{{ $message->user->name }}</div>
                            @endif
                            <div>{{ $message->content }}</div>
                            <div class="message-info">{{ $message->created_at->format('H:i') }}</div>
                        </div>
                    </div>
                @endforeach
            @endif
            
            <div class="typing-indicator" id="typingIndicator">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>

        <div class="chat-input-container">
            <div class="chat-input-wrapper">
                <input 
                    type="text" 
                    id="messageInput" 
                    placeholder="Nhập tin nhắn..." 
                    autocomplete="off"
                    maxlength="1000"
                    {{ $conversation->status == 'closed' ? 'disabled' : '' }}
                >
                <button id="sendBtn" {{ $conversation->status == 'closed' ? 'disabled' : '' }}>
                    Gửi
                </button>
            </div>
        </div>
    </div>

    <script>
        // Configuration
        const conversationId = {{ $conversation->id }};
        const currentUserId = {{ $user->id }};
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        // DOM Elements
        const chatMessages = document.getElementById('chatMessages');
        const messageInput = document.getElementById('messageInput');
        const sendBtn = document.getElementById('sendBtn');
        const emptyChat = document.getElementById('emptyChat');
        const connectionStatus = document.getElementById('connectionStatus');
        const typingIndicator = document.getElementById('typingIndicator');

        console.log('=== ADMIN CHAT SIMPLE MODE (NO WEBSOCKET) ===');
        console.log('Chat initialized with conversationId:', conversationId);
        console.log('Current admin user:', currentUserId);

        // Send message function
        async function sendMessage() {
            const content = messageInput.value.trim();
            if (!content) {
                alert('Vui lòng nhập tin nhắn!');
                return;
            }

            console.log('=== ADMIN SENDING MESSAGE ===');
            console.log('Content:', content);
            sendBtn.disabled = true;
            sendBtn.textContent = 'Đang gửi...';
            
            try {
                const url = `/chat/send/${conversationId}`;
                console.log('Sending to:', url);

                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ content })
                });

                console.log('Response status:', response.status);
                const data = await response.json();
                console.log('Response data:', data);
                
                if (data.success) {
                    console.log('✅ Message sent successfully');
                    appendMessage(data.message, true);
                    messageInput.value = '';
                    
                    if (emptyChat) {
                        emptyChat.style.display = 'none';
                    }
                } else {
                    console.error('❌ Send failed:', data);
                    alert('Lỗi: ' + (data.message || 'Không thể gửi tin nhắn'));
                }
            } catch (error) {
                console.error('❌ Exception:', error);
                alert('Lỗi kết nối: ' + error.message);
            } finally {
                sendBtn.disabled = false;
                sendBtn.textContent = 'Gửi';
                messageInput.focus();
            }
        }

        // Send quick reply
        function sendQuickReply(message) {
            messageInput.value = message;
            sendMessage();
        }

        // Append message to chat
        function appendMessage(message, isSent) {
            if (emptyChat) {
                emptyChat.style.display = 'none';
            }

            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${isSent ? 'sent' : 'received'}`;
            
            const time = new Date(message.created_at).toLocaleTimeString('vi-VN', {
                hour: '2-digit',
                minute: '2-digit'
            });

            messageDiv.innerHTML = `
                <div class="message-content">
                    ${!isSent ? `<div class="message-sender">${escapeHtml(message.user_name)}</div>` : ''}
                    <div>${escapeHtml(message.content)}</div>
                    <div class="message-info">${time}</div>
                </div>
            `;

            chatMessages.insertBefore(messageDiv, typingIndicator);
            scrollToBottom();
        }

        // Scroll to bottom of chat
        function scrollToBottom() {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        // Escape HTML to prevent XSS
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Close conversation
        async function closeConversation() {
            if (!confirm('Bạn có chắc muốn đóng cuộc trò chuyện này?')) return;

            try {
                const response = await fetch(`/chat/close/${conversationId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });

                if (response.ok) {
                    window.location.href = '/admin/chat';
                }
            } catch (error) {
                console.error('Error closing conversation:', error);
                alert('Không thể đóng cuộc trò chuyện.');
            }
        }

        // Auto refresh to get new messages (polling every 3 seconds)
        setInterval(async () => {
            try {
                const response = await fetch(`/chat/messages/${conversationId}`);
                const data = await response.json();
                
                if (data.messages && data.messages.length > 0) {
                    // Check if there are new messages
                    const currentMessages = chatMessages.querySelectorAll('.message');
                    if (currentMessages.length !== data.messages.length) {
                        console.log('New messages detected, reloading...');
                        location.reload();
                    }
                }
            } catch (error) {
                console.error('Polling error:', error);
            }
        }, 3000);

        // Event listeners
        sendBtn.addEventListener('click', sendMessage);
        
        messageInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });

        // Initial scroll to bottom
        scrollToBottom();
        
        console.log('Admin chat system ready (Simple mode - auto refresh every 3s)');
    </script>
</body>
</html>
