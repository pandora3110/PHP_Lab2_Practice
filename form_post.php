<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 1 - Phương thức POST</title>
</head>
<body>
<h2>Form Đăng Ký (POST)</h2>
<form action="" method="POST">
    Tên đăng nhập: <br>
    <input type="text" name="username" required><br><br>

    Mật khẩu: <br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Đăng ký</button>
</form>

<?php
// Kiểm tra nếu form được gửi qua phương thức POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ten = htmlspecialchars($_POST['username']);
    echo "<h3 style='color: green;'>Đã nhận thông tin của: $ten</h3>";
}
?>

<hr>
<p><strong>Quan sát URL:</strong> Sau khi nhấn Đăng ký, thanh địa chỉ vẫn chỉ hiện <code>.../form_post.php</code>. Mật khẩu <strong>không</strong> xuất hiện trên URL, giúp bảo mật thông tin người dùng.</p>
</body>
</html>