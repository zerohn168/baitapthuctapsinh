<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Chủ</title>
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
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            width: 100%;
        }
        
        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 28px;
        }
        
        .welcome-text {
            color: #666;
            text-align: center;
            margin-bottom: 40px;
            font-size: 16px;
            line-height: 1.6;
        }
        
        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .menu-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 25px;
            border-radius: 10px;
            text-decoration: none;
            color: white;
            font-weight: 600;
            transition: transform 0.3s, box-shadow 0.3s;
            font-size: 18px;
            text-align: center;
        }
        
        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }
        
        .icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .email-logs {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .products {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .register {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        
        .logout-btn {
            width: 100%;
            margin-top: 30px;
            padding: 12px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .logout-btn:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏠 Chào Mừng Bạn Đến Trang Chủ</h1>
        
        <p class="welcome-text">
            Chọn một trong các chức năng bên dưới để tiếp tục
        </p>
        
        <div class="menu">
            <a href="{{ route('email-logs.dashboard') }}" class="menu-item email-logs">
                <div class="icon">📊</div>
                <div>Queue Dashboard</div>
            </a>
            
            <a href="{{ route('email-logs.index') }}" class="menu-item products" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                <div class="icon">📧</div>
                <div>Email Logs</div>
            </a>
            
            <a href="{{ route('register') }}" class="menu-item register">
                <div class="icon">✍️</div>
                <div>Đăng Ký</div>
            </a>
        </div>
        
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="logout-btn">Đăng Xuất</button>
        </form>
    </div>
</body>
</html>