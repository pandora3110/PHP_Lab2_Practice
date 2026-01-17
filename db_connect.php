<?php
$host = "localhost";
$dbname = "buoi2_php";
$username = "root";
$password = ""; // Mặc định của XAMPP là để trống

try {
    // 1. Thiết lập kết nối PDO
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

    // 2. Cấu hình PDO để quăng ngoại lệ (Exception) khi gặp lỗi
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Nếu kết nối thành công, không echo gì cả theo yêu cầu
}
catch (PDOException $e) {
    // 3. Sử dụng try...catch để hiển thị thông báo thân thiện
    // Thay vì hiện lỗi kỹ thuật dài dòng, ta chỉ hiện câu dưới đây:
    die("Hệ thống đang bảo trì, vui lòng quay lại sau.");
}
?>
