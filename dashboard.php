<?php
// 1. Phải đặt session_start() ở dòng đầu tiên
session_start();

// 2. Kiểm tra: Nếu chưa tồn tại session 'user' (chưa đăng nhập)
if (!isset($_SESSION['user'])) {
    // Lập tức đẩy người dùng về trang login.php
    header("Location: login.php");
    exit(); // Dừng toàn bộ các mã thực thi bên dưới
}

// Nếu đã đăng nhập, mã bên dưới mới được thực thi
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Hệ thống Quản lý</title>
</head>
<body>
<div style="max-width: 600px; margin: 50px auto; border: 1px solid #ccc; padding: 20px;">
    <h2>Trang Quản Trị</h2>

    <p>Xin chào, <strong><?php echo $_SESSION['user']; ?></strong></p>

    <p>Bạn đã đăng nhập thành công vào khu vực bảo mật.</p>
    <hr>

    <a href="logout.php" style="color: red; text-decoration: none; font-weight: bold;">
        [ Đăng xuất ]
    </a>
</div>
</body>
</html>