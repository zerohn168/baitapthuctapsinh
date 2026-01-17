-- =====================================================
-- EXAMPLE EMAIL LOGS DATA
-- Dữ liệu mẫu cho bảng email_logs gồm các log thành công và thất bại
-- =====================================================

-- Xóa dữ liệu cũ trước khi insert
DELETE FROM email_logs WHERE user_id >= 1;
DELETE FROM users WHERE id >= 1;

-- =====================================================
-- 0. CREATE TEST USERS FIRST
-- =====================================================

INSERT INTO users (id, name, email, password, created_at, updated_at) VALUES
(1, 'User One', 'user1@example.com', '$2y$12$abcdefghijklmnopqrstuvwxyz1234567890', '2026-01-15 08:00:00', '2026-01-15 08:00:00'),
(2, 'User Two', 'user2@example.com', '$2y$12$abcdefghijklmnopqrstuvwxyz1234567890', '2026-01-15 09:00:00', '2026-01-15 09:00:00'),
(3, 'User Three', 'user3@example.com', '$2y$12$abcdefghijklmnopqrstuvwxyz1234567890', '2026-01-16 09:34:05', '2026-01-16 09:34:05'),
(4, 'John Doe', 'john.doe@example.com', '$2y$12$abcdefghijklmnopqrstuvwxyz1234567890', '2026-01-15 14:00:00', '2026-01-15 14:00:00'),
(5, 'Jane Smith', 'jane.smith@example.com', '$2y$12$abcdefghijklmnopqrstuvwxyz1234567890', '2026-01-15 16:00:00', '2026-01-15 16:00:00'),
(6, 'User Six', 'user6@example.com', '$2y$12$abcdefghijklmnopqrstuvwxyz1234567890', '2026-01-16 07:00:00', '2026-01-16 07:00:00'),
(7, 'User Seven', 'user7@example.com', '$2y$12$abcdefghijklmnopqrstuvwxyz1234567890', '2026-01-16 06:00:00', '2026-01-16 06:00:00'),
(8, 'User Eight', 'user8@example.com', '$2y$12$abcdefghijklmnopqrstuvwxyz1234567890', '2026-01-16 05:00:00', '2026-01-16 05:00:00'),
(9, 'User Nine', 'user9@example.com', '$2y$12$abcdefghijklmnopqrstuvwxyz1234567890', '2026-01-15 23:00:00', '2026-01-15 23:00:00'),
(10, 'Support Team', 'support@example.com', '$2y$12$abcdefghijklmnopqrstuvwxyz1234567890', '2026-01-15 22:00:00', '2026-01-15 22:00:00'),
(11, 'User Eleven', 'user11@example.com', '$2y$12$abcdefghijklmnopqrstuvwxyz1234567890', '2026-01-16 09:50:00', '2026-01-16 09:50:00'),
(12, 'User Twelve', 'user12@example.com', '$2y$12$abcdefghijklmnopqrstuvwxyz1234567890', '2026-01-16 09:55:00', '2026-01-16 09:55:00'),
(13, 'VIP Customer', 'vip@example.com', '$2y$12$abcdefghijklmnopqrstuvwxyz1234567890', '2026-01-16 10:00:00', '2026-01-16 10:00:00'),
(14, 'User Fourteen', 'user14@example.com', '$2y$12$abcdefghijklmnopqrstuvwxyz1234567890', '2026-01-16 08:00:00', '2026-01-16 08:00:00'),
(15, 'Retry User', 'retry@example.com', '$2y$12$abcdefghijklmnopqrstuvwxyz1234567890', '2026-01-16 07:50:00', '2026-01-16 07:50:00');

-- =====================================================
-- 1. SUCCESSFULLY SENT EMAILS (Status: sent)
-- =====================================================

INSERT INTO email_logs (user_id, recipient_email, subject, body, status, error_message, queue_job_id, retry_count, sent_at, created_at, updated_at) VALUES
(1, 'user1@example.com', 'Chào mừng user1 đến với ứng dụng của chúng tôi!', '<html><body><h1>Chào mừng, User One!</h1><p>Cảm ơn bạn đã đăng ký tài khoản với chúng tôi. Chúng tôi rất vui được chào đón bạn!</p><p><a href="http://localhost/home">Truy cập ứng dụng</a></p></body></html>', 'sent', NULL, '1', 0, '2026-01-16 08:15:30', '2026-01-16 08:15:20', '2026-01-16 08:15:30'),

(2, 'user2@example.com', 'Chào mừng user2 đến với ứng dụng của chúng tôi!', '<html><body><h1>Chào mừng, User Two!</h1><p>Cảm ơn bạn đã đăng ký tài khoản với chúng tôi. Chúng tôi rất vui được chào đón bạn!</p><p><a href="http://localhost/home">Truy cập ứng dụng</a></p></body></html>', 'sent', NULL, '2', 0, '2026-01-16 08:16:45', '2026-01-16 08:16:35', '2026-01-16 08:16:45'),

(3, 'user3@example.com', 'Chào mừng User Three đến với ứng dụng của chúng tôi!', '<html><body><h1>Chào mừng, User Three!</h1><p>Cảm ơn bạn đã đăng ký tài khoản với chúng tôi. Chúng tôi rất vui được chào đón bạn!</p><p><a href="http://localhost/home">Truy cập ứng dụng</a></p></body></html>', 'sent', NULL, '3', 0, '2026-01-16 09:34:05', '2026-01-16 09:34:05', '2026-01-16 09:34:05'),

(4, 'john.doe@example.com', 'Xác nhận đăng ký tài khoản', '<html><body><h1>Xác nhận đăng ký</h1><p>Cảm ơn bạn đã đăng ký. Email này xác nhận rằng tài khoản của bạn đã được tạo thành công.</p></body></html>', 'sent', NULL, '4', 0, '2026-01-15 14:22:10', '2026-01-15 14:22:00', '2026-01-15 14:22:10'),

(5, 'jane.smith@example.com', 'Đặt lại mật khẩu', '<html><body><h1>Yêu cầu đặt lại mật khẩu</h1><p>Nhấp vào liên kết để đặt lại mật khẩu của bạn.</p><p><a href="http://localhost/reset-password">Đặt lại mật khẩu</a></p></body></html>', 'sent', NULL, '5', 0, '2026-01-15 16:45:30', '2026-01-15 16:45:20', '2026-01-15 16:45:30'),

-- =====================================================
-- 2. FAILED EMAILS (Status: failed)
-- =====================================================

(6, 'invalid.email@', 'Chào mừng User Six', '<html><body><h1>Chào mừng!</h1></body></html>', 'failed', 'Swift_RfcComplianceException: Address in mailbox given [invalid.email@] does not comply with RFC 5321', '6', 3, NULL, '2026-01-16 07:10:00', '2026-01-16 07:45:00'),

(7, 'user7@nonexistent-domain.xyz', 'Thông báo hệ thống', '<html><body><h1>Thông báo</h1><p>Đây là thông báo từ hệ thống.</p></body></html>', 'failed', 'Swift_TransportException: Failed to authenticate on SMTP server with username "admin@mail.com" using 1 possible authenticators. Authenticator "Login" returned "535: 5.7.1 Authentication failed. Please verify your credentials"', '7', 3, NULL, '2026-01-16 06:30:00', '2026-01-16 07:00:00'),

(8, 'spam.user@test.com', 'Chào mừng User Eight', '<html><body><h1>Chào mừng!</h1></body></html>', 'failed', 'Exception: SMTP host is not reachable', '8', 3, NULL, '2026-01-16 05:15:00', '2026-01-16 05:45:00'),

(9, 'user9@gmail.com', 'Xác nhận email', '<html><body><h1>Xác nhận email</h1><p>Vui lòng xác nhận địa chỉ email của bạn.</p></body></html>', 'failed', 'Connection timeout: Unable to connect to mail server after 30 seconds', '9', 2, NULL, '2026-01-15 23:50:00', '2026-01-16 01:20:00'),

(10, 'customer.support@company.com', 'Báo cáo hỗ trợ', '<html><body><h1>Báo cáo hỗ trợ</h1><p>Bạn có một yêu cầu hỗ trợ mới.</p></body></html>', 'failed', 'Error: Maximum retry limit exceeded (3 attempts). Last error: Connection refused', '10', 3, NULL, '2026-01-15 22:00:00', '2026-01-15 23:30:00'),

-- =====================================================
-- 3. PENDING EMAILS (Status: pending) - chưa gửi
-- =====================================================

(11, 'user11@example.com', 'Email đợi xử lý', '<html><body><h1>Email đang chờ gửi</h1><p>Email này vẫn đang chờ được xử lý.</p></body></html>', 'pending', NULL, '11', 0, NULL, '2026-01-16 09:50:00', '2026-01-16 09:50:00'),

(12, 'user12@example.com', 'Thông báo mới', '<html><body><h1>Thông báo mới</h1><p>Bạn có một thông báo mới.</p></body></html>', 'pending', NULL, '12', 0, NULL, '2026-01-16 09:55:00', '2026-01-16 09:55:00'),

(13, 'vip.customer@example.com', 'Ưu đãi đặc biệt', '<html><body><h1>Ưu đãi VIP</h1><p>Bạn được tặng mã giảm giá đặc biệt!</p></body></html>', 'pending', NULL, '13', 1, NULL, '2026-01-16 10:00:00', '2026-01-16 10:00:00'),

-- =====================================================
-- 4. MIXED - Email thử lại nhiều lần
-- =====================================================

(14, 'user14@example.com', 'Thử lại lần 1', '<html><body><h1>Thử lại</h1></body></html>', 'sent', NULL, '14', 2, '2026-01-16 08:20:00', '2026-01-16 08:00:00', '2026-01-16 08:20:00'),

(15, 'retry.user@example.com', 'Thử lại lần 2', '<html><body><h1>Thử lại lần 2</h1></body></html>', 'failed', 'Error: Connection timeout on attempt 2. Retry limit exceeded', '15', 3, NULL, '2026-01-16 07:50:00', '2026-01-16 08:50:00');

-- =====================================================
-- THỐNG KỀ DỮ LIỆU MẪU
-- =====================================================
-- Tổng email: 15 (indices 1-15)
-- Thành công (sent): 5 emails
-- Thất bại (failed): 5 emails
-- Đang chờ (pending): 3 emails
-- Thử lại (retry_count > 0): 3 emails
-- 
-- Email yêu cầu retry (retry_count >= 1): 
--   - ID 14: 2 lần thử (nhưng đã gửi được)
--   - ID 15: 3 lần thử (và thất bại)
--   - ID 13: 1 lần thử (vẫn đang chờ)
-- =====================================================
