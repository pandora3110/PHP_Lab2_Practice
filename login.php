<?php
session_start(); // Bắt đầu session để lưu trạng thái đăng nhập
require_once 'db_connect.php'; // Tận dụng lại file kết nối Database

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email_input = $_POST['email'];
    $password_input = $_POST['password'];

    try {
        // 1. Truy vấn DB tìm user theo email
        $sql = "SELECT * FROM students WHERE email = :email";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':email' => $email_input]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // 2. Kiểm tra nếu tìm thấy user
        if ($user) {
            // 3. So sánh mật khẩu nhập vào với mật khẩu đã mã hóa trong DB
            if (password_verify($password_input, $user['password'])) {
                // ĐÚNG: Lưu thông tin vào Session và chuyển hướng
                $_SESSION['user'] = $user['email'];
                header("Location: dashboard.php");
                exit();
            } else {
                // SAI mật khẩu
                $error = "Sai email hoặc mật khẩu!";
            }
        } else {
            // KHÔNG tìm thấy email
            $error = "Sai email hoặc mật khẩu!";
        }
    } catch (PDOException $e) {
        $error = "Lỗi hệ thống: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Lab 3</title>
</head>
<body>
<h2>Bài 2: Đăng nhập hệ thống</h2>

<?php if ($error): ?>
    <p style="color: red;"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST">
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Mật khẩu:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Đăng nhập</button>
</form>
</body>
</html>