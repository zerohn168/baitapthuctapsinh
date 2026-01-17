# Hướng dẫn thiết lập Real-time Chat với Laravel Reverb

## Tổng quan

Hệ thống chat real-time cho phép Admin và Khách hàng giao tiếp trực tiếp thông qua WebSocket sử dụng Laravel Reverb.

## Các thành phần đã tạo

### 1. Database Migrations

-   `2026_01_16_000001_create_conversations_table.php` - Bảng cuộc hội thoại
-   `2026_01_16_000002_create_messages_table.php` - Bảng tin nhắn
-   `2026_01_16_000003_add_role_to_users_table.php` - Thêm role cho users

### 2. Models

-   `app/Models/Conversation.php` - Model cuộc hội thoại
-   `app/Models/Message.php` - Model tin nhắn
-   `app/Models/User.php` - Cập nhật với role và relationships

### 3. Events (Broadcasting)

-   `app/Events/MessageSent.php` - Event gửi tin nhắn
-   `app/Events/NewConversation.php` - Event cuộc hội thoại mới

### 4. Controllers

-   `app/Http/Controllers/ChatController.php` - Xử lý logic chat

### 5. Views

-   `resources/views/chat/customer.blade.php` - Giao diện chat khách hàng
-   `resources/views/chat/admin-dashboard.blade.php` - Dashboard admin
-   `resources/views/chat/admin.blade.php` - Giao diện chat admin
-   `resources/views/components/chat-widget.blade.php` - Widget chat mini

### 6. Routes

-   `routes/web.php` - Routes cho chat
-   `routes/channels.php` - Broadcast channels

### 7. Config

-   `config/broadcasting.php` - Cấu hình broadcasting

## Hướng dẫn cài đặt

### Bước 1: Cài đặt Laravel Reverb

```bash
composer require laravel/reverb
php artisan reverb:install
```

### Bước 2: Cấu hình .env

Thêm các dòng sau vào file `.env`:

```env
BROADCAST_CONNECTION=reverb

REVERB_APP_ID=my-app-id
REVERB_APP_KEY=my-app-key
REVERB_APP_SECRET=my-app-secret
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http

VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"
```

### Bước 3: Chạy Migrations

```bash
php artisan migrate
```

### Bước 4: Seed dữ liệu mẫu (tùy chọn)

```bash
php artisan db:seed --class=ChatUserSeeder
```

Tạo users mẫu:

-   Admin: admin@example.com / password
-   Customer 1: customer1@example.com / password
-   Customer 2: customer2@example.com / password

### Bước 5: Cài đặt dependencies frontend

```bash
npm install laravel-echo pusher-js
npm run build
```

### Bước 6: Khởi động các services

**Terminal 1 - Laravel Server:**

```bash
php artisan serve
```

**Terminal 2 - Reverb WebSocket Server:**

```bash
php artisan reverb:start
```

**Terminal 3 - Queue Worker (nếu dùng queue):**

```bash
php artisan queue:work
```

## Sử dụng

### Cho Khách hàng

Truy cập: `http://localhost:8000/chat`

### Cho Admin

Truy cập: `http://localhost:8000/admin/chat`

### Tích hợp Widget Chat

Thêm vào bất kỳ blade view nào:

```blade
@include('components.chat-widget')
```

## API Endpoints

| Method | URL                 | Mô tả                        |
| ------ | ------------------- | ---------------------------- |
| GET    | /chat               | Trang chat khách hàng        |
| GET    | /admin/chat         | Dashboard admin              |
| GET    | /admin/chat/{id}    | Chat với khách hàng cụ thể   |
| POST   | /chat/send/{id}     | Gửi tin nhắn                 |
| GET    | /chat/messages/{id} | Lấy danh sách tin nhắn       |
| POST   | /chat/close/{id}    | Đóng cuộc hội thoại          |
| GET    | /api/conversations  | Lấy danh sách cuộc hội thoại |

## Broadcast Channels

-   `chat.{conversationId}` - Private channel cho mỗi cuộc hội thoại
-   `admin.conversations` - Private channel cho admin nhận thông báo cuộc hội thoại mới

## Tính năng

✅ Real-time messaging với WebSocket
✅ Giao diện chat cho khách hàng
✅ Dashboard quản lý cho admin
✅ Lưu tin nhắn vào database
✅ Đánh dấu tin nhắn đã đọc
✅ Đóng/mở cuộc hội thoại
✅ Quick replies cho admin
✅ Responsive design
✅ Connection status indicator
✅ Widget chat có thể nhúng

## Lưu ý

1. Đảm bảo có authentication middleware cho các routes
2. Reverb server cần chạy riêng biệt
3. Trong production, sử dụng HTTPS và WSS
4. Cấu hình proper CORS nếu frontend và backend ở domain khác
