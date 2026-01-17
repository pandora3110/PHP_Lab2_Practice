<?php
// 1. Kết nối Database (Tận dụng lại thông tin từ Lab 2)
$host = 'localhost';
$dbname = 'buoi2_php';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Lỗi kết nối: " . $e->getMessage());
}

$message = "";

// 2. Xử lý khi người dùng nhấn nút Đăng ký
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Mã hóa mật khẩu theo yêu cầu Lab 3
    $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

    try {
        // Lưu Email và Mật khẩu đã mã hóa vào bảng students đã có sẵn
        $sql = "INSERT INTO students (email, password) VALUES (:email, :password)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':email' => $email,
            ':password' => $hashed_password
        ]);

        $message = "Đăng ký thành công! Dữ liệu sạch đã được lưu vào DB.";
    } catch (PDOException $e) {
        $message = "Lỗi: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký - Lab 3</title>
</head>
<body>
<h2>Bài 1: Tạo tài khoản với Mật khẩu mã hóa</h2>

<?php if ($message): ?>
    <p style="color: blue; font-weight: bold;"><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST">
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Mật khẩu:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Đăng ký tài khoản</button>
</form>
</body>
</html>