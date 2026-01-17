<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Chat Real-time - Trang chủ</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 600px;
            width: 100%;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 50px 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .content {
            padding: 40px 30px;
        }

        .info-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            border-left: 4px solid #667eea;
        }

        .info-box h3 {
            color: #333;
            margin-bottom: 10px;
        }

        .info-box p {
            color: #666;
            line-height: 1.6;
        }

        .features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 30px;
        }

        .feature {
            background: #f0f2f5;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
        }

        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .feature h4 {
            color: #333;
            font-size: 0.95rem;
            margin-bottom: 5px;
        }

        .feature p {
            color: #666;
            font-size: 0.85rem;
        }

        .buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #e9ecef;
            color: #333;
            border: 2px solid #667eea;
        }

        .btn-secondary:hover {
            background: #667eea;
            color: white;
            transform: scale(1.05);
        }

        .divider {
            text-align: center;
            margin: 30px 0;
            color: #ccc;
            position: relative;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e9ecef;
        }

        .divider span {
            background: white;
            padding: 0 10px;
            position: relative;
            color: #999;
        }

        .footer {
            background: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            color: #666;
            font-size: 0.9rem;
        }

        @media (max-width: 600px) {
            .header h1 {
                font-size: 1.8rem;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .buttons {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>💬 Real-time Chat</h1>
            <p>Hệ thống hỗ trợ khách hàng tức thời</p>
        </div>

        <div class="content">
            <div class="info-box">
                <h3>🎯 Chào mừng!</h3>
                <p>Đây là hệ thống chat real-time cho phép Admin và Khách hàng giao tiếp trực tiếp thông qua WebSocket với công nghệ Laravel Reverb.</p>
            </div>

            <h3 style="margin-bottom: 15px; color: #333;">✨ Tính năng chính</h3>
            <div class="features">
                <div class="feature">
                    <div class="feature-icon">⚡</div>
                    <h4>Real-time</h4>
                    <p>Tin nhắn gửi tức thời</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">🔒</div>
                    <h4>An toàn</h4>
                    <p>Bảo mật với Private Channels</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">💾</div>
                    <h4>Lưu trữ</h4>
                    <p>Tất cả tin nhắn lưu DB</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">📱</div>
                    <h4>Responsive</h4>
                    <p>Tương thích tất cả thiết bị</p>
                </div>
            </div>

            <div class="divider">
                <span>Bắt đầu ngay</span>
            </div>

            <div class="buttons">
                <a href="{{ route('chat.customer') }}" class="btn btn-primary">
                    👤 Khách hàng
                </a>
                <a href="{{ route('chat.admin.dashboard') }}" class="btn btn-secondary">
                    👨‍💼 Admin
                </a>
            </div>

            <div style="margin-top: 30px; padding: 20px; background: #e7f5ff; border-radius: 12px; border-left: 4px solid #1971c2;">
                <h4 style="color: #1971c2; margin-bottom: 8px;">📋 Tài khoản mẫu</h4>
                <p style="color: #666; margin-bottom: 8px;"><strong>Admin:</strong> admin@example.com / password</p>
                <p style="color: #666;"><strong>Khách hàng:</strong> customer1@example.com / password</p>
            </div>
        </div>

        <div class="footer">
            <p>© 2026 Real-time Chat System. Powered by Laravel Reverb & WebSocket</p>
        </div>
    </div>
</body>
</html>