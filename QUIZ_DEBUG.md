# Hướng dẫn Debug Quiz Issue

## Các bước thực hiện khi nhấp "Đánh dấu hoàn thành":

### 1. Mở Developer Tools

- Nhấp **F12** hoặc **Ctrl+Shift+I** (Windows)
- Hoặc nhấp chuột phải → **Inspect**

### 2. Vào tab Console

- Chọn tab **Console** trong DevTools

### 3. Thực hiện hành động

- Ấn nút **"Đánh dấu hoàn thành"**

### 4. Kiểm tra Console

Bạn sẽ thấy các message:

- `Button clicked: {...}` - Nút được click
- `Loading quiz for lesson: ...` - Đang tải quiz
- `Quiz loaded successfully: {...}` - Quiz đã tải
- Hoặc error message nếu có lỗi

## Các vấn đề có thể:

### 1. Không có message nào trong console

**Nguyên nhân**: JavaScript không được load
**Giải pháp**: Refresh page (Ctrl+F5) để clear cache

### 2. Message "Loading quiz" nhưng không tải

**Nguyên nhân**: AJAX request bị lỗi
**Giải pháp**:

- Vào tab **Network** trong DevTools
- Kiểm tra request `/api/lessons/{id}/quiz`
- Xem response có error không

### 3. Modal hiện nhưng không có câu hỏi

**Nguyên nhân**: Câu hỏi không được trả về
**Giải pháp**: Kiểm tra database:

- Mở terminal
- Chạy: `php artisan app:seed-quiz-questions`

## Test nhanh:

Mở URL này trong browser để kiểm tra quiz data:

```
http://127.0.0.1:8000/api/debug/lesson/1
```

Nếu trả về `quiz_questions_count: 0`, chạy:

```
php artisan app:seed-quiz-questions
```

---

**Sau khi thực hiện**, xin hãy báo cáo:

1. Các message trong Console
2. Response từ `/api/debug/lesson/1`
3. Xem có gì thay đổi khi nhấp nút hay không
