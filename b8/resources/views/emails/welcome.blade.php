<html>
<body>
<h1>Chào mừng, {{ $user->name }}!</h1>

<p>Cảm ơn bạn đã đăng ký tài khoản với chúng tôi. Chúng tôi rất vui được chào đón bạn!</p>

<p><a href="{{ route('home') }}">Truy cập ứng dụng</a></p>

<p>Nếu bạn có bất kỳ câu hỏi, vui lòng liên hệ với chúng tôi.</p>

<p>
Trân trọng,<br>
{{ config('app.name') }}
</p>
</body>
</html>