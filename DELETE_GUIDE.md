# Hướng dẫn xóa câu hỏi Quiz

## Để xóa câu hỏi:

1. **Vào danh sách câu hỏi** của bài học
2. **Nhấp nút xóa** (icon trash) ở hàng câu hỏi muốn xóa
3. **Xác nhận** khi dialog hiện lên
4. Câu hỏi sẽ biến mất và có thông báo "Xóa câu hỏi thành công!"

## Nếu không xóa được:

### Debug steps:

1. **Mở DevTools** (F12)
2. **Vào tab Console**
3. **Nhấp nút xóa**
4. Kiểm tra xem có:
    - `Delete success: {...}` - Xóa thành công
    - `Delete error: ...` - Lỗi gì?
    - Error message

5. Nếu có error, **vào tab Network**:
    - Tìm DELETE request tới `/instructor/courses/.../quiz/...`
    - Xem response status code (200 ok, 404 not found, 500 error, etc)
    - Xem response body

## Xóa Khóa học:

**Có**, bạn có thể xóa khóa học:

1. Vào **Quản lý Khóa học** (Instructor Dashboard)
2. Nhấp nút **Delete** (icon trash) ở khóa học
3. Xác nhận

**Lưu ý:**

- Không thể xóa khóa học nếu đã có học viên đăng ký
- Tất cả bài học trong khóa học sẽ bị xóa theo

---

**Vui lòng báo cáo:**

- Nút xóa có hiện lên không?
- Click vào có phản ứng gì không?
- Console error message?
