{{-- 
    Mini Chat Widget Component
    Include this in any blade view to add a floating chat widget
    Usage: @include('components.chat-widget')
--}}

<div id="chatWidget" class="chat-widget">
    <button class="chat-toggle" id="chatToggle" onclick="toggleChat()">
        <span class="chat-icon">💬</span>
        <span class="chat-icon-close" style="display: none;">✕</span>
        <span class="unread-badge" id="unreadBadge" style="display: none;">0</span>
    </button>

    <div class="chat-popup" id="chatPopup">
        <div class="chat-popup-header">
            <div class="header-info">
                <h4>💬 Hỗ trợ trực tuyến</h4>
                <p>Chúng tôi sẵn sàng hỗ trợ bạn</p>
            </div>
            <button class="close-popup" onclick="toggleChat()">✕</button>
        </div>

        <div class="chat-popup-messages" id="chatPopupMessages">
            <div class="welcome-message">
                <div style="font-size: 3rem;">👋</div>
                <p>Xin chào! Bạn cần hỗ trợ gì?</p>
            </div>
        </div>

        <div class="chat-popup-input">
            <input 
                type="text" 
                id="widgetMessageInput" 
                placeholder="Nhập tin nhắn..."
                maxlength="1000"
            >
            <button id="widgetSendBtn" onclick="sendWidgetMessage()">➤</button>
        </div>
    </div>
</div>

<style>
    .chat-widget {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .chat-toggle {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        cursor: pointer;
        box-shadow: 0 5px 25px rgba(102, 126, 234, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s, box-shadow 0.3s;
        position: relative;
    }

    .chat-toggle:hover {
        transform: scale(1.1);
        box-shadow: 0 8px 30px rgba(102, 126, 234, 0.6);
    }

    .chat-icon, .chat-icon-close {
        font-size: 1.5rem;
        color: white;
    }

    .unread-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #e74c3c;
        color: white;
        font-size: 0.75rem;
        padding: 3px 8px;
        border-radius: 10px;
        font-weight: bold;
    }

    .chat-popup {
        position: absolute;
        bottom: 75px;
        right: 0;
        width: 350px;
        height: 450px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        display: none;
        flex-direction: column;
        overflow: hidden;
        animation: slideUp 0.3s ease-out;
    }

    .chat-popup.open {
        display: flex;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .chat-popup-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .header-info h4 {
        margin: 0;
        font-size: 1rem;
    }

    .header-info p {
        margin: 3px 0 0 0;
        font-size: 0.8rem;
        opacity: 0.8;
    }

    .close-popup {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        color: white;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 1rem;
    }

    .close-popup:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .chat-popup-messages {
        flex: 1;
        overflow-y: auto;
        padding: 15px;
        background: #f8f9fa;
    }

    .welcome-message {
        text-align: center;
        padding: 40px 20px;
        color: #666;
    }

    .widget-message {
        margin-bottom: 12px;
        animation: fadeIn 0.3s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .widget-message.sent {
        text-align: right;
    }

    .widget-message.received {
        text-align: left;
    }

    .widget-message-content {
        display: inline-block;
        max-width: 80%;
        padding: 10px 15px;
        border-radius: 15px;
        word-wrap: break-word;
    }

    .widget-message.sent .widget-message-content {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-bottom-right-radius: 5px;
    }

    .widget-message.received .widget-message-content {
        background: white;
        color: #333;
        border-bottom-left-radius: 5px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .widget-message-time {
        font-size: 0.65rem;
        opacity: 0.7;
        margin-top: 3px;
    }

    .chat-popup-input {
        padding: 12px;
        background: white;
        border-top: 1px solid #eee;
        display: flex;
        gap: 8px;
    }

    #widgetMessageInput {
        flex: 1;
        padding: 12px 15px;
        border: 2px solid #e9ecef;
        border-radius: 25px;
        font-size: 0.9rem;
        outline: none;
        transition: border-color 0.3s;
    }

    #widgetMessageInput:focus {
        border-color: #667eea;
    }

    #widgetSendBtn {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 50%;
        color: white;
        font-size: 1.2rem;
        cursor: pointer;
        transition: transform 0.2s;
    }

    #widgetSendBtn:hover {
        transform: scale(1.1);
    }

    @media (max-width: 480px) {
        .chat-popup {
            width: calc(100vw - 40px);
            right: -10px;
        }
    }
</style>

<script>
    // Widget state
    let widgetConversationId = null;
    let widgetIsOpen = false;

    // Toggle chat popup
    function toggleChat() {
        const popup = document.getElementById('chatPopup');
        const chatIcon = document.querySelector('.chat-icon');
        const closeIcon = document.querySelector('.chat-icon-close');
        
        widgetIsOpen = !widgetIsOpen;
        
        if (widgetIsOpen) {
            popup.classList.add('open');
            chatIcon.style.display = 'none';
            closeIcon.style.display = 'block';
            initializeWidgetChat();
        } else {
            popup.classList.remove('open');
            chatIcon.style.display = 'block';
            closeIcon.style.display = 'none';
        }
    }

    // Initialize chat
    async function initializeWidgetChat() {
        if (widgetConversationId) return;

        try {
            // Load chat or create new conversation
            const response = await fetch('/chat', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (response.redirected) {
                // User not logged in, redirect to login
                window.location.href = '/login';
            }
        } catch (error) {
            console.error('Error initializing chat:', error);
        }
    }

    // Send message from widget
    async function sendWidgetMessage() {
        const input = document.getElementById('widgetMessageInput');
        const content = input.value.trim();
        
        if (!content) return;

        // For demo purposes, show the message immediately
        appendWidgetMessage({
            content: content,
            created_at: new Date().toISOString()
        }, true);

        input.value = '';

        // Hide welcome message
        const welcome = document.querySelector('.welcome-message');
        if (welcome) {
            welcome.style.display = 'none';
        }
    }

    // Append message to widget
    function appendWidgetMessage(message, isSent) {
        const container = document.getElementById('chatPopupMessages');
        
        const messageDiv = document.createElement('div');
        messageDiv.className = `widget-message ${isSent ? 'sent' : 'received'}`;
        
        const time = new Date(message.created_at).toLocaleTimeString('vi-VN', {
            hour: '2-digit',
            minute: '2-digit'
        });

        messageDiv.innerHTML = `
            <div class="widget-message-content">
                ${message.content}
            </div>
            <div class="widget-message-time">${time}</div>
        `;

        container.appendChild(messageDiv);
        container.scrollTop = container.scrollHeight;
    }

    // Event listeners
    document.getElementById('widgetMessageInput').addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            sendWidgetMessage();
        }
    });
</script>
